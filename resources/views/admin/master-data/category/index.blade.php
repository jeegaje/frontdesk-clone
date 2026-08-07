@extends('layouts.main')

@section('title')
    Category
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
                        <li class="breadcrumb-item active" aria-current="page">Service Category</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="card-title">
                    Service Category
                </h5>
                <a href="{{ route('category.create') }}" class="btn icon icon-left btn-primary rounded-pill">
                    Add Category
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive pt-1">
                    <table id="myTable" class="table dataTable no-footer">
                        <thead>
                            <tr data-dt-order="disable">
                                <th>Name</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->description }}</td>
                                    <td>
                                        <a href="{{ route('category.edit', $category->id) }}"
                                            class="btn icon btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <a href="#" class="btn icon btn-sm btn-danger delete-button"
                                            category-id="{{ $category->id }}"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('more-scripts')
    <script>
        $('#myTable').DataTable();
        $('.delete-button').on('click', function() {
            var categoryId = $(this).attr('category-id');

            Swal.fire({
                title: 'Delete Category',
                text: 'Do you want to continue?',
                html: '<form class="p-1" action="{{ route('category.destroy', ':id') }}" method="POST">@csrf @method('DELETE')<p>Do you want to continue?</p><button class="btn icon btn-lg btn-danger" type="submit">Delete</button></form>'
                    .replace(':id', categoryId),
                icon: 'warning',
                showConfirmButton: false,
                showCancelButton: false,
            })
        });
    </script>
@endsection
