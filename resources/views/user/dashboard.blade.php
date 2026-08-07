@extends('layouts.main')

@section('title')
    Dashboard
@endsection

@section('content')
    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Service Statistics</h3>
            </div>
            <div class="col-12 col-sm-6 order-last">
                <nav class="breadcrumb-header float-start float-sm-end">
                    <div class="input-group">
                        <label class="input-group-text bg-primary text-light">
                            <i class="bi bi-calendar-range-fill my-auto"></i>
                        </label>
                        <form action="{{ route('dashboard') }}" method="get">
                            <select class="form-select pe-5" id="filterDate" name="f">
                                <option value="7_days_ago" {{ request('f') == '7_days_ago' ? 'selected' : '' }}>7 Days ago
                                </option>
                                <option value="2_weeks_ago" {{ request('f') == '2_weeks_ago' ? 'selected' : '' }}>2 Weeks
                                    ago</option>
                                <option value="1_month_ago" {{ request('f') == '1_month_ago' ? 'selected' : '' }}>1 Month
                                    ago</option>
                                <option value="2_months_ago" {{ request('f') == '2_months_ago' ? 'selected' : '' }}>2 Months
                                    ago</option>
                                <option value="3_months_ago" {{ request('f') == '3_months_ago' ? 'selected' : '' }}>3 Months
                                    ago</option>
                            </select>
                        </form>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <div class="page-content" id="dashboard-page">
        <section class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-3">
                        <a href="{{ route('service', ['status' => 'processed']) }}">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-5 col-sm-4 col-md-5 col-lg-4 d-flex justify-content-center">
                                            <div class="stats-icon green">
                                                <i class="iconly-boldTicket"></i>
                                            </div>
                                        </div>
                                        <div class="col-7 col-sm-8 col-md-7 col-lg-8">
                                            <h6 class="text-muted font-semibold">Processed</h6>
                                            <h6 class="font-extrabold mb-0">{{ $totalProcessed }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <a href="{{ route('service', ['status' => 'pending']) }}">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-5 col-sm-4 col-md-5 col-lg-4 d-flex justify-content-center">
                                            <div class="stats-icon purple">
                                                <i class="iconly-boldTime-Circle"></i>
                                            </div>
                                        </div>
                                        <div class="col-7 col-sm-8 col-md-7 col-lg-8">
                                            <h6 class="text-muted font-semibold">Pending</h6>
                                            <h6 class="font-extrabold mb-0">{{ $totalPending }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <a href="{{ route('service', ['status' => 'done']) }}">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-5 col-sm-4 col-md-5 col-lg-4 d-flex justify-content-center">
                                            <div class="stats-icon blue">
                                                <i class="iconly-boldShield-Done"></i>
                                            </div>
                                        </div>
                                        <div class="col-7 col-sm-8 col-md-7 col-lg-8">
                                            <h6 class="text-muted font-semibold">Done</h6>
                                            <h6 class="font-extrabold mb-0">{{ $totalDone }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <a href="{{ route('service', ['status' => 'cancelled']) }}">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-5 col-sm-4 col-md-5 col-lg-4 d-flex justify-content-center">
                                            <div class="stats-icon red">
                                                <i class="iconly-boldShield-Fail"></i>
                                            </div>
                                        </div>
                                        <div class="col-7 col-sm-8 col-md-7 col-lg-8">
                                            <h6 class="text-muted font-semibold">Cancelled</h6>
                                            <h6 class="font-extrabold mb-0">{{ $totalCancelled }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Frontdesk Visitor</h4>
                            </div>
                            <div class="card-body">
                                <div id="chart-visitors" data-chart="{{ json_encode($chartVisitors) }}"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4>Processed by Category</h4>
                            </div>
                            <div class="card-body">
                                <div id="chart-services" data-chart="{{ json_encode($chartServices) }}"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4>Processed by Personnel</h4>
                            </div>
                            <div class="card-body">
                                <div id="chart-performance" data-chart="{{ json_encode($chartPerformance) }}"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Feedback Rating</h4>
                            </div>
                            <div class="card-body">
                                <div id="chart-feedback" data-chart="{{ json_encode($chartFeedbacks) }}"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
