<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITSM Frontdesk - Form Request</title>

    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">


    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('src/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('src/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/pages/form.css') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('src/vendors/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('src/vendors/toastify/toastify.css') }}">
    <link rel="stylesheet" href="{{ asset('src/vendors/rater-js/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    <div id="form">

        @include('layouts.flasher')

        <div class="row h-100">
            <div class="col-xl-5 col-lg-6 col-12">
                <div id="form-left" class="row align-items-center">
                    <div>
                        @if ($service)
                            <div class="row">
                                <div class="col">
                                    <div class="card shadow-lg rounded-lg">
                                        <div class="card-header">
                                            <div class="row mb-2 d-flex justify-content-between align-items-center">
                                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                                    <i class="bi bi-middle bi-calendar-day-fill me-2"></i>Date
                                                </div>
                                                <div class="col-7 text-end font-semibold">
                                                    {{ \Carbon\Carbon::parse($service->date)->format('d-m-Y') }}</div>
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
                                                <div class="col-7 text-end font-semibold">{{ $service->email }}</div>
                                            </div>
                                            <div class="row mb-2 d-flex justify-content-between align-items-top">
                                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                                    <i class="bi bi-middle bi-question-circle-fill me-2"></i>Problem
                                                </div>
                                                <div class="col-7 text-end font-semibold">{{ $service->problem->name }}
                                                </div>
                                            </div>
                                            <div class="row mb-2 d-flex justify-content-between align-items-top">
                                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                                    <i class="bi bi-middle bi-clipboard-data me-2"></i>Ticket
                                                </div>
                                                <div class="col-7 text-end font-semibold">{{ $service->ticket_number }}
                                                </div>
                                            </div>
                                            <div class="row d-flex justify-content-between align-items-top">
                                                <div class="col-5 fw-bold text-dark text-start font-bold">
                                                    <i class="bi bi-middle bi-pencil-square me-2"></i>Note
                                                </div>
                                                <div class="col-7 text-end font-semibold">
                                                    {{ $service->description ?? '-' }}</div>
                                            </div>
                                        </div>
                                        <div class="border border-2 border-primary border-dashed my-0 mx-5"></div>
                                        <div class="card-body mt-4 text-center p-1">
                                            @if (
                                                $service->status_id == 3 &&
                                                    $service->missed &&
                                                    $service->missed->total_call <= 3 &&
                                                    !$service->missed->is_confirmed)
                                                <h4 class="mx-5">You have been missed the queue call
                                                    {{ $service->missed->total_call }} time(s), please confirm your
                                                    presence by click the button bellow and wait until you are called
                                                    again.</h4>
                                            @else
                                                <h3>Queue Number</h3>
                                                <h1 class="text-primary m-0"
                                                    style="font-family: 'Oswald', sans-serif; font-size: 150px; font-weight: 700;">
                                                    {{ $service->token }}</h1>
                                                <div class="row justify-content-between align-items-center">
                                                    <div class="col-6 text-start">
                                                        <div class="row text-center">
                                                            @if ($remaining < 0)
                                                                <h4>Queue Missed</h4>
                                                                <h2><i
                                                                        class="bi bi-middle bi-people-fill me-2"></i><span
                                                                        id="queueRemaining">{{ $remaining }}</span>
                                                                </h2>
                                                            @elseif ($remaining == null)
                                                                <h4>Queue Remaining</h4>
                                                                <h2><i
                                                                        class="bi bi-middle bi-people-fill me-2"></i><span
                                                                        id="queueRemaining">Your Turn</span></h2>
                                                            @else
                                                                <h4>Queue Remaining</h4>
                                                                <h2><i
                                                                        class="bi bi-middle bi-people-fill me-2"></i><span
                                                                        id="queueRemaining">{{ $remaining }}</span>
                                                                </h2>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="col-6 text-end">
                                                        <div class="row text-center">
                                                            <h4>Queue in Service</h4>
                                                            <h2>
                                                                @if ($inProgress)
                                                                    <i
                                                                        class="bi bi-middle bi-person-check-fill me-2"></i><span
                                                                        id="queueInProgress">{{ $inProgress }}</span>
                                                                @else
                                                                    <i
                                                                        class="bi bi-middle bi-person-check-fill me-2"></i><span
                                                                        id="queueInProgress">Your Turn</span>
                                                                @endif
                                                            </h2>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="card-footer border-0" id="buttonFooter">
                                            @if (
                                                $service->status_id == 3 &&
                                                    $service->missed &&
                                                    $service->missed->total_call <= 3 &&
                                                    !$service->missed->is_confirmed)
                                                <div class="d-flex justify-content-center">
                                                    <form action="{{ route('userWaitingToken', $service) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="btn btn-lg btn-success icon btn-block rounded-lg font-extrabold py-2 btn-present me-3">
                                                            <i
                                                                class="bi bi-middle bi-check-circle-fill text-light me-2"></i>Attend
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('userCancelToken', $service) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="btn btn-lg btn-danger icon btn-block rounded-lg font-extrabold py-2 btn-present ms-3">
                                                            <i
                                                                class="bi bi-middle bi-x-circle-fill text-light me-2"></i>Miss
                                                            it
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                @if ($inProgress)
                                                    <form action="{{ route('userCancelToken', $service) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="btn btn-lg btn-danger icon btn-block rounded-lg font-extrabold py-2 btn-cancel-token">
                                                            <i
                                                                class="bi bi-middle bi-x-circle-fill text-light me-2"></i>Cancel
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="btn btn-lg btn-block btn-primary" type="button"
                                                        disabled>
                                                        <span class="spinner-border spinner-border-sm me-1"
                                                            role="status" aria-hidden="true"></span>
                                                        <span class="d-none d-md-inline">Processing...</span>
                                                    </button>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <h4 class="mb-5">
                                Need some support?<br>Fill the form to get your
                                <a href="#" class="text-light-primary" data-bs-toggle="modal"
                                    data-bs-target="#ticketInfo">
                                    <u>ticket</u> <i class="bi bi-info-circle-fill text-sm"></i>
                                </a>
                            </h4>
                            <form id="submitForm" action="{{ route('toSubmit') }}" class="form form-vertical"
                                method="POST">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="full-name">Full Name<span
                                                        class="ms-1 text-danger">*</span></label>
                                                <input type="text" id="full-name"
                                                    class="form-control @error('full_name') is-invalid @enderror"
                                                    name="full_name" placeholder="John Doe"
                                                    value="{{ old('full_name') }}">
                                            </div>
                                            @error('full_name')
                                                <p class="text-danger">{{ $errors->first('full_name') }}</p>
                                            @enderror
                                        </div>
{{--                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="email">Email Address<span
                                                        class="ms-1 text-danger">*</span></label>
                                                <input type="email" id="email"
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    name="email" placeholder="john.doe@gmf-aeroasia.co.id"
                                                    value="{{ old('email') }}">
                                            </div>
                                            @error('email')
                                                <p class="text-danger">{{ $errors->first('email') }}</p>
                                            @enderror
                                        </div>--}}
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="type_id">Employee Status</label>
                                                <select class="form-select" @error('type_id') is-invalid @enderror
                                                    name="type_id" id="type-id">
                                                    <option selected disabled value="">Select Your Status
                                                    </option>
                                                    @foreach ($types as $type)
                                                        <option value="{{ $type->id }}">{{ $type->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('type_id')
                                                <p class="text-danger">{{ $errors->first('type_id') }}</p>
                                            @enderror
                                        </div>
                                        <div id="employee-fields" class="d-none">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="employee-number">Employee Number<span
                                                            id="employee-number-mandatory"
                                                            class="ms-1 text-muted"></span></label>
                                                    <input type="number" id="employee-number"
                                                        class="form-control @error('employee_number') is-invalid @enderror"
                                                        name="employee_number" placeholder="123456"
                                                        value="{{ old('employee_number') }}">
                                                </div>
                                                @error('employee_number')
                                                    <p class="text-danger">{{ $errors->first('employee_number') }}</p>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="unit">Work Unit<span id="unit-mandatory"
                                                            class="ms-1 text-muted"></span></label>
                                                    <input type="text" id="unit"
                                                        class="form-control @error('unit') is-invalid @enderror"
                                                        name="unit" placeholder="TDI-2"
                                                        value="{{ old('unit') }}">
                                                </div>
                                                @error('unit')
                                                    <p class="text-danger">{{ $errors->first('unit') }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="problem">Select Issue<span
                                                        class="ms-1 text-danger">*</span></label>
                                                <select class="form-select @error('problem_id') is-invalid @enderror"
                                                    name="problem_id"  id="problem">
                                                    <option selected disabled>Select your issue..</option>
                                                    @foreach ($categories as $category)
                                                        <optgroup label="{{ $category->name }}">
                                                            @foreach ($category->problems as $problem)
                                                                <option value="{{ $problem->id }}"
                                                                    {{ old('problem_id') == $problem->id ? 'selected' : '' }}>
                                                                    {{ $problem->name }}</option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('problem_id')
                                                <p class="text-danger">{{ $errors->first('problem_id') }}</p>
                                            @enderror
                                        </div>

{{--                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="problem">Ticket Number</label>
                                                <select class="form-select" id="ticket_number" name="ticket_number">
                                                    <option selected disabled value="">Select your ticket..
                                                    </option>

                                                </select>
                                            </div>
                                            @error('ticket_number')
                                                <p class="text-danger">{{ $errors->first('ticket_number') }}</p>
                                            @enderror
                                        </div>--}}

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="description">Description<span id="note-mandatory"
                                                        class="ms-1 text-muted">(additional note)</span>
                                                </label>
                                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                                    rows="2" placeholder="e.g my device can't connect any network">{{ old('description') }}</textarea>
                                            </div>
                                            @error('description')
                                                <p class="text-danger">{{ $errors->first('description') }}</p>
                                            @enderror
                                        </div>
                                        <div class="col-12 d-flex justify-content-between mt-2">
                                            <span class="text-danger text-sm">*required field</span>
                                            <div class="d-flex justify-content-end">
                                                <button type="reset"
                                                    class="btn btn-light-secondary btn-reset">Reset</button>
                                                <button id="userSubmit" type="submit"
                                                    class="btn btn-primary ms-3">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-7 col-lg-6 d-none d-lg-block">
                <div id="form-right">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade modal-borderless" id="ticketInfo" tabindex="-1" role="dialog"
        aria-labelledby="ticketInfoTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h5 class="modal-title" id="ticketInfoTitle">About Support "Ticket"
                    </h5>
                </div>
                <div class="modal-body px-4 pb-0">
                    <p> After you submit your information on the form, the system will generate a ticket containing <b>a
                            token</b>.</p>
                    <p>Note down or remember that token as your <b>queue number</b>, then wait until it is your turn
                        being called by our frontdesk personnel to be served.</p>
                    <p>The ticket also contains real time queue information such as total queue number, the current
                        number being served, and how many more numbers until it is your turn.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-block" data-bs-dismiss="modal">
                        <span class="me-2">Ok, i got it</span>
                        <i class="bi bi-middle bi-hand-thumbs-up-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="{{ asset('src/js/jquery.min.js') }}"></script>
<script src="{{ asset('src/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('src/vendors/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('src/vendors/toastify/toastify.js') }}"></script>
<script src="{{ asset('src/vendors/rater-js/rater-js.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(function() {

        function showFeedback() {
            Swal.fire({
                title: "Feedback for Customer Service IT Support",
                width: "50%",
                html: `
                <p>We value your feedback! Please help us improve our service by providing your honest rating and sharing any comments or suggestions.</p>
                <form id="feedbackForm" action={{ route('feedback.store') }} method="POST">
                    @csrf()
                    <div id="basic" class="star-rating" ></div>
                    <div class="" style="margin: 5px;height: auto">
                        <textarea name="description" class="form-control" placeholder="Leave a comment here" id="floatingTextarea" rows="2"></textarea>
                    </div>
                </form>
                <i class="fw-lighter" style="font-size:13px">Once submitted, your feedback will be reviewed by our team, and we aim to continuously improve based on your input.</i>
                `,
                confirmButtonColor: "#435ebe",
                confirmButtonText: "Send Feedback",
                allowOutsideClick: false,
                preConfirm: () => {
                    var formData = $('#feedbackForm').serialize(); // Serialisasi data form
                    // Tambahkan data tambahan
                    var additionalData = $.param({
                        rating: $("#basic").attr("data-rating") ?? 0,
                    });

                    // Gabungkan form data dengan data tambahan
                    formData = formData + '&' + additionalData;

                    return $.ajax({
                        type: 'POST',
                        url: "{{ route('feedback.store') }}", // URL tujuan
                        data: formData,
                    }).then(response => {
                        return response
                    }).catch(error => {
                        Swal.showValidationMessage(
                            `${error.responseJSON.message}`
                        );
                        return false;
                    })
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    localStorage.removeItem('feedback_filled');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Your feedback has been submitted.'
                    });
                }
            });

            window.raterJs({
                element: document.querySelector("#basic"),
                starSize: 32,
                rating: 5,
                rateCallback: function rateCallback(rating, done) {
                    this.setRating(rating);
                    done();
                }
            });
        }

        $("#submitForm").on("submit", function(e) {
            e.preventDefault();
            
            let form = $(this);
            let submitBtn = $("#userSubmit");
            let originalBtnText = submitBtn.html();

            // Clear previous errors
            $(".is-invalid").removeClass("is-invalid");
            $(".text-danger.error-message").remove();

            submitBtn.html(
                '<span class="spinner-grow spinner-grow-sm" aria-hidden="true"></span> <span role="status">Loading...</span>'
            );
            submitBtn.prop('disabled', true);

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                dataType: 'json',
                headers: {
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response.success) {
                       window.location.href = response.redirect_url;
                    }
                },
                error: function(xhr) {
                    submitBtn.html(originalBtnText);
                    submitBtn.prop('disabled', false);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(field, messages) {
                            let input = $('[name="' + field + '"]');
                            if (input.length > 0) {
                                input.addClass('is-invalid');
                                // Determine where to insert error message
                                // Structure: .col-12 > .form-group > input
                                // We want to append after .form-group
                                let formGroup = input.closest('.form-group');
                                let errorHtml = '<p class="text-danger error-message">' + messages[0] + '</p>';
                                
                                if (formGroup.length > 0) {
                                    formGroup.after(errorHtml);
                                } else {
                                    input.after(errorHtml);
                                }
                            }
                        });
                        
                        // Scroll to first error
                        $('html, body').animate({
                            scrollTop: $(".is-invalid").first().offset().top - 100
                        }, 500);
                        
                    } else {
                         Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong. Please try again later.'
                        });
                    }
                }
            });
        });

        $("#type-id").change(function() {
            let selected = $(this).find(":selected").val();
            let employeeField = $("#employee-fields");
            let employeeNumberField = $("#employee-number");
            let employeeNumberMandatory = $("#employee-number-mandatory");
            let unitField = $("#unit");
            let unitMandatory = $("#unit-mandatory");

            if (selected == 1) {
                employeeField.removeClass("d-none");
                // employeeNumberField.prop("required", true);
                employeeNumberMandatory.removeClass("text-muted");
                employeeNumberMandatory.addClass("text-danger");
                employeeNumberMandatory.html("*");
                // unitField.prop("required", true);
                unitMandatory.removeClass("text-muted");
                unitMandatory.addClass("text-danger");
                unitMandatory.html("*");
            } else {
                employeeField.addClass("d-none");
                employeeNumberField.prop("required", false);
                employeeNumberMandatory.removeClass("text-danger");
                employeeNumberMandatory.addClass("text-muted");
                employeeNumberMandatory.html("*");
                unitField.prop("required", false);
                unitMandatory.removeClass("text-danger");
                unitMandatory.addClass("text-muted");
                unitMandatory.html("");
            }
        });

        $("#problem").change(function() {
            let selected = $(this).find(":selected").text();
            let description = $("#description");
            let noteMandatory = $("#note-mandatory");

            if (selected.includes("Other")) {
                // description.prop("required", true);
                noteMandatory.removeClass("text-muted");
                noteMandatory.addClass("text-danger");
                noteMandatory.html("*");
            } else {
                description.prop('required', false);
                noteMandatory.removeClass("text-danger");
                noteMandatory.addClass("text-muted");
                noteMandatory.html("(additional note)");
            }
        });

        $(".btn-reset").click(function() {
            $("#full-name").val('');
            $("#email").val('');
            $("#employee-number").val('');
            $("#unit").val('');
            $("#problem").val('');
            $("#description").html('');
        });

        if (localStorage.getItem('feedback_filled')) {
            showFeedback();
        }

        function fetchDataAndUpdateElement(e) {
            $.ajax({
                url: "{{ route('api.service.get-remaining-and-inprogress') }}",
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    const elementProcessing = $('<button>', {
                        class: 'btn btn-lg btn-block btn-primary',
                        type: 'button',
                        disabled: true
                    }).append(
                        $('<span>', {
                            class: 'spinner-border spinner-border-sm me-1',
                            role: 'status',
                            'aria-hidden': 'true'
                        })
                    ).append(
                        $('<span>', {
                            class: 'd-none d-md-inline',
                            text: 'Processing...'
                        })
                    );

                    const elementDone = $('<a>', {
                        class: 'btn btn-lg btn-block btn-success',
                        href: '{{ route('form') }}'
                    }).append(
                        $('<span>', {
                            class: 'd-md-inline',
                            text: 'Done'
                        })
                    );

                    const elementCancelled = $('<button>', {
                        class: 'btn btn-lg btn-block btn-danger',
                        type: 'button',
                        disabled: true
                    }).append(
                        $('<span>', {
                            class: 'd-md-inline',
                            text: 'Cancelled'
                        })
                    );

                    if (response.data.inProgress == null && response.data.remaining == null) {
                        $("#queueInProgress").text('Your Turn');
                        $("#queueRemaining").text('Your Turn');
                        if (response.data.service) {
                            if (response.data.service.missed && (response.data.service.status_id ==
                                    2 || response.data.service.status_id == 3)) {
                                location.reload();
                            } else if (response.data.service.status_id == 5) {
                                localStorage.setItem('feedback_filled', true);
                                showFeedback();
                                $("#buttonFooter").html(elementDone);
                            } else if (response.data.service.status_id == 4) {
                                $("#buttonFooter").html(elementCancelled);
                            } else {
                                $("#buttonFooter").html(elementProcessing);
                            }
                        }
                    } else {
                        $("#queueInProgress").text(response.data.inProgress);
                        $("#queueRemaining").text(response.data.remaining);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error)
                }
            });
        }

        Echo.channel('status.changed')
            .listen('ServiceStatusChanged', (e) => {
                fetchDataAndUpdateElement(e);
            });



        $(".btn-cancel-token").click(function(e) {
            e.preventDefault();
            let form = $(this).parents("form");

            Swal.fire({
                title: "Cancelling Queue",
                html: "Seems like your issue has been resolved or you have other business outside, are you?<br>Still want to cancel the queue or will wait your turn a little longer?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Cancel my queue",
                cancelButtonText: "I will wait",
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            });
        });

    });
