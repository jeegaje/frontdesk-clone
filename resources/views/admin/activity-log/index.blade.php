@extends('layouts.main')

@section('title')
    Activity Log
@endsection

@section('content')

    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Activity Log</h3>
                <p class="text-subtitle text-muted">Lorem ipsum dolor sit amet consectetur adipisicing</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Queue Counter</a></li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex gap-3 mb-0">
                    <div class="form-group w-100 mb-0">
                        <label for="basicInput">Date Range</label>
                        <input type="text" id="filterDate" class="form-control filter-service rounded-pill flatpickr-range-preloaded-today flatpickr-input" style="background-color:white; !important" placeholder="Select date..">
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
        const filterDate = ($('#filterDate').val())
        const filterType = ($('#filterType').val())
        const filterStatus = ($('#filterStatus').val())

        var route = `{!! route('api.datatable.service.get-all', ['type' => '__filterType__', 'date' => '__filterDate__', 'status' => '__filterStatus__']) !!}`;
        route = route.replace('__filterType__', filterType);
        route = route.replace('__filterDate__', filterDate);
        route = route.replace('__filterStatus__', filterStatus);

        table = $('#serviceList').DataTable({
            serverSide: true,
            ajax: route,
            responsive: true,
            autoWidth: true,
            columnDefs: [
                {
                    targets: [3],
                    className: "text-center"
                }
            ],
            columns: [
                { data: 'full_name', name: 'full_name', orderable: false},
                { data: 'date', name: 'date', orderable: true },
                { data: 'problem.description', name: 'problem.description', orderable: false },
                { data: 'type', name: 'type', orderable: false },
                { data: 'status.name', name: 'status.name', orderable: false },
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
            const filterDate = ($('#filterDate').val())
            const filterType = ($('#filterType').val())
            const filterStatus = ($('#filterStatus').val())

            var route = `{!! route('api.datatable.service.get-all', ['type' => '__filterType__', 'date' => '__filterDate__', 'status' => '__filterStatus__']) !!}`;
            route = route.replace('__filterType__', filterType);
            route = route.replace('__filterDate__', filterDate);
            route = route.replace('__filterStatus__', filterStatus);
            table.ajax.url(route).load();
        })
    </script>
@endsection