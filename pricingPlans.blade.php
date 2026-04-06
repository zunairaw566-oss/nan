@extends('frontend.layouts.app')
@section('title', 'Pricing Plans')

@section('content')
    <main class="position-relative overflow-hidden">
        <header class="header section bg-primary gradient-primary">
            <div class="container text-center">
                <h2 class="fw-bold display-md-4 text-light">Get started</h2>
                <p class="h5 text-light">Finally, the simple solutions that actually work for your business.</p>
            </div>
        </header>
        <section class="section">
            <div class="container pt-4">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row align-items-center">

                            <!-- Left Side: Product Name & Description -->
                            <div class="col-md-6 mb-4 mb-md-0">
                                <h2 class="fw-bold mb-3">{{ $product->name }}</h2>
                                <div class="text-muted">
                                    {!! $product->description !!}
                                </div>
                            </div>

                            <!-- Right Side: Product Image -->
                            <div class="col-md-6 text-center">
                                <img src="{{ asset($product->image) }}"
                                    alt="{{ $product->name }}" class="img-fluid rounded shadow-sm"
                                    style="max-height: 400px;">
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Demo Section -->
        @if($pricingPlans->count() > 0)
            @php
                $demoUrl = optional($demoCredentials)->store_url ?? 'https://demo.example.com';
                $demoEmail = optional($demoCredentials)->email ?? 'demo@admin.com';
                $demoPassword = optional($demoCredentials)->password ?? 'demo123456';

                if ($product->slug === 'school-management-system') {
                    $demoUrl = 'https://school.obejordev.com/demo-school/admin/auth/login';
                    $demoEmail = 'demo@hospital.com';
                    $demoPassword = 'demo123456';
                } elseif ($product->slug === 'hospital-management-system') {
                    $demoUrl = 'https://hms.obejordev.com/citycare-20260224103952/login';
                    $demoEmail = 'owner+citycare@hospital.com';
                    $demoPassword = 'Demo@123456';
                }
            @endphp
            <section class="section">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 text-center mb-5">
                            <div class="demo-header" data-aos="fade-up">
                                <span class="badge bg-success text-white px-3 py-2 rounded-pill mb-3">
                                    <i data-feather="monitor" class="me-2" style="width: 16px; height: 16px;"></i>
                                    Live Demo Available
                                </span>
                                <h2 class="fw-bold display-6 mb-3">Try {{ $product->name }} Before You Buy</h2>
                                <p class="lead text-muted">
                                    Experience the full power of our system with our interactive demo. No installation required
                                    – start exploring immediately!
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-center g-5">

                        <!-- Demo Access Panel -->
                        <div class="col-lg-8 mx-auto" data-aos="fade-in">
                            <div class="demo-access-panel">
                                <div class="card border-0 rounded-4 shadow-lg">
                                    <div class="card-body p-4">
                                        <div class="text-center mb-4">
                                            <div class="demo-icon bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                                style="width: 60px; height: 60px;">
                                                <i data-feather="monitor" class="text-primary"
                                                    style="width: 28px; height: 28px;"></i>
                                            </div>
                                            <h4 class="fw-bold mb-2">Access Demo Account</h4>
                                            <p class="text-muted">Use these credentials to explore all features</p>
                                        </div>

                                        <!-- Demo Credentials -->
                                        <div class="demo-credentials mb-4">
                                            <div class="credential-item rounded-3 p-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="flex-grow-1 me-3">
                                                        <small class="text-muted d-block">Demo URL</small>
                                                        <span class="fw-semibold text-truncate d-block"
                                                            style="max-width: 100%;">
                                                            {{ Str::limit($demoUrl, 30, '...') }}
                                                        </span>
                                                    </div>
                                                    <button class="btn btn-sm btn-outline-primary copy-btn flex-shrink-0"
                                                        data-copy="{{ $demoUrl }}">
                                                        <i data-feather="copy" style="width: 14px; height: 14px;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="credential-item rounded-3 p-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="flex-grow-1 me-3">
                                                        <small class="text-muted d-block">Username</small>
                                                        <span class="fw-semibold text-truncate d-block"
                                                            style="max-width: 100%;">
                                                            {{ $demoEmail }}
                                                        </span>
                                                    </div>
                                                    <button class="btn btn-sm btn-outline-primary copy-btn flex-shrink-0"
                                                        data-copy="{{ $demoEmail }}">
                                                        <i data-feather="copy" style="width: 14px; height: 14px;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="credential-item rounded-3 p-3 mb-4">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="flex-grow-1 me-3">
                                                        <small class="text-muted d-block">Password</small>
                                                        <span class="fw-semibold text-truncate d-block"
                                                            style="max-width: 100%;">
                                                            {{ $demoPassword }}
                                                        </span>
                                                    </div>
                                                    <button class="btn btn-sm btn-outline-primary copy-btn flex-shrink-0"
                                                        data-copy="{{ $demoPassword }}">
                                                        <i data-feather="copy" style="width: 14px; height: 14px;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <!-- Demo Features -->
                                            <div class="demo-features mb-4">
                                                <h6 class="fw-semibold mb-3">What's included in demo:</h6>
                                                <ul class="list-unstyled">
                                                    <li class="d-flex align-items-center mb-2">
                                                        <i data-feather="check-circle" class="text-success me-2"
                                                            style="width: 16px; height: 16px;"></i>
                                                        <small>Full admin dashboard access</small>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-2">
                                                        <i data-feather="check-circle" class="text-success me-2"
                                                            style="width: 16px; height: 16px;"></i>
                                                        <small>Sample data & transactions</small>
                                                    </li>
                                                    <li class="d-flex align-items-center mb-2">
                                                        <i data-feather="check-circle" class="text-success me-2"
                                                            style="width: 16px; height: 16px;"></i>
                                                        <small>All premium features unlocked</small>
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- Action Buttons -->
                                            <div class="d-grid gap-2">
                                                <!-- Update the launch demo button -->
                                                <a href="{{ $demoUrl }}"
                                                    target="_blank" class="btn btn-primary btn-lg">
                                                    <i data-feather="external-link" class="me-2"
                                                        style="width: 18px; height: 18px;"></i>
                                                    Launch Demo
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Demo Stats -->
                                    <div class="row mt-4 g-3">
                                        <div class="col-6">
                                            <div class="demo-stat text-center p-3 rounded-3 shadow-sm">
                                                <div class="stat-number fw-bold text-primary h4 mb-1">24/7</div>
                                                <small class="text-muted">Available</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="demo-stat text-center p-3 rounded-3 shadow-sm">
                                                <div class="stat-number fw-bold text-success h4 mb-1">1000+</div>
                                                <small class="text-muted">Daily Users</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </section>
        @endif


        <section class="section block card">
            <p class="fw-bold text-center text-gradient text-gradient-primary text-light mt-5 mb-2">Pricing plans</p>
            <h2 class="fw-bold display-md-4 text-center mt-2 mb-2">Choose your plan</h2>
            <div class="container">
                <div class="row align-items-center g-4">
                    @if($pricingPlans->count() > 0)
                        @foreach($pricingPlans as $plan)
                            <div class="col-md-4" style="z-index:1">
                                <div class="card border-0 rounded-4 shadow mb-4 mb-md-0" data-aos="fade-up">
                                    <div class="card-body py-4">
                                        <div class="row">
                                            <div class="col-md-12 mx-auto">
                                                <div class="pricing text-center mb-4">
                                                    <h4 class="fw-bold text-uppercase text-gradient text-gradient-primary">
                                                        {{ $plan->name }}
                                                    </h4>
                                                    <hr class="my-4">
                                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($plan->features), 120) }}</p>

                                                    <div class="mb-2">
                                                        @if($plan->free_trial > 0)
                                                            <small class="badge bg-success mb-2">Free Trial: {{ $plan->free_trial }}
                                                                Days</small>
                                                        @endif
                                                    </div>

                                                    <div>
                                                        <span class="display-md-6 text-sm">
                                                            {{ $plan->currency->symbol ?? '' }}{{ number_format($plan->price, 2) }}
                                                        </span>
                                                    </div>
                                                </div>

                                                <ul class="list-unstyled">
                                                    @if($plan->number_of_stores > 0)
                                                        <li class="d-flex align-items-center mb-2">
                                                            <div
                                                                class="icon-md bg-primary p-2 rounded-circle d-flex align-items-center me-3">
                                                                <i data-feather="home" class="stroke-light"></i>
                                                            </div>
                                                            <div class="flex-fill">
                                                                Stores Allowed: {{ $plan->number_of_stores }}
                                                            </div>
                                                        </li>
                                                    @endif

                                                    @if($plan->number_of_warehouses > 0)
                                                        <li class="d-flex align-items-center mb-2">
                                                            <div
                                                                class="icon-md bg-primary p-2 rounded-circle d-flex align-items-center me-3">
                                                                <i data-feather="package" class="stroke-light"></i>
                                                            </div>
                                                            <div class="flex-fill">
                                                                Warehouses Allowed: {{ $plan->number_of_warehouses }}
                                                            </div>
                                                        </li>
                                                    @endif

                                                    @if($plan->number_of_users > 0)
                                                        <li class="d-flex align-items-center mb-3">
                                                            <div
                                                                class="icon-md bg-primary p-2 rounded-circle d-flex align-items-center me-3">
                                                                <i data-feather="users" class="stroke-light"></i>
                                                            </div>
                                                            <div class="flex-fill">
                                                                Users Allowed: {{ $plan->number_of_users }}
                                                            </div>
                                                        </li>
                                                    @endif

                                                    @foreach(explode("\n", strip_tags($plan->features)) as $feature)
                                                        @if(trim($feature))
                                                            <li>
                                                                <div class="d-flex align-items-center mb-3">
                                                                    <div
                                                                        class="icon-md bg-success p-2 rounded-circle d-flex align-items-center me-3">
                                                                        <i data-feather="check" class="stroke-light"></i>
                                                                    </div>
                                                                    <div class="flex-fill">{{ trim($feature) }}</div>
                                                                </div>
                                                            </li>
                                                        @endif
                                                    @endforeach

                                                    {{-- New Custom Plan Feature for all regular plans --}}
                                                    <li>
                                                        <div class="d-flex align-items-center mb-3">
                                                            <div
                                                                class="icon-md bg-warning p-2 rounded-circle d-flex align-items-center me-3">
                                                                <i data-feather="settings" class="stroke-light"></i>
                                                            </div>
                                                            <div class="flex-fill">
                                                                Need custom POS features for your business?
                                                                <a href="{{ route('frontend.contact-us') }}"
                                                                    class="text-decoration-none fw-bold text-warning">
                                                                    CONTACT US
                                                                </a>
                                                                for tailored solutions
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <a href="javascript:void(0);"
                                        class="btn btn-primary btn-lg rounded-top-0 rounded-bottom-4 py-4 pay-now"
                                        data-id="{{ $plan->id }}" data-has-trial="{{ $plan->free_trial > 0 ? 'yes' : 'no' }}">
                                        <span class="btn-text">
                                            {{ $plan->free_trial > 0 ? 'Start for Free' : 'Buy Now' }}
                                        </span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="feather feather-arrow-right ms-3" width="24"
                                            height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12 5 19 12 12 19"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        {{-- ✅ Static Custom Plan --}}
                        @if(!in_array($product->slug, ['hospital-management-system', 'school-management-system']))
                        <div class="col-md-4" style="z-index:1">
                            <div class="card border-0 rounded-4 shadow mb-4 mb-md-0" data-aos="fade-up">
                                <div class="card-body py-4">
                                    <div class="row">
                                        <div class="col-md-12 mx-auto">
                                            <div class="pricing text-center mb-4">
                                                <h4 class="fw-bold text-uppercase text-gradient text-gradient-primary">Custom
                                                    Plan</h4>
                                                <hr class="my-4">
                                                <p>Need something unique or enterprise-level? Let us craft a plan tailored just
                                                    for your business needs.</p>
                                            </div>
                                            <ul class="list-unstyled">
                                                <li class="d-flex align-items-center mb-3">
                                                    <div
                                                        class="icon-md bg-warning p-2 rounded-circle d-flex align-items-center me-3">
                                                        <i data-feather="settings" class="stroke-light"></i>
                                                    </div>
                                                    <div class="flex-fill">Tailored Features</div>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <div
                                                        class="icon-md bg-warning p-2 rounded-circle d-flex align-items-center me-3">
                                                        <i data-feather="phone" class="stroke-light"></i>
                                                    </div>
                                                    <div class="flex-fill">Priority Support</div>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <div
                                                        class="icon-md bg-warning p-2 rounded-circle d-flex align-items-center me-3">
                                                        <i data-feather="message-circle" class="stroke-light"></i>
                                                    </div>
                                                    <div class="flex-fill">1-on-1 Consultation</div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('frontend.contact-us') }}"
                                    class="btn btn-primary btn-lg rounded-top-0 rounded-bottom-4 py-4">
                                    <span class="btn-text">Contact Us</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="feather feather-arrow-right ms-3" width="24"
                                        height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        @endif

                        {{-- ✅ Static Reseller Plan --}}
                        @if(!in_array($product->slug, ['hospital-management-system', 'school-management-system']))
                        <div class="col-md-4" style="z-index:1">
                            <div class="card border-0 rounded-4 shadow mb-4 mb-md-0" data-aos="fade-up">
                                <div class="card-body py-4">
                                    <div class="row">
                                        <div class="col-md-12 mx-auto">
                                            <div class="pricing text-center mb-4">
                                                <h4 class="fw-bold text-uppercase text-gradient text-gradient-primary">Reseller
                                                    Plan</h4>
                                                <hr class="my-4">
                                                <p>Expand your business horizons. Our Reseller Plan is designed for partners
                                                    looking to scale with us.</p>
                                            </div>
                                            <ul class="list-unstyled">
                                                <li class="d-flex align-items-center mb-3">
                                                    <div
                                                        class="icon-md bg-primary p-2 rounded-circle d-flex align-items-center me-3">
                                                        <i data-feather="briefcase" class="stroke-light"></i>
                                                    </div>
                                                    <div class="flex-fill">Bulk Company Discounts</div>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <div
                                                        class="icon-md bg-primary p-2 rounded-circle d-flex align-items-center me-3">
                                                        <i data-feather="trending-up" class="stroke-light"></i>
                                                    </div>
                                                    <div class="flex-fill">Scalable Growth</div>
                                                </li>
                                                <li class="d-flex align-items-center mb-3">
                                                    <div
                                                        class="icon-md bg-primary p-2 rounded-circle d-flex align-items-center me-3">
                                                        <i data-feather="user-plus" class="stroke-light"></i>
                                                    </div>
                                                    <div class="flex-fill">Partner Support</div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('reseller.form') }}"
                                    class="btn btn-primary btn-lg rounded-top-0 rounded-bottom-4 py-4">
                                    <span class="btn-text">Become a Reseller</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="feather feather-arrow-right ms-3" width="24"
                                        height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        @endif

                    @else
                        <div class="col-12 text-center mt-5">
                            <h4 class="text-white-50 fw-bold">No pricing plans available for this product at the moment.</h4>
                            <p class="text-muted">Please check back later or contact support for more info.</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Product Training Video Section -->
        @if($product->embedded_video)
            <section class="section">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 text-center mb-5">
                            <div class="training-header" data-aos="fade-up">
                                <span class="badge bg-primary text-white px-3 py-2 rounded-pill mb-3">
                                    <i data-feather="play-circle" class="me-2" style="width: 16px; height: 16px;"></i>
                                    Quick Start Guide
                                </span>
                                <h2 class="fw-bold display-6 mb-3">Your Application in Action – Training & Tips</h2>
                                <p class="lead text-muted">
                                    Watch our comprehensive training video to learn how {{ $product->name }} can transform your
                                    business operations and boost your sales.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-center">
                        <!-- Video Section -->
                        <div class="col-lg-8 mb-4 mb-lg-0" data-aos="fade-right">
                            <div class="video-container position-relative">
                                <div class="video-wrapper rounded-4 overflow-hidden shadow-lg">
                                    <iframe width="100%" height="450"
                                        src="{{ $product->embedded_video ?: 'https://www.youtube.com/embed/2KTk8WMRFpE?si=TBHFUxu782rwVJu8' }}"
                                        title="Product Training Video" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen class="training-video">
                                    </iframe>
                                </div>
                                <div
                                    class="video-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                                    <div class="play-button-overlay bg-primary rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; opacity: 0.9;">
                                        <i data-feather="play" class="text-white"
                                            style="width: 32px; height: 32px; margin-left: 4px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Training Benefits -->
                        <div class="col-lg-4" data-aos="fade-left">
                            <div class="training-benefits">
                                <h4 class="fw-bold mb-4">What You'll Learn</h4>

                                <div class="benefit-item d-flex align-items-start mb-3">
                                    <div class="benefit-icon bg-success rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px; min-width: 40px;">
                                        <i data-feather="shopping-cart" class="text-white"
                                            style="width: 20px; height: 20px;"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Sales Management</h6>
                                        <p class="text-muted small mb-0">Process transactions, manage inventory, and handle
                                            customer data efficiently.</p>
                                    </div>
                                </div>

                                <div class="benefit-item d-flex align-items-start mb-3">
                                    <div class="benefit-icon bg-info rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px; min-width: 40px;">
                                        <i data-feather="bar-chart-2" class="text-white" style="width: 20px; height: 20px;"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Analytics & Reports</h6>
                                        <p class="text-muted small mb-0">Generate detailed reports and gain insights into your
                                            business performance.</p>
                                    </div>
                                </div>

                                <div class="benefit-item d-flex align-items-start mb-3">
                                    <div class="benefit-icon bg-warning rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px; min-width: 40px;">
                                        <i data-feather="settings" class="text-white" style="width: 20px; height: 20px;"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">System Setup</h6>
                                        <p class="text-muted small mb-0">Configure your POS system, add products, and customize
                                            settings for your business.</p>
                                    </div>
                                </div>

                                <div class="benefit-item d-flex align-items-start mb-4">
                                    <div class="benefit-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px; min-width: 40px;">
                                        <i data-feather="users" class="text-white" style="width: 20px; height: 20px;"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Team Management</h6>
                                        <p class="text-muted small mb-0">Add staff members, set permissions, and manage user
                                            roles effectively.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Training Resources -->
                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="training-resources rounded-4 p-4 shadow-sm" data-aos="fade-up">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h5 class="fw-bold mb-2">Need More Help?</h5>
                                        <p class="text-muted mb-0">Access our complete training library, documentation, and get
                                            personalized support from our experts.</p>
                                    </div>
                                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                        <a href="{{ route('frontend.products.show', $product->slug) }}"
                                            class="btn btn-outline-primary me-2">
                                            <i data-feather="book-open" class="me-2" style="width: 16px; height: 16px;"></i>
                                            Documentation
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

    </main>

    <style>
        .training-video {
            transition: all 0.3s ease;
        }

        .video-container:hover .training-video {
            transform: scale(1.02);
        }

        .video-overlay {
            opacity: 0;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .video-container:hover .video-overlay {
            opacity: 1;
        }

        .play-button-overlay {
            transform: scale(0.8);
            transition: all 0.3s ease;
        }

        .video-container:hover .play-button-overlay {
            transform: scale(1);
            box-shadow: 0 10px 30px rgba(0, 123, 255, 0.3);
        }

        .benefit-icon {
            transition: all 0.3s ease;
        }

        .benefit-item:hover .benefit-icon {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .training-stats {
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .training-stats:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .training-resources {
            border: 1px solid rgb(98 98 98 / 50%);
            transition: all 0.3s ease;
        }

        .training-resources:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .video-wrapper {
            position: relative;
            overflow: hidden;
        }

        .video-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(0, 123, 255, 0.1), rgba(40, 167, 69, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
            z-index: 1;
        }

        .video-container:hover .video-wrapper::before {
            opacity: 1;
        }

        /* Demo Section Styles */
        .demo-preview {
            transition: all 0.3s ease;
        }

        .demo-preview:hover {
            transform: translateY(-5px);
        }

        .browser-mockup {
            background: #fff;
            transition: all 0.3s ease;
        }

        .browser-mockup:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
        }

        .demo-widget {
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .demo-widget:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            transform: translateY(-2px);
        }

        .demo-access-panel .card {
            transition: all 0.3s ease;
        }

        .demo-access-panel .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
        }

        /* Add this to your existing styles */
        .credential-item .text-truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .credential-item {
            transition: all 0.3s ease;
            border: 1px solid #3f4953;
        }

        .credential-item:hover {
            border-color: #007bff;
            background: rgba(0, 123, 255, 0.05) !important;
        }

        .copy-btn {
            transition: all 0.3s ease;
        }

        .copy-btn:hover {
            transform: scale(1.1);
        }

        .copy-btn.copied {
            background: #28a745 !important;
            border-color: #28a745 !important;
            color: white !important;
        }

        .demo-stat {
            transition: all 0.3s ease;
            border: 1px solid #4d5863;
        }

        .demo-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
            border-color: #007bff;
        }

        .demo-cta {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            transition: all 0.3s ease;
        }

        .demo-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.3);
        }

        .demo-icon {
            transition: all 0.3s ease;
        }

        .demo-access-panel:hover .demo-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .browser-btn {
            transition: all 0.3s ease;
        }

        .browser-header:hover .browser-btn {
            transform: scale(1.2);
        }

        .demo-screen {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .demo-screen::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        @media (max-width: 768px) {
            .demo-screen {
                height: 250px !important;
            }

            .demo-widget {
                margin-bottom: 0.5rem !important;
            }

            .credential-item {
                margin-bottom: 0.75rem !important;
            }

            .demo-stat {
                margin-bottom: 1rem;
            }
        }

        @media (max-width: 768px) {
            .training-video {
                height: 250px;
            }

            .play-button-overlay {
                width: 60px !important;
                height: 60px !important;
            }

            .play-button-overlay i {
                width: 24px !important;
                height: 24px !important;
            }
        }
    </style>
@endsection

@section('customJs')
    <script>
        $(document).on('click', '.pay-now', function () {
            let planId = $(this).data('id');

            window.location.href = '/subscription?plan_id=' + planId;
        });

        // Copy functionality for demo credentials
        $(document).on('click', '.copy-btn', function () {
            const textToCopy = $(this).data('copy');
            const $btn = $(this);

            navigator.clipboard.writeText(textToCopy).then(function () {
                const originalHtml = $btn.html();
                $btn.html('Copied!').addClass('btn-success').removeClass('btn-outline-primary');

                setTimeout(function () {
                    $btn.html(originalHtml).removeClass('btn-success').addClass('btn-outline-primary');
                }, 1500);
            });
        });

    </script>
@endsection

<style>
    .pay-now.disabled,
    .pay-now:disabled {
        pointer-events: none;
        opacity: 0.7;
        cursor: not-allowed;
        transition: none;
    }
</style>
