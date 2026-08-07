<nav class="navbar navbar-expand navbar-light bg-white">
    <div class="container-fluid">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
            <div class="dropdwon show">
                <a href="#" role="button" id="dropdownProfile" data-bs-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <div class="user-menu d-flex">
                        <div class="user-name text-end me-3">
                            <h6 class="mb-0 text-gray-600">{{ auth()->user()->name }}</h6>
                            <p class="mb-0 text-sm text-gray-600">{{ auth()->user()->role->name }}</p>
                        </div>
                        <div class="user-img d-flex align-items-center">
                            <div class="avatar avatar-md">
                                <img src="{{ asset(auth()->user()->photo) }}" alt="User Photo" id="userPhoto"
                                    onerror="this.onerror=null; this.src='{{ asset('src/images/faces/3.jpg') }}'">

                            </div>
                        </div>
                    </div>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow-lg">
                    <li>
                        <a href="#" class="dropdown-item d-flex align-items-center text-primary"
                            data-bs-toggle="modal" data-bs-target="#view-profile">
                            <i class="bi bi-file-person-fill me-2"></i>
                            <span>My Profile</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <a href="#" class="dropdown-item d-flex align-items-center text-danger"
                                id="logout-btn">
                                <i class="bi bi-door-open-fill me-2"></i>
                                <span>Logout</span>
                            </a>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

{{-- Profile Modal --}}
<div class="modal fade" id="view-profile" tabindex="-1" style="display: none;" aria-hidden="true"
    data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content px-3">
            <div class="modal-header text-center">
                <h4 class="modal-title">My Profile</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-left">
                <div class="row d-flex align-items-center">
                    <div class="col-12 col-sm-4 col-md-3 my-3">
                        <div class="picture-container">
                            <img src="{{ asset(auth()->user()->photo) }}" alt="My Photo"
                                class="img-fluid rounded w-100 my-picture"
                                onerror="this.onerror=null; this.src='{{ asset('src/images/faces/3.jpg') }}'">
                            <div class="picture-action">
                                <div class="row justify-content-center">
                                    <form action="{{ route('changePhoto') }}" method="POST" enctype="multipart/form-data" id="changePhotoForm" class="d-inline-block text-center">
                                        @csrf
                                        @method('PUT')
                                        <input type="file" name="photo" id="photoInput" style="display: none;" onchange="document.getElementById('changePhotoForm').submit()" accept="image/*">
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('photoInput').click()">Change</button>
                                    </form>
                                </div>
                                @if (auth()->user()->photo != 'storage/images/default.jpg')
                                    <div class="row mt-2 justify-content-center">
                                        <form action="{{ route('deletePhoto') }}" method="POST" class="d-inline-block text-center">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" id="delete-photo-btn">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-8 col-md-9">
                        <div class="row mb-2 d-flex align-items-center">
                            <div class="col-4 fw-bold text-dark">Name</div>
                            <div class="col-8">{{ auth()->user()->name }}</div>
                        </div>
                        <div class="row mb-2 d-flex align-items-center">
                            <div class="col-4 fw-bold text-dark">Role</div>
                            <div class="col-8">{{ auth()->user()->role->name }}</div>
                        </div>
                        <div class="row mb-2 d-flex align-items-center">
                            <div class="col-4 fw-bold text-dark">Email</div>
                            <div class="col-8">{{ auth()->user()->email }}</div>
                        </div>
                        <div class="row mb-2 d-flex align-items-center">
                            <div class="col-4 fw-bold text-dark">Password</div>
                            <div class="col-8 d-flex justify-content-start align-items-center">
                                <span class="me-2">**********</span>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"
                                    data-bs-toggle="modal" data-bs-target="#change-password">
                                    Change
                                </button>
                            </div>
                        </div>
                        <div class="row mb-2 d-flex align-items-center">
                            <div class="col-4 fw-bold text-dark">Last Login</div>
                            <div class="col-8">
                                {{ \Carbon\Carbon::parse(auth()->user()->last_login)->format('d M Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Change Password Modal --}}
<div class="modal modal-borderless fade" id="change-password" tabindex="-1" style="display: none;"
    aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Change Password</h4>
            </div>
            <form action="{{ route('changePassword') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <div class="form-group has-icon-left">
                                <div class="position-relative">
                                    <input type="password" class="form-control password-form" name="current_password"
                                        placeholder="Your current password" required>
                                    <div class="form-control-icon">
                                        <i class="bi bi-middle bi-key-fill"></i>
                                    </div>
                                    @error('current_password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="form-group has-icon-left">
                                <div class="position-relative">
                                    <input type="password" class="form-control password-form" name="password"
                                        placeholder="Type new password" required>
                                    <div class="form-control-icon">
                                        <i class="bi bi-middle bi-lock-fill"></i>
                                    </div>
                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="form-group has-icon-left">
                                <div class="position-relative">
                                    <input type="password" class="form-control password-form"
                                        name="password_confirmation" placeholder="Confirm new password" required>
                                    <div class="form-control-icon">
                                        <i class="bi bi-middle bi-shield-lock-fill"></i>
                                    </div>
                                    @error('password_confirmation')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-12">
                            <div class="form-check">
                                <div class="checkbox">
                                    <input type="checkbox" id="show-password-box" class="form-check-input">
                                    <label for="show-password-box">Show password</label>
                                </div>
                            </div>
                        </div>
                    </div>

@if($errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var myModal = new bootstrap.Modal(document.getElementById('change-password'));
        myModal.show();
    });
</script>
@endif

@if(session('password-changed'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (typeof Toastify === 'function') {
            Toastify({
                text: "{{ session('password-changed') }}",
                duration: 5000,
                close: true,
                backgroundColor: "linear-gradient(to right, #00b07b, #96c93d)"
            }).showToast();
        }
    });
</script>
@endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary me-0">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
