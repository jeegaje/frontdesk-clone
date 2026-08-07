<script src="{{ asset('src/js/jquery.min.js') }}"></script>

<script src="{{asset('src/js/choices.js')}}"></script>
<script src="{{asset('src/js/pages/form-element-select.js')}}"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/choices.js@9.0.1/public/assets/scripts/choices.min.js"></script> --}}

<script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>

<script src="{{ asset('src/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('src/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('src/vendors/apexcharts/apexcharts.js') }}"></script>
<script src="{{ asset('src/js/mazer.js') }}"></script>
{{-- <script src="{{ asset('src/js/app.js') }}"></script> --}}

{{-- Sweetalert --}}
<script src="{{ asset('src/vendors/sweetalert2/sweetalert2.all.min.js') }}"></script>

{{-- Toastify --}}
<script src="{{ asset('src/vendors/toastify/toastify.js') }}"></script>

{{-- Datatables --}}
<script src="{{ asset('src/vendors/jquery-datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('src/vendors/jquery-datatables/custom.jquery.dataTables.bootstrap5.min.js') }}"></script>
{{-- <script src="{{ asset('src/vendors/simple-datatables/simple-datatables.js') }}"></script> --}}
<!-- DataTables Buttons JS -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>


{{-- flatpickr --}}
<script src="{{ asset('src/vendors/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('src/js/pages/date-picker.js') }}"></script>

{{-- Custom Script --}}
<script src="{{ asset('src/js/script.js') }}"></script>
<script src="{{ asset('src/vendors/fontawesome/all.min.js') }}"></script>
{{-- <script src="{{ asset('src/js/dark.js') }}"></script> --}}

{{-- rater-js --}}
<script src="{{ asset('src/vendors/rater-js/rater-js.js') }}"></script>


@yield('more-scripts')