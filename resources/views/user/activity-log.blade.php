@extends('layouts.main')

@section('title')
    Service List
@endsection

@section('content')

    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Activity Log</h3>
                <p class="text-subtitle text-muted">The Activity Log Page tracks every action taken by users, including ticket reservations, cancellations, and updates, providing a clear overview of the entire booking process.</p>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex gap-3 mb-0">
                    <div class="form-group w-100 mb-0">
                        <label for="basicInput">Date Range</label>
                        <input type="text" id="filterDate" class="form-control filter-queue-log rounded-pill flatpickr-range-preloaded-today flatpickr-input" style="background-color:white; !important" placeholder="Select date..">
                    </div>
                    <div class="form-group w-100 mb-0">
                        <label for="basicInput">Status</label>
                        <select class="form-select filter-queue-log rounded-pill" id="filterStatus">
                            <option value="all">All</option>
                            <option value="waiting">Waiting</option>
                            <option value="processed">Processed</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive pt-1">
                        <table id="queueLog" class="table dataTable no-footer" width="100%">
                            <thead>
                                <tr data-dt-order="disable">
                                    <th>Changed By</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Description</th>
                                    <th>Current Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    
        </section>

    </div>


@endsection

@section('more-scripts')
    <script>
        const filterDate = ($('#filterDate').val())
        const filterStatus = ($('#filterStatus').val())

        var route = `{!! route('api.datatable.queue-log.get-all', ['date' => '__filterDate__', 'status' => '__filterStatus__']) !!}`;
        route = route.replace('__filterDate__', filterDate);
        route = route.replace('__filterStatus__', filterStatus);

        table = $('#queueLog').DataTable({
            serverSide: true,
            ajax: route,
            responsive: true,
            autoWidth: true,
            dom: 'Bfrtip', // Tambahkan 'B' untuk mengaktifkan Buttons
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: 'Download Excel',
                    className: 'btn btn-success mb-3',
                    title: 'Activity Log', 
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                }
            ],
            columns: [
                {
                    data: 'user.name',
                    name: 'user.name',
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return data ? data : '-';
                    }
                },
                {
                    data: 'changed_at',
                    name: 'changed_at',
                    orderable: false,
                    render: function(data, type, row, meta) {
                        const [date, time] = data.split(" ")

                        return date
                    }
                },
                {
                    data: 'changed_at',
                    name: 'changed_at',
                    orderable: true,
                    render: function(data, type, row, meta) {
                        const [date, time] = data.split(" ")

                        return time
                    }
                },
                { data: 'description', name: 'description', orderable: true },
                { data: 'status.name', name: 'status.name', orderable: true },
                {
                    data: null, 
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        var route = `{!! route('service-detail', ['id' => '__id__']) !!}`;
                        route = route.replace('__id__', row.service.session_id);
                        return `
                            <a href="${route}" class="btn btn-light" style="width: 90px">Service Detail</a>
                        `;
                    }
                }
            ]
        });

        $('.filter-queue-log').on("change", function() {
            const filterDate = ($('#filterDate').val())
            const filterStatus = ($('#filterStatus').val())

            var route = `{!! route('api.datatable.queue-log.get-all', ['date' => '__filterDate__', 'status' => '__filterStatus__']) !!}`;
            route = route.replace('__filterDate__', filterDate);
            route = route.replace('__filterStatus__', filterStatus);
            table.ajax.url(route).load();
        })
    </script>
@endsection