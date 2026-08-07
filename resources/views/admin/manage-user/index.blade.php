@extends('layouts.main')

@section('title')
    Manage User
@endsection

@section('content')
    @include('layouts.flasher')

    <!-- Striped rows start -->
    <section class="section">
        <div class="row" id="table-striped">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Manage User</h3>
                        <a href="{{ route('manageUser.create') }}"
                            class="btn icon icon-left btn-primary btn-sm d-flex align-items-center"><i
                                class="bi bi-person-plus pe-2"></i>
                            Add</a>
                    </div>
                    <hr>

                    <div class="card-content p-4">
                        <!-- table striped -->
                        <div class="table-responsive">
                            <table id="usersTable" class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Last Login</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-bold-500">{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td class="text-bold-500">{{ $user->role->name }}</td>
                                            <td> {{ $user->last_login ? dateFormatted($user->last_login) : '' }}</td>
                                            <td>
                                                <div class="btn-group mb-3 btn-group-sm " role="group"
                                                    aria-label="Basic example">
                                                    <a href="{{ route('manageUser.edit', $user->id) }}"
                                                        class="btn btn-info d-flex align-items-center"><i
                                                            class="bi bi-pencil-square"></i>
                                                    </a>
                                                    @if ($user->role->name !== 'Administrator')
                                                        <form action="{{ route('manageUser.destroy', $user->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-danger d-flex align-items-center"><i
                                                                    class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Striped rows end -->
@endsection

@section('more-scripts')
    <script>
        $('#usersTable').DataTable();
    </script>
@endsection
