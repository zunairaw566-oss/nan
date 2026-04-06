@extends('frontend.layouts.app')
@section('title', 'Submit Subscription Form')

@section('content')
<main class="position-relative overflow-hidden">
    <header class="header section bg-primary gradient-primary">
        <div class="container text-center">
            <h2 class="fw-bold display-md-4 text-light">Start your subscription</h2>
            <p class="h5 text-light">Finally, the simple solutions that actually work for your business.</p>
        </div>
    </header>

    <section class="section">
        <div class="container pt-4">
            <div class="row justify-content-center py-5">
                <div class="col-md-8">
                    <div class="card shadow rounded-4 p-4">
                        <h5 class="text-center mb-4">Tell us a bit about yourself to start your subscription</h5>
                        <hr>
                        <form id="subscriptionForm">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">

                            <!-- name, phone, company, email, referral_by always shown -->
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter your full name">
                                <div id="name_error"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="Enter your phone number">
                                <div id="phone_error"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text" name="company" class="form-control" placeholder="Company name">
                                <div id="company_error"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="This will be your store email and for login">
                                <div id="email_error"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Referral By</label>
                                <input type="text" name="referral_by" class="form-control" placeholder="Enter referral name (optional)">
                                <div id="referral_by_error"></div>
                            </div>

                            @guest
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" class="form-control" placeholder="This will be your dashboard password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                        <svg width="16" height="16" fill="currentColor" class="eye-icon" viewBox="0 0 16 16">
                                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                                        </svg>
                                        <svg width="16" height="16" fill="currentColor" class="eye-slash-icon d-none" viewBox="0 0 16 16">
                                            <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588zM5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z"/>
                                            <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829l-2.83-2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12-.708.708z"/>
                                        </svg>
                                    </button>
                                </div>
                                <small>Atleas 8 characters strong password</small>
                                <div id="password_error"></div>
                            </div>
                            @endguest

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@section('customJs')
<script>
    $('#subscriptionForm').submit(function(e) {
        e.preventDefault();

        let button = $(this).find('button[type="submit"]');
        let originalHtml = button.html();
        button.prop('disabled', true).html(`<span class="spinner-border spinner-border-sm"></span> Processing...`);

        // Remove old errors
        $('.text-danger').text('');

        $.ajax({
            url: '/subscription/submit',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                button.prop('disabled', false).html(originalHtml);

                if (response.status === true) {
                    notyf.success(response.message);
                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 1000);
                }
                else if (response.errors) {
                    $.each(response.errors, function(key, value) {
                        $(`#${key}_error`).addClass('text-danger small mt-1').text(value[0]);
                    });
                }
                else {
                    notyf.error(response.message || "Something went wrong!");
                }
            },
            error: function() {
                button.prop('disabled', false).html(originalHtml);
                notyf.error("Something went wrong!");
            }
        });
    });

    // Toggle password visibility
    $(document).on('click', '.toggle-password', function() {
        let passwordInput = $(this).siblings('input[type="password"], input[type="text"]');
        let eyeIcon = $(this).find('.eye-icon');
        let eyeSlashIcon = $(this).find('.eye-slash-icon');

        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            eyeIcon.addClass('d-none');
            eyeSlashIcon.removeClass('d-none');
        } else {
            passwordInput.attr('type', 'password');
            eyeIcon.removeClass('d-none');
            eyeSlashIcon.addClass('d-none');
        }
    });

</script>
@endsection
