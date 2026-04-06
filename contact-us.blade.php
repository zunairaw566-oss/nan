@extends('frontend.layouts.app')
@section('title', 'Contact Us')

@section('content')
<style>
    /* ===== THANK YOU PANEL STYLES ===== */
    .response-message {
        display: none;
        position: relative;
        max-width: 400px;
        margin: 20px auto;
        padding: 24px;
        background: #1f1f1f;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        text-align: center;
        color: #e0e0e0;
        font-family: Arial, sans-serif;
        overflow: hidden;
    }

    .response-message.show {
        display: block;
        animation: fadeIn 0.4s ease-out;
    }

    .response-message .icon {
        font-size: 2.5rem;
        color: #00d1a1;
        margin-bottom: 12px;
    }

    .response-message h3 {
        margin: 0 0 8px;
        font-weight: 500;
    }

    .response-message p {
        margin: 0;
        font-size: 0.95rem;
        line-height: 1.4;
        color: #cfcfcf;
    }

    .response-message .btn-close {
        position: absolute;
        top: 8px;
        right: 8px;
        background: transparent;
        border: none;
        color: #888;
        font-size: 1.2rem;
        line-height: 1;
        cursor: pointer;
    }

    .response-message .btn-close:hover {
        color: #fff;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
        }

        to {
            opacity: 0;
        }
    }

</style>

<main class="position-relative overflow-hidden">
    <header class="header section bg-primary gradient-primary">
        <div class="container pb-8">
            <h1 class="fw-bold display-md-4 text-light">Contact us</h1>
            <p class="h3 text-light">
                Get in touch and let us know how we can help. Fill out the form and we’ll be in touch as soon as possible.
            </p>
        </div>
    </header>

    <section class="section mt-n7">
        <div class="container bring-to-front pt-0">
            <div class="row align-items-center g-4">
                <div class="col-md-7 col-lg-6">
                    <div class="card rounded-4 shadow p-4">
                        <div class="card-body">

                            {{-- Contact Form --}}
                            <form id="contactForm" class="form-contact" novalidate>
                                <div class="mb-4">
                                    <label for="contact_email" class="fw-bold mb-0">Email address</label>
                                    <div class="small text-muted fst-italic mb-2">
                                        We'll never share your email with anyone else.
                                    </div>
                                    <input type="email" id="contact_email" name="email" class="form-control" placeholder="Valid Email" required>
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="contact_subject" class="form-label">Subject</label>
                                    <input type="text" id="contact_subject" name="subject" class="form-control" placeholder="Subject" required>
                                    <div class="invalid-feedback">Subject is required.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="contact_message" class="form-label">Message</label>
                                    <textarea id="contact_message" name="message" class="form-control" rows="3" placeholder="What do you want to let us know?" required></textarea>
                                    <div class="invalid-feedback">Please enter a message.</div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary shadow-primary" type="submit">
                                        Send Message
                                    </button>
                                </div>
                            </form>

                            {{-- Thank You Panel --}}
                            <div id="thankYouMessage" class="response-message">
                                <button type="button" class="btn-close" aria-label="Close">&times;</button>
                                <div class="icon"><i class="fas fa-envelope"></i></div>
                                <h3>Thank you for contacting us!</h3>
                                <p>Your message has been received. We’ll get back to you shortly.</p>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Contact Details --}}
                <div class="col-md-5 ms-md-auto">
                    <div class="d-flex align-items-center mt-md-5">
                        <i class="fas fa-map-marker fa-2x text-primary me-3"></i>
                        <div class="flex-fill">
                            <a href="https://www.google.com/maps/place/{{ urlencode(site()->office_address ?? '123 Street St, Your City') }}" target="_blank">
                                {!! site()->office_address ?? '123 Street St, Your City,<span class="d-block">YC Country</span>' !!}
                            </a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center my-4">
                        <i class="fas fa-phone fa-2x text-primary me-3"></i>
                        <div class="flex-fill">
                            <a href="tel:{{ site()->office_phone ?? '+11234567890' }}">
                                {{ site()->office_phone ?? '(123) 456-7890' }}
                            </a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center my-4">
                        <i class="fab fa-whatsapp fa-2x text-primary me-3"></i>
                        <div class="flex-fill">
                            <a href="https://wa.me/+2347040002622" class="_blank">+234 704 000 2622</a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <i class="fas fa-envelope fa-2x text-primary me-3"></i>
                        <div class="flex-fill">
                            <a href="mailto:{{ site()->office_email ?? 'support@example.com' }}">
                                {{ site()->office_email ?? 'support@example.com' }}
                            </a>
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
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();

        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalText = submitBtn.html();

        // Reset previous validation states
        form.find('.is-invalid').removeClass('is-invalid');

        // Show loading state
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...').prop('disabled', true);

        $.ajax({
            url: '{{ route("contact.send") }}',
            method: 'POST',
            data: form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Hide form and show thank you message
                    form.hide();
                    $('#thankYouMessage').addClass('show');

                    // Reset form
                    form[0].reset();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        const input = form.find(`[name="${field}"]`);
                        input.addClass('is-invalid');
                        input.next('.invalid-feedback').text(messages[0]);
                    });
                } else {
                    alert('Sorry, there was an error sending your message. Please try again.');
                }
            },
            complete: function() {
                // Reset button state
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Close thank you message
    $('.btn-close').on('click', function() {
        $('#thankYouMessage').removeClass('show');
        $('#contactForm').show();
    });
});
</script>
@endsection
