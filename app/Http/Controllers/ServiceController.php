<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $statusMapping = [
            'all' => null,
            'waiting' => Service::STATUS_WAITING,
            'processed' => Service::STATUS_PROCESSED,
            'pending' => Service::STATUS_PENDING,
            'cancelled' => Service::STATUS_CANCELLED,
            'done' => Service::STATUS_DONE,
        ];

        $query = Service::query();

        if ($status !== 'all') {
            $status_id = $statusMapping[$status] ?? null;
            if ($status_id) {
                $query->where('status_id', $status_id);
            }
        }

        $services = $query->get();

        if ($status !== 'all' && $services->isNotEmpty()) {
            $dates = $services->pluck('date')->map(function ($date) {
                return Carbon::parse($date);
            });
            $startDate = $dates->min()->format('Y-m-d');
            $endDate = $dates->max()->format('Y-m-d');
        } else {
            // Jika status 'all' atau tidak ada data, gunakan tanggal hari ini
            $startDate = Carbon::today()->format('Y-m-d');
            $endDate = Carbon::today()->format('Y-m-d');
        }


        return view('user.service-list', compact('services', 'status', 'startDate', 'endDate'));
    }

    public function show($id)
    {

        $service = Service::with(['problem', 'operator'])->where('session_id', $id)->first();
        if (!$service) {
            abort(404, 'Not Found');
        }


        $today = Carbon::today();
        $service_date = Carbon::parse($service->date);
        $is_yestarday = $service_date->lt($today);

        return view('user.service-detail', compact([
            'service',
            'is_yestarday',
        ]));
    }

    public function update(Request $request, $session_id)
    {
        $service = Service::where('session_id', $session_id)->first();

        if (!$service) {
            return response()->json(['success' => false, 'message' => 'Service not found'], 404);
        }



        $service->update([
            'status_id' => $request->status_id,
            'operator_id' => Auth::id()
        ]);

        return response()->json(['success' => true, 'message' => 'Service updated successfully']);
    }
}
