@extends('layouts.main')

@section('title')
    Problem - Edit
@endsection

@section('content')
    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Master Data</h3>
                {{-- <p class="text-subtitle text-muted">Lorem ipsum dolor sit amet consectetur adipisicing</p> --}}
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('problems.index') }}">Service Problem</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        Edit Service Problem
                    </h5>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form form-vertical" action="{{ route('problems.update', $problem->id) }}"
                            method="POST">
                            @method('PUT')
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input type="text" id="name"
                                                class="form-control {{ $errors->has('name') ? 'is-invalid' : (count($errors) > 0 ? 'is-valid' : '') }}"
                                                name="name" placeholder="Problem Name"
                                                value="{{ old('name') ?? $problem->name }}">
                                            @if ($errors->has('name'))
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $errors->first('name') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : (count($errors) > 0 ? 'is-valid' : '') }}"
                                                id="description" name="description" rows="3" placeholder="Category Description">{{ old('description') ?? $problem->description }}</textarea>
                                            @if ($errors->has('description'))
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $errors->first('description') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="category_id">Category</label>
                                            <select id="category_id" name="category_id"
                                                data-current-category="{{ $problem->category->id }}"
                                                class="form-select {{ $errors->has('category_id') ? 'is-invalid' : (count($errors) > 0 ? 'is-valid' : '') }}">
                                                <option disabled value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ $problem->category->id == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6" id="position-div">
                                        <div class="form-group">
                                            <label for="position">Position</label>
                                            <select id="position" name="position"
                                                class="form-select {{ $errors->has('position') ? 'is-invalid' : (count($errors) > 0 ? 'is-valid' : '') }}">
                                                <option disabled value="">Select Position</option>
                                                @foreach ($positions as $position)
                                                    <option value="{{ $position->position }}"
                                                        {{ $problem->position == $position->position ? 'selected' : '' }}>
                                                        {{ $position->position }} - {{ $position->name }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary me-1 mb-1">Submit</button>
                                    <a href="{{ route('problems.index') }}"
                                        class="btn btn-light-secondary me-1 mb-1">Cancel</a>
                                </div>
                            </div>
                    </div>
                    </form>
                </div>
            </div>
    </div>

    </section>
    </div>
@endsection

@section('more-scripts')
    <script>
        $(document).ready(function() {
            const currentCategoryId = $('#category_id').data('current-category');

            const togglePosition = (categoryId) => {
                if (categoryId == currentCategoryId) {
                    console.log('cek');

                    $('#position-div').show();
                } else {
                    $('#position-div').hide();
                    $('#position').val('')
                }
            };

            togglePosition($('#category_id').val());

            $('#category_id').on('change', function() {
                const selectedCategoryId = $(this).val();

                togglePosition(selectedCategoryId);

            })

            console.log('current', currentCategoryId);

        })
    </script>
@endsection
