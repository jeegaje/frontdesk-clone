@extends('layouts.main')

@section('title')
    Service List
@endsection

@section('content')

    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Feedback</h3>
                <p class="text-subtitle text-muted">The Feedback Page displays customer ratings (1-5) and comments on their IT component repair experience.</p>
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
                        <label for="basicInput">Rating</label>
                        <div>
                            <div id="basic" class="star-rating" ></div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end me-4 mb-4">
                    <div class="">
                        <a href="{{ route('feedback') }}" class="btn btn-info">Reset</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive pt-1">
                        <table id="feedbackData" class="table dataTable no-footer" width="100%">
                            <thead>
                                <tr data-dt-order="disable">
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Rating</th>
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
    <script>
        const filterDate = ($('#filterDate').val())
        const filterStatus = ($('#filterStatus').val())

        var route = `{!! route('api.datatable.feedback.get-all', ['date' => '__filterDate__']) !!}`;
        route = route.replace('__filterDate__', filterDate);

        table = $('#feedbackData').DataTable({
            serverSide: true,
            ajax: route,
            responsive: true,
            autoWidth: true,
            columns: [
                {
                    data: 'created_at',
                    name: 'created_at',
                    orderable: false,
                    render: function(data, type, row, meta) {

                        const date = new Date(data);
                        const formattedDate = date.toLocaleDateString();

                        return formattedDate
                    }
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    orderable: true,
                    render: function(data, type, row, meta) {
                        const date = new Date(data);
                        const formattedTime = date.toLocaleTimeString();

                        return formattedTime
                    }
                },
                { 
                    data: 'rating', 
                    name: 'rating', 
                    orderable: true,
                    render: function(data, type, row, meta) {
                        var rate = 0;
                        switch (data){
                            case 1:
                                rate = 20;
                                break;
                            case 2:
                                rate = 40;
                                break;
                            case 3: 
                                rate = 60;
                                break;
                            case 4:
                                rate = 80;
                                break;
                            case 5:
                                rate = 100;
                                break;;
                        }
                        return `
                        <div class="star-rating" style="width: 160px; height: 32px; background-size: 32px;">
                            <div class="star-value" style="background-size: 32px; width: ${rate}%;"></div>
                        </div>
                        `
                    }
                },
                { data: 'description', name: 'description', orderable: true },
            ]
        });

        $('.filter-queue-log').on("change", function() {
            const filterDate = ($('#filterDate').val())
            const filterRate = $('#basic').attr('data-rating') ?? 0;

            var route = `{!! route('api.datatable.feedback.get-all', ['date' => '__filterDate__', 'rate' => '__filterRate__']) !!}`;
            route = route.replace('__filterDate__', filterDate);
            route = route.replace('__filterRate__', filterRate);
            table.ajax.url(route).load();
        })

        window.raterJs({
            element: document.querySelector("#basic"), 
            starSize: 32,
            rateCallback:function rateCallback(rating, done) {
                this.setRating(rating); 
                done(); 
            }
        });

        $('#basic').click(function() {
            const filterDate = ($('#filterDate').val())
            const filterRate = $('#basic').attr('data-rating') ?? 0;

            var route = `{!! route('api.datatable.feedback.get-all', ['date' => '__filterDate__', 'rate' => '__filterRate__']) !!}`;
            route = route.replace('__filterDate__', filterDate);
            route = route.replace('__filterRate__', filterRate);
            table.ajax.url(route).load();
        })
    </script>
@endsection