@extends('layouts.main')

@section('title')
    Service List
@endsection

@section('content')
    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Service List</h3>
                <p class="text-subtitle text-muted">The Service List Page displays all incoming ticket bookings. It provides a comprehensive list of all queued tickets.</p>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex gap-3 mb-0">
                    <div class="form-group w-100 mb-0">
                        <label for="basicInput">Date Range</label>
                        <input type="text" id="filterDate"
                            class="form-control filter-service rounded-pill flatpickr-range-preloaded-today flatpickr-input"
                            style="background-color:white; !important" placeholder="Select date..">
                    </div>
                    <div class="form-group w-100 mb-0">
                        <label for="basicInput">Type</label>
                        <select class="form-select filter-service rounded-pill" id="filterType">
                            <option value="all">All</option>
                            <option value="ngmf">Third Party</option>
                            <option value="gmf">GMF</option>
                        </select>
                    </div>
                    <div class="form-group w-100 mb-0">
                        <label for="basicInput">Status</label>
                        <select class="form-select filter-service rounded-pill" id="filterStatus">
                            <option value="all">All</option>
                            <option value="waiting">Waiting</option>
                            <option value="processed">Processed</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-end me-4 mb-4">
                    <div class="">
                        <a href="/service" class="btn btn-info">Reset</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive pt-1">
                        <table id="serviceList" class="table dataTable no-footer" width="100%">
                            <thead>
                                <tr data-dt-order="disable">
                                    <th>Full Name</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Note</th>
                                    <th>Token</th>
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
        // Inisialisasi dari PHP ke JavaScript menggunakan data dari controller
        const initialStatus = "{{ $status }}";
        const initialStartDate = "{{ $startDate }}";
        const initialEndDate = "{{ $endDate }}";


        // Set nilai awal filter berdasarkan data dari controller
        $('#filterStatus').val(initialStatus);
        // $('#filterDate').val(`${initialStartDate} to ${initialEndDate}`);

        const flatpickrInstance = flatpickr('#filterDate', {
            mode: 'range',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'F j, Y',
            defaultDate: [initialStartDate, initialEndDate], // Set nilai awal berdasarkan data dari controller
        });

        let filterDate = ($('#filterDate').val())
        let filterType = ($('#filterType').val())
        let filterStatus = ($('#filterStatus').val())

        var route = `{!! route('api.datatable.service.get-all', [
            'type' => '__filterType__',
            'date' => '__filterDate__',
            'status' => '__filterStatus__',
        ]) !!}`;

        route = route.replace('__filterType__', filterType);
        route = route.replace('__filterDate__', filterDate);
        route = route.replace('__filterStatus__', filterStatus);

        table = $('#serviceList').DataTable({
            serverSide: true,
            ajax: route,
            responsive: true,
            autoWidth: true,
            dom: 'Bfrtip',
            buttons: [
                {
                    text: 'Download Excel',
                    className: 'btn btn-success mb-3',
                    action: function (e, dt, node, config) {
                        const filterDate = $('#filterDate').val();
                        const filterType = $('#filterType').val();
                        const filterStatus = $('#filterStatus').val();
                        
                        let url = `{{ route('api.service.export') }}?date=${filterDate}&type=${filterType}&status=${filterStatus}`;
                        window.location.href = url;
                    }
                }
            ],
            columnDefs: [{
                targets: [3, 4, 5],
                className: "text-center"
            }],
            columns: [{
                    data: 'full_name',
                    name: 'full_name',
                    orderable: false
                },
                {
                    data: 'date',
                    name: 'date',
                    orderable: true
                },
                {
                    data: 'problem.description',
                    name: 'problem.description',
                    orderable: false
                },
                {
                    data: 'type',
                    name: 'type',
                    orderable: false
                },
                {
                    data: 'status.name',
                    name: 'status.name',
                    orderable: false
                },
                {
                    data: 'note',
                    name: 'note',
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return data ? data : '-';
                    }
                },
                {
                    data: 'token',
                    name: 'token',
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return `
                            <div class="btn btn-primary btn-lg fw-bold" style="">${row.token}</div>
                        `;
                    }
                },
                {
                    data: null, // Tidak mengambil data dari server
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        var route = `{!! route('service-detail', ['id' => '__id__']) !!}`;
                        route = route.replace('__id__', row.session_id);
                        return `
                            <a href="${route}" class="btn btn-light" style="width: 90px">Detail</a>
                        `;
                    }
                }
            ]
        });

        $('.filter-service').on("change", function() {
            const filterDate = $('#filterDate').val()
            const filterType = $('#filterType').val()
            const filterStatus = $('#filterStatus').val()



            var route = `{!! route('api.datatable.service.get-all', [
                'type' => '__filterType__',
                'date' => '__filterDate__',
                'status' => '__filterStatus__',
            ]) !!}`;
            route = route.replace('__filterType__', filterType);
            route = route.replace('__filterDate__', filterDate);
            route = route.replace('__filterStatus__', filterStatus);
            table.ajax.url(route).load();
        })
    </script>
@endsection
