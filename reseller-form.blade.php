@extends('frontend.layouts.app')
@section('title', 'Reseller Plan Inquiry')

@section('content')
    <main class="position-relative overflow-hidden">
        <header class="header section bg-primary gradient-primary">
            <div class="container text-center">
                <h2 class="fw-bold display-md-4 text-light">Become a Reseller</h2>
                <p class="h5 text-light">Grow your business by offering our solutions to your clients.</p>
            </div>
        </header>

        <section class="section">
            <div class="container pt-4">
                <div class="row justify-content-center py-5">
                    <div class="col-md-8">
                        <div class="card shadow rounded-4 p-4">
                            <div id="formContainer">
                                <h5 class="text-center mb-4">Reseller Plan Inquiry Form</h5>
                                <hr>
                                <form id="resellerForm">
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" name="name" class="form-control"
                                                placeholder="Enter your full name" required>
                                            <div id="name_error"></div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control"
                                                placeholder="Enter your email" required>
                                            <div id="email_error"></div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Phone Number</label>
                                            <input type="text" name="phone" class="form-control"
                                                placeholder="Enter your phone number" required>
                                            <div id="phone_error"></div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">How many companies do you have?</label>
                                            <input type="text" name="companies_count" class="form-control"
                                                placeholder="e.g. 10 companies" required>
                                            <div id="companies_count_error"></div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Preferred Duration</label>
                                        <select name="duration" class="form-control" required>
                                            <option value="">Select Duration</option>
                                            <option value="monthly">Monthly</option>
                                            <option value="yearly">Yearly</option>
                                        </select>
                                        <div id="duration_error"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Why do you need this plan?</label>
                                        <textarea name="reason" class="form-control" rows="3"
                                            placeholder="Tell us about your needs..." required></textarea>
                                        <div id="reason_error"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Who are your target companies/clients?</label>
                                        <textarea name="target_companies" class="form-control" rows="3"
                                            placeholder="Describe the companies you are selling to..." required></textarea>
                                        <div id="target_companies_error"></div>
                                    </div>

                                    <div class="d-grid mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg">Submit Inquiry</button>
                                    </div>
                                </form>
                            </div>

                            <div id="thankYouMessage" class="text-center py-5 d-none">
                                <div class="mb-4">
                                    <i class="ti ti-circle-check-filled text-success" style="font-size: 80px;"></i>
                                </div>
                                <h2 class="fw-bold mb-3">Thank You!</h2>
                                <p class="h5 text-muted mb-0">Your inquiry has been submitted successfully. Our team will
                                    contact you shortly.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('customJs')
    <script>
        $('#resellerForm').submit(function (e) {
            e.preventDefault();

            let button = $(this).find('button[type="submit"]');
            let originalHtml = button.html();
            button.prop('disabled', true).html(`<span class="spinner-border spinner-border-sm"></span> Submitting...`);

            // Remove old errors
            $('.text-danger').text('').removeClass('text-danger small mt-1');

            $.ajax({
                url: '{{ route("reseller.submit") }}',
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    button.prop('disabled', false).html(originalHtml);

                    if (response.status === true) {
                        $('#formContainer').fadeOut(400, function () {
                            $('#thankYouMessage').removeClass('d-none').hide().fadeIn(400);
                        });
                    }
                    else if (response.errors) {
                        $.each(response.errors, function (key, value) {
                            $(`#${key}_error`).addClass('text-danger small mt-1').text(value[0]);
                        });
                    }
                    else {
                        if (typeof notyf !== 'undefined') {
                            notyf.error(response.message || "Something went wrong!");
                        } else {
                            alert(response.message || "Something went wrong!");
                        }
                    }
                },
                error: function () {
                    button.prop('disabled', false).html(originalHtml);
                    if (typeof notyf !== 'undefined') {
                        notyf.error("Something went wrong!");
                    } else {
                        alert("Something went wrong!");
                    }
                }
            });
        });
    </script>
@endsection