</script>

<script>
    {{-- $(document).ready(function() {
        $('#ticket_number').select2({
            placeholder: 'Select your ticket...',
        });

        $('#email').on('change', function() {
            let email = $(this).val();

            $.ajax({
                url: '{{ route('form.jira') }}',
                method: 'GET',
                data: {
                    email: email
                },
                success: function(response) {

                    let ticketDropdown = $('#ticket_number');

                    ticketDropdown.empty();

                    // Tambahkan opsi default
                    ticketDropdown.append(new Option('Select your ticket...', '', true,
                        true));

                    // Tambahkan tiket dari response
                    $.each(response.issues, function(index, issue) {
                        ticketDropdown.append(new Option(issue.key, issue.key));
                    });

                    // Refresh Select2
                    ticketDropdown.trigger('change');
                },
                error: function(jqXHR, textStatus, errorThrown) {
            		console.error('Error fetching tickets:');
            		console.error('Status:', textStatus);
            		console.error('Error Thrown:', errorThrown);
            		console.error('Response:', jqXHR.responseJSON || jqXHR.responseText);

			alert('Error fetching tickets. Please check the console for more details.');
		}
            })

        })
    }) --}}
</script>

<style>
    /* Styling untuk menyembunyikan kelas default Select2 */
    .select2-container--default .select2-selection--single {
        border: 1px solid #dce7f1;
        border-radius: 0.375rem;
        height: calc(2.25rem + 2px);
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 2.25rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 2.25rem;
        top: 50%;
        /* Mengatur posisi vertikal di tengah */
        transform: translateY(-50%);
        /* Menggeser ke atas setengah tinggi elemen */
        right: 1rem;
        /* Posisi dari sisi kanan */
    }

    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #607080;
        /* Ganti dengan warna yang diinginkan */
        opacity: 1;
        /* Menghilangkan efek transparansi */
    }
</style>

</html>
