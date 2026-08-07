<?php

namespace App\Http\Controllers;

use App\Models\QueueLog;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class QueueLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getByServiceId($service_id)
    {

        $queue_log = QueueLog::where('service_id', $service_id)->get();

        return DataTables::of($queue_log)->make(true);
    }

    public function getAll(Request $request)
    {
        $filter_date = $request->input('date');
        $filter_status = $request->input('status');

        $queue_logs = QueueLog::with(['user', 'status', 'service']);

        if ($filter_date) {
            $date_arr = explode(' to ', $filter_date);
            if(count($date_arr) > 1) {
                $queue_logs = $queue_logs->filterDateChangedAt($date_arr);
            } else {
                $queue_logs = $queue_logs->whereDate('changed_at', $date_arr[0]);
            }
        }

        if ($filter_status) {
            if ($filter_status != 'all') {
                $queue_logs = $queue_logs->whereHas('status', function ($query) use ($filter_status) {
                    $query->where('name', 'LIKE', "%$filter_status%");
                });
            }
        }

        $queue_logs = $queue_logs->get();

        return DataTables::of($queue_logs)->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
