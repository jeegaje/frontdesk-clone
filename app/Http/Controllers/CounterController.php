<?php

namespace App\Http\Controllers;

use App\Events\ServiceStatusChanged;
use App\Events\ServiceTaked;
use App\Models\Category;
use App\Models\Service;
use Carbon\Carbon;
use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CounterController extends Controller
{
    public function index()
    {
        $services = Service::with('problem')->where('status_id', 1)->get();
        return view('admin.queue-counter.index', compact('services'));
    }


    public function getData(Request $request)
    {
        $status = $request->status ?? 1;
        $operator_id = $request->operator_id ?? null;

        $services = Service::with('problem')->where('status_id', $status);

        if ($operator_id) {
            $services = $services->where('operator_id', $operator_id);
        }
        $services = $services->orderBy('updated_at', 'desc')->get();

        $isAdmin = Auth::user();

        return DataTables::of($services)
            ->make(true);
    }

    public function take($id)
    {

        // Temukan service berdasarkan ID
        $service = Service::find($id);

        // Periksa apakah service ditemukan
        if (!$service) {
            return redirect()->back()->with('error', 'Service not found');
        }

        // Update status
        $service->status_id = 2;
        $service->operator_id = Auth()->user()->id;
        $service->save();

        ServiceStatusChanged::dispatch($service);

        // Redirect kembali dengan pesan flash
        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function getRemainingAndInProgress()
    {
        try {
            $today = Carbon::today()->format('Y-m-d');

            $service = Service::whereDate('date', $today)
                ->where('session_id', Session::get('token_session'))
                ->active()
                ->first();

            if ($service) {
                $inProgress = Service::whereDate('date', $today)
                    ->processed(true)->count();

                if ($service->token <= $inProgress) {
                    $remaining = $service->token - $inProgress;
                } else {
                    $remaining = ($service->token - 1) - $inProgress;
                }
            } else {
                $inProgress = null;
                $remaining = null;
            }

            $data = [
                'message' => 'Success Get In Progress and Remaining Counter',
                'status_code' => 200,
                'data' => [
                    'inProgress' => $inProgress,
                    'remaining' => $remaining
                ]
            ];

            return response()->json($data, 200);
        } catch (Exception $e) {

            $data = [
                'message' => 'Failed Get In Progress and Remaining Counter!',
                'status' => 500,
            ];

            return response()->json($data, 500);
        }
    }

    public function counter()
    {
        $now = Carbon::now();

        $has_pending_status = Service::where('status_id', 3)
            ->whereDate('created_at', $now)
            ->exists();

        $queue_list = Service::with(['problem', 'status'])
            ->whereNotIn('status_id', [4, 5])
            ->whereDate('created_at', $now)
            ->when($has_pending_status, function ($query) {
                return $query->orderByRaw("FIELD(status_id, 1, 2, 3), token ASC");
            }, function ($query) {
                return $query->orderBy('token', 'asc');
            })
            ->limit(4)
            ->get();


        $formattedDate = $now->format('d M Y');

        $users = User::with('role')->where('role_id', '!=', 1)
            ->orderBy('created_at', 'asc')
            ->limit(2)
            ->get();

        $counter_count = Service::with('operator')->where('status_id', 2)
            ->whereDate('created_at', Carbon::today());

        $count_op_1 = (clone $counter_count)->where('operator_id', 2)->first();
        $count_op_2 = (clone $counter_count)->where('operator_id', 3)->first();

        // return [$count_op_1, $count_op_2];
        return view('counter', compact(['queue_list', 'formattedDate', 'users', 'count_op_1', 'count_op_2']));
    }

    public function getCounterData()
    {
        $today = Carbon::today();

        $has_pending_status = Service::where('status_id', 3)
            ->whereDate('created_at', $today)
            ->exists();

        $queue_list = Service::with(['problem', 'status'])
            ->whereNotIn('status_id', [4, 5])
            ->whereDate('created_at', $today)
            ->when($has_pending_status, function ($query) {
                return $query->orderByRaw("FIELD(status_id, 1, 2, 3), token ASC");
            }, function ($query) {
                return $query->orderBy('token', 'asc');
            })
            ->limit(4)
            ->get();

        $counter_count = Service::with('operator')->where('status_id', 2)
            ->whereDate('created_at', $today);

        $count_op_1 = (clone $counter_count)->where('operator_id', 2)->first();
        $count_op_2 = (clone $counter_count)->where('operator_id', 3)->first();

        return response()->json([
            'queue_list' => $queue_list,
            'count_op_1' => $count_op_1,
            'count_op_2' => $count_op_2
        ]);
    }
}
