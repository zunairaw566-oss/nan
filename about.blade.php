@extends('frontend.layouts.app')
@section('title', 'About')

@section('content')
<main class="position-relative overflow-hidden">
    <header class="header section bg-primary gradient-primary">
        <div class="container">
            <h1 class="fw-bold display-md-4 text-light">About Obejor Dev</h1>
            <p class="h4 text-light">A powerful SaaS-based POS and CRM platform designed to help businesses sell smarter, operate efficiently, and scale faster.</p>
        </div>
    </header>

    <div class="position-relative">
        <div class="shape-divider shape-divider-bottom shape-divider-curve shape-divider-fluid-x text-body-emphasis">
            <svg viewBox="0 0 2880 48" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 48h2880V0h-720C1442.5 52 720 0 720 0H0v48z" />
            </svg>
        </div>
    </div>

    <section class="section overview">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 text-center text-md-start">
                    <div class="section-heading">
                        <p class="text-success fw-bold mb-2">Why Obejor Dev?</p>
                        <h3 class="section-title fw-bold">Your complete solution for<br><span class="bold">Sales, CRM, and Operations</span></h3>
                        <p class="lead text-secondary">
                            Obejor Dev offers businesses a centralized platform to manage sales, customer relationships, billing, inventory, and reporting — all in one place.
                        </p>
                    </div>
                    <p class="mb-0">
                        Designed for both small teams and growing enterprises, our system brings automation, clarity, and control to your daily operations — without the need for complex setup or expensive infrastructure.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="card rounded-4 p-3 shadow text-center">
                                <i data-feather="calendar" width="36" height="36" class="stroke-primary"></i>
                                <p class="fw-bold mt-4">Smart Scheduling</p>
                                <p class="small text-muted">Plan team tasks, follow-ups, and sales events with calendar-based automation tools.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-info-subtle text-info rounded-4 p-3 shadow text-center">
                                <i data-feather="bar-chart" width="36" height="36" class="stroke-primary"></i>
                                <p class="fw-bold mt-4">Sales Dashboard</p>
                                <p class="small text-muted">Track performance in real-time and make data-driven decisions confidently.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card rounded-4 p-3 shadow text-center">
                                <i data-feather="mail" width="36" height="36" class="stroke-primary"></i>
                                <p class="fw-bold mt-4">CRM Inbox</p>
                                <p class="small text-muted">Manage leads, send messages, and nurture customer relationships — all in one view.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card rounded-4 p-3 shadow text-center">
                                <i data-feather="clipboard" width="36" height="36" class="stroke-primary"></i>
                                <p class="fw-bold mt-4">Invoices & Payments</p>
                                <p class="small text-muted">Automate billing, track due payments, and keep your cash flow healthy.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container bring-to-front">
            <div class="overflow-hidden shadow rounded-5 text-center overlay overlay-primary p-5 text-contrast image-background cover alpha-9" data-background-image="https://picsum.photos/350/200?random&gravity=south">
                <div class="content">
                    <div class="section-heading">
                        <i data-feather="cpu" width="36" height="36" class="stroke-light mb-4"></i>
                        <h2 class="section-title fw-bold text-light">Experience Obejor Dev</h2>
                    </div>
                    <a href="https://www.youtube.com/watch?v=eIqBLG43q9w" class="btn btn-lg btn-light" data-fslightbox>
                        <i data-feather="play" width="36" height="36" stroke-width="1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-body-secondary">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <i data-feather="box" width="36" height="36" class="stroke-success mb-2"></i>
                    <h3 class="counter fw-bold fs-3 mb-1">273+</h3>
                    <p class="text-muted">POS Features</p>
                </div>
                <div class="col-md-3">
                    <i data-feather="download-cloud" width="36" height="36" class="stroke-success mb-2"></i>
                    <h3 class="counter fw-bold fs-3 mb-1">654+</h3>
                    <p class="text-muted">Platform Downloads</p>
                </div>
                <div class="col-md-3">
                    <i data-feather="settings" width="36" height="36" class="stroke-success mb-2"></i>
                    <h3 class="counter fw-bold fs-3 mb-1">7,941+</h3>
                    <p class="text-muted">Active Businesses</p>
                </div>
                <div class="col-md-3">
                    <i data-feather="award" width="36" height="36" class="stroke-success mb-2"></i>
                    <h3 class="counter fw-bold fs-3 mb-1">654+</h3>
                    <p class="text-muted">New Installations</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section features bg-body-secondary">
        <div class="container">
            <div class="section-heading text-center">
                <h2 class="section-title fw-bold">Everything You Need to Operate Efficiently</h2>
                <p class="lead">Obejor Dev offers reliable tools to simplify operations, improve decision-making, and grow your business.</p>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-3"><i data-feather="smartphone" class="stroke-success mb-2" width="36"></i><p>Mobile-Ready</p></div>
                <div class="col-md-3"><i data-feather="settings" class="stroke-warning mb-2" width="36"></i><p>Highly Customizable</p></div>
                <div class="col-md-3"><i data-feather="award" class="stroke-info mb-2" width="36"></i><p>Clean Architecture</p></div>
                <div class="col-md-3"><i data-feather="star" class="stroke-primary mb-2" width="36"></i><p>Intuitive Design</p></div>
                <div class="col-md-3"><i data-feather="send" class="stroke-primary mb-2" width="36"></i><p>Prebuilt Pages</p></div>
                <div class="col-md-3">
                    <a href="https://wa.me/+2347040002622" class="_blank">
                      <h5 class="text-center">
                        <i data-feather="headphones" class="stroke-info mb-2" width="36"></i>
                        <p class="mb-0 text-secondary">Live Support</p>
                      </h5>
                    </a>
                  </div>                                  <div class="col-md-3"><i data-feather="hard-drive" class="stroke-warning mb-2" width="36"></i><p>Detailed Docs</p></div>
                <div class="col-md-3"><i data-feather="box" class="stroke-success mb-2" width="36"></i><p>Rich Components</p></div>
            </div>
        </div>
    </section>
</main>
@endsection
