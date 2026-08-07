@extends('layouts.main')

@section('title')
    Manage User
@endsection

@section('content')
    @include('layouts.flasher')

    <div class="page-heading mb-4">
        <div class="row d-flex align-items-center">
            <div class="col-12 col-sm-6 order-first mb-4 mb-sm-0">
                <h3>Manage User</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('manageUser') }}">Manage User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        Edit User
                    </h5>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form form-vertical" action="{{ route('manageUser.update', $user->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-body">
                                <div class="row">
                                    {{-- name --}}
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="name">Name <span class="text-danger">*</span></label>
                                            <input type="text" id="name"
                                                class="form-control {{ $errors->has('name') ? 'is-invalid' : (count($errors) > 0 ? 'is-valid' : '') }}"
                                                name="name" placeholder="Name" value="{{ old('name') ?? $user->name }}">
                                            @if ($errors->has('name'))
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $errors->first('name') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- role --}}
                                    @if(auth()->user()->role_id == 1 && $user->role_id != 1)
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="role">Role</label>
                                            <fieldset class="form-group">
                                                <select class="form-select" id="role" name="role_id">
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                    </div>
                                    @endif

                                    {{-- email --}}
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input disabled type="email" id="email" class="form-control"
                                                name="email" placeholder="Email"
                                                value="{{ old('email') ?? $user->email }}">
                                        </div>
                                    </div>

                                    {{-- password --}}
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="password">New Password <span
                                                    style="font-size: 10px">(optional)</span>
                                            </label>
                                            <input type="password" id="password"
                                                class="form-control {{ $errors->has('password') ? 'is-invalid' : (count($errors) > 0 ? 'is-valid' : '') }}"
                                                name="password" placeholder="password">
                                            @if ($errors->has('password'))
                                                <div class="invalid-feedback">
                                                    <i class="bx bx-radio-circle"></i>
                                                    {{ $errors->first('password') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    {{-- image upload --}}
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label for="imageUpload">Image Upload</label>
                                            <input id="imageUpload" type="file" class="basic-filepond"
                                                name="imageUpload">
                                        </div>
                                    </div>
                                    <div class="col-4 pt-4">
                                        <img src="{{ asset($user->photo) . '?v=' . time() }}" alt="images" width="130"
                                            onerror="this.onerror=null; this.src='{{ asset('src/images/faces/3.jpg') }}'">
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-end mt-5">
                                    <button type="submit" class="btn btn-primary me-1 mb-1">Submit</button>
                                    <a href="{{ route('manageUser') }}" class="btn btn-light-secondary me-1 mb-1">Cancel</a>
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
        FilePond.registerPlugin(FilePondPluginImagePreview)
        const inputElement = document.querySelector('input[type="file"]');
        const pond = FilePond.create(inputElement);

        pond.setOptions({
            credits: false,
            server: {
                process: '/manage-user/temp-upload',
                revert: '/manage-user/temp-delete',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }
        });
    </script>
@endsection
