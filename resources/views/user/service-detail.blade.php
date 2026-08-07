@extends('layouts.main')

@section('title')
    Service List
@endsection

@section('content')
    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center justify-content-between">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Service Detail</h3>
                <p class="text-subtitle text-muted">View and manage service details and status information.</p>
                <p>{{ Request::is('service-dsdetail') }}</p>
            </div>
            <div class="col-12 col-sm-6 text-end">
                <a href="javascript:history.back()" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <div class="d-flex align-items-stretch gap-3">
                <div class="card">
                    <div class="">
                        <div class="card-body mt-4 text-center p-1">
                            <h3>Queue Number</h3>
                            <h1 class="text-primary m-0"
                                style="font-family: 'Oswald', sans-serif; font-size: 150px; font-weight: 700;">
                                {{ $service->token }}</h1>
                        </div>
                        <div class="border border-2 border-primary border-dashed my-0 mx-5"></div>
                        <div class="card-header pb-0">
                            <div class="row mb-2 d-flex justify-content-between align-items-center">
                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                    <i class="bi bi-middle bi-calendar-day-fill me-2"></i>Session ID
                                </div>
                                <div class="col-7 text-end font-semibold">
                                    {{ $service->session_id }}</div>
                            </div>
                            <div class="row mb-2 d-flex justify-content-between align-items-center">
                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                    <i class="bi bi-middle bi-calendar-day-fill me-2"></i>Date
                                </div>
                                <div class="col-7 text-end font-semibold">
                                    {{ $service->date }}</div>
                            </div>
                            <div class="row mb-2 d-flex justify-content-between align-items-top">
                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                    <i class="bi bi-middle bi-person-circle me-2"></i>Name
                                </div>
                                <div class="col-7 text-end font-semibold">{{ $service->full_name }}
                                </div>
                            </div>
                            <div class="row mb-2 d-flex justify-content-between align-items-top">
                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                    <i class="bi bi-middle bi-envelope-fill me-2"></i>Email
                                </div>
                                <div class="col-7 text-end font-semibold">{{ $service->email }}
                                </div>
                            </div>
                            <div class="row mb-2 d-flex justify-content-between align-items-top">
                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                    <i class="bi bi-middle bi-clipboard-data me-2"></i>Note
                                </div>
                                <div class="col-7 text-end font-semibold">
                                    {{ $service->note ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="card-footer border-0" id="buttonFooter">
                            @if ($service->status_id == 1)
                                <button type="button"
                                    class="btn btn-lg btn-secondary icon btn-block rounded-lg font-extrabold py-2 btn-cancel-token">
                                    Waiting
                                </button>
                            @elseif ($service->status_id == 2)
                                <button type="button"
                                    class="btn btn-lg btn-info icon btn-block rounded-lg font-extrabold py-2 btn-cancel-token">
                                    Processed
                                </button>
                            @elseif ($service->status_id == 3)
                                <button type="button"
                                    class="btn btn-lg btn-warning icon btn-block rounded-lg font-extrabold py-2 btn-cancel-token">
                                    Pending
                                </button>
                            @elseif ($service->status_id == 4)
                                <button type="button"
                                    class="btn btn-lg btn-danger icon btn-block rounded-lg font-extrabold py-2 btn-cancel-token">
                                    Cancelled
                                </button>
                            @elseif ($service->status_id == 5)
                                <button type="button"
                                    class="btn btn-lg btn-success icon btn-block rounded-lg font-extrabold py-2 btn-cancel-token">
                                    Done
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="row">
                            <div class="col form-group">
                                <label for="operator" class="form-label">Operator</label>
                                <input type="text" name="operator" id="operator" class="form-control" readonly
                                    style="background-color: white; !important" placeholder="Operator"
                                    value="{{ $service->operator ? $service->operator->name : '-' }}">
                            </div>
                            <div class="col d-flex align-items-center justify-content-end">
                                @if ($service->employee_number)
                                    <button class="btn btn-lg btn-primary">GMF Employee</button>
                                @else
                                    <button class="btn btn-lg btn-primary">Third Party</button>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 form-group">
                                <label for="category" class="form-label">Category</label>
                                <input type="text" name="category" id="category" class="form-control" readonly
                                    style="background-color: white; !important" placeholder="Category"
                                    value="{{ $service->problem->category->name }}">
                            </div>
                            @if ($service->employee_number)
                                <div class="col-6 form-group">
                                    <label for="employee-number" class="form-label">Employee Number</label>
                                    <input type="text" name="employee-number" id="employee-number" class="form-control"
                                        readonly style="background-color: white; !important" placeholder="Employee Number"
                                        value="{{ $service->employee_number }}">
                                </div>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-6 form-group">
                                <label for="problem" class="form-label">Problem</label>
                                <input type="text" name="problem" id="problem" class="form-control" readonly
                                    style="background-color: white; !important" placeholder="Problem"
                                    value="{{ $service->problem->name }}">
                            </div>
                            @if ($service->unit)
                                <div class="col-6 form-group">
                                    <label for="unit" class="form-label">Unit</label>
                                    <input type="text" name="unit" id="unit" class="form-control" readonly
                                        style="background-color: white; !important" placeholder="Unit"
                                        value="{{ $service->unit }}">
                                </div>
                            @endif
                        </div>
                        {{-- <div class="form-group">
                            <label for="description" class="form-label">Note</label>
                            <textarea type="text" name="description" id="description" class="form-control" rows="4" readonly
                                style="background-color: white; !important" placeholder="">{{ $service->description }}</textarea>
                        </div> --}}
                        @if ($service->status_id === 2 && $is_yestarday)
                            <div class="d-flex justify-content-between mt-5">
                                <button id="doneBtn" class="btn btn-success">
                                    Done
                                </button>
                                <button id="cancelledBtn" class="btn btn-danger">
                                    Cancelled
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">
                        Log Activity
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive pt-1">
                        <table id="logActivity" class="table dataTable no-footer" width="100%">
                            <thead>
                                <tr data-dt-order="disable">
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Description</th>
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
    {{-- update status --}}
    <script>
        $(document).ready(function() {
            $('#doneBtn').on('click', function() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to mark this service as Done?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, mark as Done!'
                }).then((res) => {
                    if (res.isConfirmed) {
                        updateServiceStatus('done');
                    }
                });
            });

            $('#cancelledBtn').on('click', function() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to cancel this service?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, cancel it!'
                }).then((res) => {
                    if (res.isConfirmed) {
                        updateServiceStatus('cancelled')
                    }
                });
            });

            function updateServiceStatus(action) {
                let status_id = action === 'done' ? 5 : 4;

                $.ajax({
                    url: `{{ route('service-detail.update', $service->session_id) }}`,
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'PUT',
                        status_id: status_id
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Updated!', 'The service status has been updated.',
                                'success').then(function() {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                        }
                    }
                })
            }
        })
    </script>

    {{-- log --}}
    <script>
        var route = `{!! route('api.datatable.queue-log.get', [
            'service_id' => '__service_id__',
        ]) !!}`;
        route = route.replace('__service_id__', `{!! $service->id !!}`);

        $('#logActivity').DataTable({
            serverSide: true,
            ajax: route,
            responsive: true,
            autoWidth: true,
            columns: [{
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
                {
                    data: 'description',
                    name: 'description',
                    orderable: false
                },
            ]
        });
    </script>
@endsection
