$(function() {
    // Toastify Alert-start
    let successMessage = $(".success-message").data("message");
    let errorMessage = $(".error-message").data("message");
    let infoMessage = $(".info-message").data("message");
    let warningMessage = $(".warning-message").data("message");

    if (successMessage) {
        Toastify({
            text: successMessage,
            close: true,
            duration: 5000,
            backgroundColor: "linear-gradient(to right, #00b07b, #96c93d)",
        }).showToast();
    }

    if (errorMessage) {
        Toastify({
            text: errorMessage,
            close: true,
            duration: 5000,
            backgroundColor: "linear-gradient(to right, #d1243b, #db277b)",
        }).showToast();
    }

    if (infoMessage) {
        Toastify({
            text: infoMessage,
            close: true,
            duration: 5000,
            backgroundColor: "linear-gradient(to right, #486de8, #55b6d9)",
        }).showToast();
    }

    if (warningMessage) {
        Toastify({
            text: warningMessage,
            close: true,
            duration: 5000,
            backgroundColor: "linear-gradient(to right, #e8904d, #e0b853)",
        }).showToast();
    }
    // Toastify Alert-end

    // Dashboard Chart-start
    if ($("#dashboard-page").length > 0) {
        let visitors = $("#chart-visitors");
        let services = $("#chart-services");
        let performance = $("#chart-performance");
        let feedback = $("#chart-feedback");

        var chartVisitors = new ApexCharts(visitors.get(0), {
            fill: {
                colors: "#12d7e0",
            },
            dataLabels: {
                enabled: false,
            },
            chart: {
                type: "area",
                height: 300,
            },
            series: [
                {
                    name: "Total Visit",
                    data: visitors.data("chart")["series"],
                },
            ],
            stroke: {
                curve: "smooth",
            },
            xaxis: {
                title: {
                    text: "Date Visit",
                },
                categories: visitors.data("chart")["label"],
            },
            yaxis: {
                title: {
                    text: "Total Visit",
                },
            },
        });

        var chartServices = new ApexCharts(services.get(0), {
            series: services.data("chart")["series"],
            labels: services.data("chart")["label"],
            colors: services.data("chart")["color"],
            chart: {
                type: "pie",
                width: "100%",
                height: "350px",
            },
            legend: {
                position: "bottom",
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: "30%",
                    },
                },
            },
        });

        var chartPerformance = new ApexCharts(performance.get(0), {
            series: performance.data("chart")["series"],
            labels: performance.data("chart")["label"],
            colors: performance.data("chart")["color"],
            chart: {
                type: "donut",
                width: "100%",
                height: "350px",
            },
            legend: {
                position: "bottom",
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: "30%",
                    },
                },
            },
        });

        var chartFeedback = new ApexCharts(feedback.get(0), {
            chart: {
              type: 'bar',
              height: "350px",
            },
            plotOptions: {
              bar: {
                horizontal: true
              }
            },
            series: [{
              data: feedback.data("chart")
            }]
          })

        chartVisitors.render();
        chartServices.render();
        chartPerformance.render();
        chartFeedback.render();

        $("#filterDate").change(function () {
            $(this).parents("form").submit();
        });
    }
    // Dashboard Chart-end

    // Delete Photo-start
    $("#delete-photo-btn").click(function (e) {
        e.preventDefault();
        let form = $(this).parents("form");

        Swal.fire({
            title: "Delete Confirmation",
            html: "You will delete this photo <strong>permanently</strong> and it can't be reverted, continue?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#435EBE",
            confirmButtonText: "Yes, delete it",
            cancelButtonText: "No, cancel it",
            allowOutsideClick: false,
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    // Delete Photo-end

    // Show Password-start
    let showPassword = function (showing) {
        if (showing.is(":checked")) {
            $(".password-form").attr("type", "text");
        } else {
            $(".password-form").attr("type", "password");
        }
    };

    $("#show-password-box").change(function () {
        showPassword($(this));
    });

    showPassword($("#show-password-box"));
    // Show Password-end

    // Password Changed-start
    let isPasswordChanged = $(".logout-checker").data("attr");

    if (isPasswordChanged) {
        Toastify({
            text: isPasswordChanged,
            close: true,
            duration: 5000,
            backgroundColor: "linear-gradient(to right, #00b07b, #96c93d)",
        }).showToast();

        let form = $(".logout-checker").parents("form");

        setTimeout(() => {
            Swal.fire({
                title: "Password Changed",
                html: "Your password has been changed, please <strong>re-login</strong> using your new password",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor:
                    "linear-gradient(to right, #486de8, #55b6d9)",
                cancelButtonColor: "#d33",
                confirmButtonText: "Take me out",
                cancelButtonText: "I'll logout later",
                allowOutsideClick: false,
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            });
        }, 5000);
    }
    // Password Changed-end

    // Logout Confirmation-start
    $("#logout-btn").click(function (e) {
        e.preventDefault();
        let form = $(this).parents("form");

        Swal.fire({
            title: "Logout Confirmation",
            text: "Do you sure want to be logged out?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#435EBE",
            confirmButtonText: "Yes, let me out",
            cancelButtonText: "No, cancel it",
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    // Logout Confirmation-end

    Echo.channel('status.changed')
    .listen('ServiceStatusChanged', (e) => {
        const serviceStatus = e.service.status_id
        if (serviceStatus == 1 ) {
            Toastify({
                text: "Antrian Baru",
                close: true,
                duration: 5000,
                backgroundColor: "linear-gradient(to right, #00b07b, #96c93d)",
            }).showToast();
        } else if (serviceStatus == 2 ) {
            Toastify({
                text: "Antrian Diambil",
                close: true,
                duration: 5000,
                backgroundColor: "linear-gradient(to right, #00b07b, #96c93d)",
            }).showToast();
        } else if (serviceStatus == 4 ) {
            Toastify({
                text: "Antrian Dibatalkan",
                close: true,
                duration: 5000,
                backgroundColor: "linear-gradient(to right, #ff0000, #ff6666)",
            }).showToast();
        }
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
});