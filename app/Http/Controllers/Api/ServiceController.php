<?php

namespace App\Http\Controllers\Api;

use App\Events\ServiceStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\MissedCall;
use App\Models\QueueLog;
use App\Models\Service;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Yajra\DataTables\Facades\DataTables;

use App\Exports\ServiceExport;
use Maatwebsite\Excel\Facades\Excel;

class ServiceController extends Controller
{


    public function exportExcel(Request $request)
    {
        $filter_date = $request->input('date');
        $filter_type = $request->input('type');
        $filter_status = $request->input('status');

        $services = Service::with(['problem', 'missed', 'status', 'operator']);

        if ($filter_date) {
            $date_arr = explode(' to ', $filter_date);
            if (count($date_arr) > 1) {
                $services = $services->filterDate($date_arr);
            } else {
                $services = $services->whereDate('date', $date_arr[0]);
            }
        }

        if ($filter_type) {
            if ($filter_type == 'gmf') {
                $services = $services->whereNotNull('employee_number');
            } else if ($filter_type == 'ngmf') {
                $services = $services->whereNull('employee_number');
            }
        }

        if ($filter_status) {
            if ($filter_status != 'all') {
                $services = $services->whereHas('status', function ($query) use ($filter_status) {
                    $query->where('name', 'LIKE', "%$filter_status%");
                });
            }
        }

        $services = $services->get();
        $fileName = 'service-list-' . date('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new ServiceExport($services), $fileName);
    }

    public function setStatusProcessing(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $today = Carbon::today()->format('Y-m-d');
            // Temukan service berdasarkan ID
            $service = Service::find($id);
            $processedService = Service::whereDate('date', $today)
                ->where('operator_id', auth()->user()->id)
                ->processed(true)
                ->first();

            // Periksa apakah service ditemukan
            if (!$service) {
                abort(404, 'Service not found.');
            }

            if ($processedService) {
                abort(409, 'Must Done Service First');
            }

            // Update status
            $service->status_id = 2;
            $service->operator_id = auth()->user()->id;
            $service->save();

            QueueLog::createLog($service, auth()->user());

            ServiceStatusChanged::dispatch($service->only(['id', 'status_id']));

            DB::commit();

            return response()->json([
                'message' => 'Take Service Success',
                'status_code' => 201,
                'data' => $service
            ], 201);
        } catch (HttpException $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => $e->getStatusCode(),
            ], $e->getStatusCode());
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => 500,
            ], 500);
        }
    }

    public function setStatusDone(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            // Temukan service berdasarkan ID
            $service = Service::find($id);

            // Periksa apakah service ditemukan
            if (!$service) {
                abort(404, 'Service not found.');
            }

            if ($service->status_id == 3) {
                abort(409, 'Service still pending');
            }

            // Update status
            $service->status_id = 5;
            $service->note = $request->note ?: null;
            $service->save();

            QueueLog::createLog($service, auth()->user());

            ServiceStatusChanged::dispatch($service->only(['id', 'status_id']));

            Session::forget('token_session');

            DB::commit();

            return response()->json([
                'message' => 'Done Service Success',
                'status_code' => 201,
                'data' => $service
            ], 201);
        } catch (HttpException $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => $e->getStatusCode(),
            ], $e->getStatusCode());
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => 500,
            ], 500);
        }
    }

    public function setStatusPending($id)
    {
        try {
            DB::beginTransaction();
            // Temukan service berdasarkan ID
            $service = Service::find($id);

            // Periksa apakah service ditemukan
            if (!$service) {
                abort(404, 'Service not found.');
            }

            // Update status
            $service->status_id = 3;
            $service->save();

            $missed_call = MissedCall::firstOrNew(
                ['service_id' => $service->id] // Kondisi pencarian
            );

            if ($missed_call->exists) {
                // Jika sudah ada, tambahkan 1 ke total_call
                $missed_call->total_call += 1;
            } else {
                // Jika belum ada, set total_call ke 1
                $missed_call->total_call = 1;
            }

            // Tetapkan nilai lainnya
            $missed_call->is_confirmed = false;
            $missed_call->save();

            QueueLog::createLog($service, auth()->user());

            ServiceStatusChanged::dispatch($service->only(['id', 'status_id']));

            DB::commit();
            return response()->json([
                'message' => 'Pending Service Success',
                'status_code' => 201,
                'data' => $service
            ], 201);
        } catch (HttpException $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => $e->getStatusCode(),
            ], $e->getStatusCode());
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to Pending Service!',
                'status_code' => 500,
            ], 500);
        }
    }

    public function setStatusCancel($id)
    {
        try {
            DB::beginTransaction();
            // Temukan service berdasarkan ID
            $service = Service::find($id);

            // Periksa apakah service ditemukan
            if (!$service) {
                abort(404, 'Service not found.');
            }


            // Update status
            $service->status_id = 4;
            $service->save();

            QueueLog::createLog($service, auth()->user());

            ServiceStatusChanged::dispatch($service->only(['id', 'status_id']));

            Session::forget('token_session');

            DB::commit();

            return response()->json([
                'message' => 'Done Canceling Service',
                'status_code' => 201,
                'data' => $service
            ], 201);
        } catch (HttpException $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => $e->getStatusCode(),
            ], $e->getStatusCode());
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to Cancel Service!',
                'status_code' => 500,
            ], 500);
        }
    }

    public function getRemainingAndInProgress()
    {
        try {
            $today = Carbon::today()->format('Y-m-d');

            $service = Service::with(['missed'])->select(['id', 'status_id', 'token'])
                ->whereDate('date', $today)
                ->where('session_id', Session::get('token_session'))
                ->first();

            if ($service && ($service->status_id == 1)) {
                $remaining = Service::whereDate('date', $today)->where('token', '<', $service->token)
                    ->active(true)->count();
                $inProgress = Service::whereDate('date', $today)
                    ->processed(true)->max('token') ?? '-';
            } else {
                $inProgress = null;
                $remaining = null;
            }

            $data = [
                'message' => 'Success Get In Progress and Remaining Counter',
                'status_code' => 200,
                'data' => [
                    'inProgress' => $inProgress,
                    'remaining' => $remaining,
                    'service' => $service
                ]
            ];

            return response()->json($data, 200);
        } catch (HttpException $e) {

            return response()->json([
                'message' => $e->getMessage(),
                'status_code' => $e->getStatusCode(),
            ], $e->getStatusCode());
        } catch (Exception $e) {

            $data = [
                'message' => 'Failed Get In Progress and Remaining Counter!',
                'status_code' => 500,
            ];

            return response()->json($data, 500);
        }
    }

    public function getServiceDataTable(Request $request)
    {
        $today = Carbon::today()->format('Y-m-d');
        $type = $request->type ?? 'active-queue';
        $operator_id = $request->operator_id ?? null;

        $services = Service::with(['problem', 'missed'])->whereDate('date', $today);
        if ($type == 'active-queue') {
            $services->waiting();
        } else if ($type == 'my-queue') {
            $services->processedPending();
        }
        $processedService = Service::whereDate('date', $today)
            ->where('operator_id', auth()->user()->id)

            ->processed(true)
            ->first();



        if ($operator_id) {
            $services = $services->where('operator_id', $operator_id);
        }
        $services = $services->orderBy('token', 'asc')->get();
        $firstService = $services->first();


        $services = $services->map(function ($service) use ($processedService, $firstService) {
            if ($firstService->token == $service->token) {
                $service->can_processed_service = $processedService ? false : true;
            } else {
                $service->can_processed_service = false;
            }
            return $service;
        });

        $user = Auth::user();

        $isAdmin = $user->role_id === 1;

        return DataTables::of($services)
            ->addColumn('is_admin', function ($service) use ($isAdmin) {
                // Pastikan ini mengembalikan nilai yang benar
                return $isAdmin;
            })
            ->make(true);
    }

    public function getAllServiceDataTable(Request $request)
    {

        $filter_date = $request->input('date');
        $filter_type = $request->input('type');
        $filter_status = $request->input('status');

        $services = Service::with(['problem', 'missed', 'status']);

        if ($filter_date) {
            $date_arr = explode(' to ', $filter_date);
            if (count($date_arr) > 1) {
                $services = $services->filterDate($date_arr);
            } else {
                $services = $services->whereDate('date', $date_arr[0]);
            }
        }

        if ($filter_type) {
            if ($filter_type == 'gmf') {
                $services = $services->whereNotNull('employee_number');
            } else if ($filter_type == 'ngmf') {
                $services = $services->whereNull('employee_number');
            }
        }

        if ($filter_status) {
            if ($filter_status != 'all') {
                $services = $services->whereHas('status', function ($query) use ($filter_status) {
                    $query->where('name', 'LIKE', "%$filter_status%");
                });
            }
        }

        $services = $services->get();

        return DataTables::of($services)->make(true);
    }

}
