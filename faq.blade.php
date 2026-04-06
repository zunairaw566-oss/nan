@extends('frontend.layouts.app')
@section('title', 'Faqs')
@section('content')
<main class="position-relative overflow-hidden">
    <header class="header section bg-primary bg-gradient">
        <div class="container">
            <h1 class="fw-bold display-md-4 text-light">FAQs</h1>
            <p class="h3 text-light">Here are the answers to some of the most common questions we hear from our appreciated
                customers.</p>
        </div>
    </header>
    <div class="position-relative ">
        <div class="shape-divider shape-divider-bottom shape-divider-curve shape-divider-fluid-x text-body-emphasis"> <svg viewBox="0 0 2880 48" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 48h2880V0h-720C1442.5 52 720 0 720 0H0v48z" />
            </svg> </div>
    </div>
    <section class="section bg-body-secondary">
        <div class="container pb-10">
            <div class="row g-4">
                <div class="col-md-4">
                    <h2>Have <span class="fw-bold">questions?</span></h2>
                    <p class="lead">Still wondering how Obejor Dev can support your business?</p>
                    <p class="text-muted">Here are answers to some of the most common questions from our users to help you get started with clarity and confidence.</p>
                </div>
                <div class="col-md-8">
                    <div class="accordion" id="accordion-faqs">
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#fq1" aria-expanded="false">
                                    What’s included in the Obejor Dev package?
                                </a>
                            </div>
                            <div id="fq1" class="accordion-collapse collapse" data-bs-parent="#accordion-faqs">
                                <div class="accordion-body">
                                    Your purchase includes all HTML, CSS, JS files, reusable components, and detailed documentation. While demo images are excluded, you’ll have access to all layouts and source files to customize everything with ease.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="accordion-header">
                                <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#fq2" aria-expanded="false">
                                    How fast is your support response time?
                                </a>
                            </div>
                            <div id="fq2" class="accordion-collapse collapse" data-bs-parent="#accordion-faqs">
                                <div class="accordion-body">
                                    We typically respond within a few hours during business days. For urgent issues, we aim to assist you as quickly as possible to minimize downtime.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="accordion-header">
                                <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#fq3" aria-expanded="false">
                                    Do I need coding experience to customize it?
                                </a>
                            </div>
                            <div id="fq3" class="accordion-collapse collapse" data-bs-parent="#accordion-faqs">
                                <div class="accordion-body">
                                    Basic knowledge of HTML, CSS, and JavaScript will help you get the most out of your experience. We also provide clear documentation to guide you through customizations.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="accordion-header">
                                <a href="#" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#fq4" aria-expanded="false">
                                    Can I request a new feature?
                                </a>
                            </div>
                            <div id="fq4" class="accordion-collapse collapse" data-bs-parent="#accordion-faqs">
                                <div class="accordion-body">
                                    Absolutely! We welcome feedback. If your suggestion benefits the broader community, we may include it in a future update. Custom features can also be requested for an additional fee.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
