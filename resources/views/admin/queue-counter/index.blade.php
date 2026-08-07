@extends('layouts.main')

@section('title')
    Queue Counter
@endsection

@section('content')
    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Queue Counter</h3>
                <p class="text-subtitle text-muted">The Queue Counter Page allows operators to manage and process queue
                    tickets. Operators can update ticket status, call customers, and handle service.</p>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">
                        Active Queue
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive pt-1">
                        <table id="activeQueue" class="table dataTable no-footer" width="100%">
                            <thead>
                                <tr data-dt-order="disable">
                                    <th>Full Name</th>
                                    <th>Description</th>
                                    <th>No. Ticket</th>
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

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">
                        My Queue
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive pt-1">
                        <table id="myQueue" class="table dataTable no-footer" width="100%">
                            <thead>
                                <tr data-dt-order="disable">
                                    <th>Full Name</th>
                                    <th>Description</th>
                                    <th>No. Ticket</th>
                                    <th>Token</th>
                                    <th>Status</th>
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
        function format(d) {
            // `d` is the original data object for the row
            return (
                '<dl>' +
                '<dt>Full name:</dt>' +
                '<dd>' +
                d[0] +
                '</dd>' +
                '<dt>Description:</dt>' +
                '<dd>' +
                d[1] +
                '</dd>' +
                '<dt>Problem Description:</dt>' +
                '<dd>' +
                d[2] +
                '</dd>' +
                '</dl>'
            );
        }



        table = $('#activeQueue').DataTable({
            serverSide: true,
            ajax: "{{ route('api.datatable.service.get', ['type' => 'active-queue']) }}",
            responsive: true,
            autoWidth: true,
            columnDefs: [{
                targets: [4],
                className: "text-center"
            }],
            columns: [{
                    data: 'full_name',
                    name: 'full_name',
                    orderable: false
                },
                {
                    data: 'problem.description',
                    name: 'problem.description',
                    orderable: false,

                },
                {
                    data: 'ticket_number',
                    name: 'ticket_number',
                    orderable: false,
                    render: function(data, type, row, meta) {
                        const url = 'https://opencloud.atlassian.net/browse/' + row.ticket_number;
                        if (row.ticket_number === null) {
                            return ` <a href="javascript:void(0);">-</a>`
                        }

                        return `
                    <a href="${url}" target="_blank">${row.ticket_number}</a>
                    `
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

                        if (row.can_processed_service && !row.is_admin) {
                            return `
                            <button type="submit" class="btn btn-success" style="width: 90px" onclick="takeService(${row.id})">Take</button>
                        `;
                        } else {
                            return `
                            <button type="submit" class="btn btn-success d-none" style="width: 90px" disabled>Take</button>
                        `;
                        }
                    }
                }
            ]
        });

        tablemyQueque = $('#myQueue').DataTable({
            serverSide: true,
            ajax: "{!! route('api.datatable.service.get', ['type' => 'my-queue', 'operator_id' => Auth::user()->id]) !!}",
            responsive: true,
            autoWidth: true,
            columnDefs: [{
                targets: [2, 3, 4, 5],
                className: "text-center"
            }, ],
            columns: [{
                    data: 'full_name',
                    name: 'full_name'
                },
                {
                    data: 'problem.description',
                    name: 'problem.description'
                },
                {
                    data: 'ticket_number',
                    name: 'ticket_number',
                    orderable: false,
                    render: function(data, type, row, meta) {
                        const url = 'https://opencloud.atlassian.net/browse/' + row.ticket_number;
                        if (row.ticket_number === null) {

                            return `<a href="javascirpt:void(0);">-</a>`
                        }
                        return `
                        <a href="${url}" target="_blank">${row.ticket_number}</a>
                    `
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
                    data: null,
                    name: 'status',
                    orderable: false,
                    render: function(data, type, row, meta) {
                        if (row.status_id == 3) {
                            return `
                            <span class="spinner-grow text-danger text-bold spinner-grow-sm"
                                role="status" aria-hidden="true"></span>
                            <span class="d-none d-md-inline text-danger text-bold">Pending</span>
                        `;
                        } else {
                            return `
                            <span class="spinner-border text-primary text-bold spinner-border-sm me-1"
                                role="status" aria-hidden="true"></span>
                            <span class="d-none d-md-inline text-primary text-bold">Processing</span>
                        `;
                        }
                    }
                },
                {
                    data: null, // Tidak mengambil data dari server
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        if (row.status_id == 3) {
                            if (row.missed && row.missed.total_call == 3) {
                                return `
                                <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
                                    <button type="submit" class="btn btn-success" style="width: 90px" onclick="doneService(${row.id})" disabled>Done</button>
                                    <button type="submit" class="btn btn-danger" style="width: 90px" onclick="cancelService(${row.id})">Cancel</button>
                                </div>
                            `;
                            } else {
                                return `
                            <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
                                <button type="submit" class="btn btn-success" style="width: 90px" onclick="" disabled>Done</button>
                                <button type="submit" class="btn btn-warning text-black" style="width: 90px" onclick="takeService(${row.id})">Call</button>
                            </div>
                            `;
                            }
                        } else {
                            return `
                            <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
                                <button type="submit" class="btn btn-success" style="width: 90px" onclick="doneService(${row.id})">Done</button>
                                <button type="submit" class="btn btn-danger" style="width: 90px" onclick="pendingService(${row.id})">Pending</button>
                            </div>
                        `;
                        }
                    }
                }
            ]
        });

        table.on('click', 'td.child-row', function(e) {
            let tr = e.target.closest('tr');
            let row = table.row(tr);

            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
            } else {
                // Open this row
                row.child(format(row.data())).show();
            }

        });

        function takeService(idService) {
            var route = `{!! route('api.service.set-status-processing', ['id' => '__id__']) !!}`;
            route = route.replace('__id__', idService);

            $.ajax({
                url: route,
                type: 'PUT',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify({
                    operator_id: `{!! Auth::user()->id !!}`,
                }),
                success: function(response) {
                    Swal.fire({
                        title: response.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                        showCancelButton: false,
                    }).then(() => {
                        table.ajax.reload();
                        tablemyQueque.ajax.reload();
                    });
                },
                error: function(xhr, status, error) {
                    const message = xhr.status == 409 ? xhr.responseJSON.message : "Failed to Take Service"
                    Swal.fire({
                        title: message,
                        icon: "error",
                        timer: 2000,
                        showConfirmButton: false,
                        showCancelButton: false,
                    })
                }
            });
        }

        function doneService(idService) {
            Swal.fire({
                title: 'Add Personal Number',
                input: 'number',
                inputLabel: '(Optional)',
                inputPlaceholder: 'Type your personal number here...',
                inputAttributes: {
                    'aria-label': 'Type your personal number here',
                    'pattern': '[0-9]*',
                    'inputmode': 'numeric'
                },
                inputValidator: (value) => {
                    if (value && !/^\d+$/.test(value)) {
                        return 'You can only enter numbers!'
                    }
                },
                showCancelButton: true,
                confirmButtonText: 'Submit & Done',
                showLoaderOnConfirm: true,
                preConfirm: (personalNumber) => {
                    var route = `{!! route('api.service.set-status-done', ['id' => '__id__']) !!}`;
                    route = route.replace('__id__', idService);

                    return $.ajax({
                        url: route,
                        type: 'PUT',
                        dataType: 'json',
                        contentType: 'application/json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: JSON.stringify({
                            note: personalNumber
                        }),
                    }).then(response => {
                        return response;
                    }).catch(error => {
                        console.error('Error:', error);
                        const errorMessage = error.responseJSON && error.responseJSON.message ? error.responseJSON.message : (error.statusText || 'Unknown error occurred');
                        Swal.showValidationMessage(
                            `Request failed: ${errorMessage}`
                        )
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: result.value.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                        showCancelButton: false,
                    }).then(() => {
                        tablemyQueque.ajax.reload();
                    });
                }
            });
        }

        function pendingService(idService) {
            var route = `{!! route('api.service.set-status-pending', ['id' => '__id__']) !!}`;
            route = route.replace('__id__', idService);

            $.ajax({
                url: route,
                type: 'PUT',
                dataType: 'json',
                success: function(response) {
                    Swal.fire({
                        title: response.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                        showCancelButton: false,
                    }).then(() => {
                        tablemyQueque.ajax.reload();
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Failed Done Service',
                        icon: "error",
                        timer: 2000,
                        showConfirmButton: false,
                        showCancelButton: false,
                    })
                }
            });
        }

        function cancelService(idService) {
            var route = `{!! route('api.service.set-status-cancel', ['id' => '__id__']) !!}`;
            route = route.replace('__id__', idService);

            $.ajax({
                url: route,
                type: 'PUT',
                dataType: 'json',
                success: function(response) {
                    Swal.fire({
                        title: response.message,
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                        showCancelButton: false,
                    }).then(() => {
                        tablemyQueque.ajax.reload();
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Failed Cancel Service',
                        icon: "error",
                        timer: 2000,
                        showConfirmButton: false,
                        showCancelButton: false,
                    })
                }
            });
        }

        $('.delete-button').on('click', function() {
            var statusId = $(this).attr('status-id');

            Swal.fire({
                title: 'Delete Status',
                text: 'Do you want to continue?',
                html: '<form class="p-1" action="{{ route('masterDataStatusDelete', ':id') }}" method="POST">@csrf @method('DELETE')<p>Do you want to continue?</p><button class="btn icon btn-lg btn-danger" type="submit">Delete</button></form>'
                    .replace(':id', statusId),
                icon: 'warning',
                showConfirmButton: false,
                showCancelButton: false,
            })
        });

        $(function() {
            Echo.channel('status.changed')
                .listen('ServiceStatusChanged', () => {
                    table.ajax.reload();
                    tablemyQueque.ajax.reload();
                });
        });
    </script>
@endsection
