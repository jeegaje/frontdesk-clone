<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>ITSM Frontdesk - @yield('title')</title>

<link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('src/css/bootstrap.css') }}">
<link rel="stylesheet" href="{{ asset('src/vendors/choices.js/choices.min.css') }}" />
<link rel="stylesheet" href="{{ asset('src/vendors/iconly/bold.css') }}">
<link rel="stylesheet" href="{{ asset('src/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
<link rel="stylesheet" href="{{ asset('src/vendors/bootstrap-icons/bootstrap-icons.css') }}">
<link rel="stylesheet" href="{{ asset('src/css/app.css') }}">
<link rel="stylesheet" href="{{ asset('src/css/app-dark.css') }}">
<link rel="stylesheet" href="{{ asset('src/vendors/rater-js/style.css') }}">

{{-- font awesome --}}
<link rel="stylesheet" href="{{ asset('src/vendors/fontawesome/all.min.css') }}">


{{-- Sweetalert --}}
<link rel="stylesheet" href="{{ asset('src/vendors/sweetalert2/sweetalert2.min.css') }}">

{{-- Toastify --}}
<link rel="stylesheet" href="{{ asset('src/vendors/toastify/toastify.css') }}">

{{-- Datatables --}}
{{-- {{--
<link rel="stylesheet" href="{{ asset('src/vendors/jquery-datatables/jquery.dataTables.bootstrap5.min.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('src/vendors/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
{{--
<link rel="stylesheet" href="{{ asset('src/css/table-datatable-jquery.css') }}"> --}}

{{-- flatpickr --}}
<link rel="stylesheet" href="{{ asset('src/vendors/flatpickr/flatpickr.min.css') }}">

<link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet" />

{{-- Customer Style --}}
<link rel="stylesheet" href="{{ asset('src/css/style.css') }}">

{{-- choices --}}
{{--
<link rel="stylesheet" href="{{asset('src/css/choices.css')}}"> --}}

@vite(['resources/css/app.css', 'resources/js/app.js'])