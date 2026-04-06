@extends('frontend.layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/front/css/custom/index.css') }}">
<main class="position-relative overflow-hidden home-index-page">
    {{-- SECTION: Hero --}}
      

     <header class="header developers-header section text-white hero-product-header relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 z-0">
            <div class="absolute left-[8%] top-[8%] h-56 w-56 rounded-full bg-[linear-gradient(135deg,#ff9100_0%,#ff5e00_100%)] opacity-20 blur-3xl animate-new-float"></div>
            <div class="absolute bottom-0 right-[6%] h-72 w-72 rounded-full bg-orange-500/10 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.04] [background-image:radial-gradient(circle_at_1px_1px,rgba(255,255,255,0.85)_1px,transparent_0)] [background-size:24px_24px]"></div>
        </div> 

        <div class="container relative z-10 overflow-hidden pb-10 pt-8 lg:pb-14 lg:pt-10">
            @php
                $heroProducts = collect(products())->take(3);
                $heroStaticSlides = [
                    [
                        'badge' => 'Enterprise POS Platform',
                        'title' => 'POS Management System',
                        'description_html' => 'Run billing, inventory, and sales from one clean dashboard built for fast daily operations. Get <strong class="hero-highlight">real-time stock visibility</strong>, <em class="hero-emphasis">smart reporting</em>, and smoother checkout flows that help your team serve customers faster.',
                        'image' => 'uploads/products/pos.webp',
                    ],
                    [
                        'badge' => 'Smart Campus Platform',
                        'title' => 'School Management System',
                        'description_html' => 'Manage students, staff, attendance, and fee workflows with one centralized school platform. Simplify admissions, class scheduling, and communication while keeping <strong class="hero-highlight">teachers, parents, and students</strong> connected in <em class="hero-emphasis">one secure system</em>.',
                        'image' => 'uploads/products/school.webp',
                    ],
                    [
                        'badge' => 'Connected Care Platform',
                        'title' => 'Hospital Management System',
                        'description_html' => 'Streamline appointments, patient records, and administration with a reliable hospital suite. Coordinate departments, manage billing and pharmacy processes, and improve patient care with <strong class="hero-highlight">accurate data access</strong> and <em class="hero-emphasis">faster workflows</em>.',
                        'image' => 'uploads/products/hms.webp',
                    ],
                ];
            @endphp

            @if($heroProducts->isNotEmpty())
                <div id="heroProductsCarousel" class="carousel slide hero-editorial-carousel" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-inner overflow-visible">
                        @foreach($heroProducts as $product)
                            @php
                                $slide = $heroStaticSlides[$loop->index] ?? null;
                                $slideTitle = $slide['title'] ?? $product->name;
                                $slideDescription = $slide['description'] ?? Str::limit(strip_tags($product->description), 180);
                                $slideDescriptionHtml = $slide['description_html'] ?? null;
                                $slideBadge = $slide['badge'] ?? ('Product ' . $loop->iteration);
                                $slideImage = $slide['image'] ?? (app()->environment('production') ? asset($product->image, '/') : asset($product->image));
                            @endphp

                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <div class="hero-editorial-card">
                                    <div class="hero-editorial-grid">
                                        <div class="hero-editorial-content ">
                                            <div class="hero-editorial-content__inner">
                                                <div class="hero-editorial-brand-row">
                                                    <span class="hero-editorial-badge">{{ $slideBadge }}</span>
                                                </div>

                                                <h1 class="hero-editorial-title">
                                                    {{ $slideTitle }}
                                                </h1>

                                                <div class="hero-editorial-description">
                                                    @if($slideDescriptionHtml)
                                                        {!! $slideDescriptionHtml !!}
                                                    @else
                                                        <p>{{ $slideDescription }}</p>
                                                    @endif
                                                </div>

                                                <div class="hero-editorial-actions">
                                                    <a href="{{ route('pricing-plans', $product->slug) }}" class="hero-btn hero-btn-primary">
                                                        <span>Get Started</span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="hero-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M5 12h14"></path>
                                                            <path d="M13 5l7 7-7 7"></path>
                                                        </svg>
                                                    </a>

                                                    <a href="{{ route('frontend.products.show', $product->slug) }}" class="hero-btn hero-btn-secondary">
                                                        <span>View Details</span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="hero-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M7 17L17 7"></path>
                                                            <path d="M8 7h9v9"></path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="hero-editorial-visual animate-new-fade-in-up">
                                            <div class="hero-editorial-image-frame">
                                                <img src="{{ $slideImage }}" alt="{{ $slideTitle }}">
                                                <div class="hero-editorial-image-glow"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="hero-editorial-controls nt-flex nt-flex-col nt-items-center nt-justify-center nt-gap-6 nt-mt-8">
                        <div class="carousel-indicators hero-product-indicators hero-editorial-indicators m-0 nt-static nt-flex nt-justify-center">
                            @foreach($heroProducts as $product)
                                <button
                                    type="button"
                                    data-bs-target="#heroProductsCarousel"
                                    data-bs-slide-to="{{ $loop->index }}"
                                    class="{{ $loop->first ? 'active' : '' }}"
                                    aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                    aria-label="Slide {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>

                        <div class="hero-editorial-nav">
                            <button class="hero-editorial-nav-btn" type="button" data-bs-target="#heroProductsCarousel" data-bs-slide="prev" aria-label="Previous slide">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 18l-6-6 6-6"></path>
                                </svg>
                            </button>
                            <button class="hero-editorial-nav-btn" type="button" data-bs-target="#heroProductsCarousel" data-bs-slide="next" aria-label="Next slide">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 18l6-6-6-6"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </header> 
    
     
    {{-- SECTION: Core Capabilities --}}
       <section class="feature-section ">
    <div class="container">

        <!-- Heading -->
        <div class="section-header">
            <span class="badge">Core Capabilities</span>

            <h2>
                Smarter Systems for Modern Business Growth
            </h2>

            <p>
                Powerful tools designed to simplify operations, strengthen customer relationships,
                and help your business scale with confidence.
            </p>
        </div>

        <!-- Grid -->
        <div class="feature-grid">

            <!-- Card 1 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="users"></i>
                </div>
                <h4 class="feature-title">Smart CRM & Engagement</h4>
                <p class="feature-text">
                    Turn leads into loyal customers with automation and personalized outreach.
                </p>
                <a href="#" class="feature-link">Learn more</a>
            </div>

            <!-- Card 2 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="credit-card"></i>
                </div>
                <h4 class="feature-title">Integrated Billing & POS</h4>
                <p class="feature-text">
                    Manage transactions, inventory, and invoicing in one unified system.
                </p>
                <a href="#" class="feature-link">Learn more</a>
            </div>

            <!-- Card 3 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="bar-chart-2"></i>
                </div>
                <h4 class="feature-title">Business Intelligence</h4>
                <p class="feature-text">
                    Gain insights with real-time analytics and performance tracking dashboards.
                </p>
                <a href="#" class="feature-link">Learn more</a>
            </div>

            <!-- Card 4 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="layers"></i>
                </div>
                <h4 class="feature-title">Workflow Automation</h4>
                <p class="feature-text">
                    Eliminate repetitive tasks and boost efficiency with smart automation.
                </p>
                <a href="#" class="feature-link">Learn more</a>
            </div>

            <!-- Card 5 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="shield"></i>
                </div>
                <h4 class="feature-title">Secure Data Management</h4>
                <p class="feature-text">
                    Protect your data with structured access control and secure systems.
                </p>
                <a href="#" class="feature-link">Learn more</a>
            </div>

            <!-- Card 6 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="zap"></i>
                </div>
                <h4 class="feature-title">Scalable Performance</h4>
                <p class="feature-text">
                    Built for growth with high performance and flexible architecture.
                </p>
                <a href="#" class="feature-link">Learn more</a>
            </div>

        </div>
    </div>
</section>



    <!-- <section class="section relative overflow-hidden py-20 sm:py-24 lg:py-28">

        <div class="pointer-events-none absolute inset-0 z-0">
            <div class="absolute left-[8%] top-[10%] h-56 w-56 rounded-full bg-[linear-gradient(135deg,#667eea_0%,#764ba2_100%)] opacity-20 blur-3xl animate-new-float"></div>
            <div class="absolute right-[8%] bottom-[8%] h-64 w-64 rounded-full bg-violet-500/10 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.04] [background-image:radial-gradient(circle_at_1px_1px,rgba(255,255,255,0.85)_1px,transparent_0)] [background-size:24px_24px]"></div>
        </div>

        <div class="container relative z-10">
            <div class="mx-auto max-w-3xl text-center animate-new-fade-in-up">
                <span class="inline-flex items-center rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-slate-300 backdrop-blur-xl">
                    Core Capabilities
                </span>
                <h2 class="mt-5 text-3xl font-semibold tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Smarter Systems for
                    <span class="new-gradient-text">Modern Business Growth</span>
                </h2>
                <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                    Powerful tools designed to simplify operations, strengthen customer relationships, and give your business the visibility it needs to scale with confidence.
                </p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                <article class="feature-premium-card animate-new-fade-in-up">
                    <div class="feature-premium-card__shine"></div>
                    <div class="feature-premium-card__inner">
                        <div class="feature-premium-card__icon">
                            <i data-feather="users" class="h-8 w-8"></i>
                        </div>
                        <h4 class="feature-premium-card__title">Smart CRM &amp; Engagement</h4>
                        <p class="feature-premium-card__text">
                            Turn leads into loyal customers with our powerful CRM. Automate follow-ups, personalize outreach, and build lasting relationships — all from a single dashboard.
                        </p>
                    </div>
                </article>

                <article class="feature-premium-card animate-new-fade-in-up [animation-delay:120ms]">
                    <div class="feature-premium-card__shine"></div>
                    <div class="feature-premium-card__inner">
                        <div class="feature-premium-card__icon">
                            <i data-feather="credit-card" class="h-8 w-8"></i>
                        </div>
                        <h4 class="feature-premium-card__title">Integrated Billing &amp; POS</h4>
                        <p class="feature-premium-card__text">
                            Manage sales, inventory, and billing in real-time. Our all-in-one POS &amp; billing suite helps you track payments, generate invoices, and run your business smoothly.
                        </p>
                    </div>
                </article>

                <article class="feature-premium-card animate-new-fade-in-up [animation-delay:240ms]">
                    <div class="feature-premium-card__shine"></div>
                    <div class="feature-premium-card__inner">
                        <div class="feature-premium-card__icon">
                            <i data-feather="bar-chart-2" class="h-8 w-8"></i>
                        </div>
                        <h4 class="feature-premium-card__title">Business Intelligence</h4>
                        <p class="feature-premium-card__text">
                            Make smarter decisions with real-time analytics. Monitor sales, track performance, and visualize growth with custom reports built for business owners like you.
                        </p>
                    </div>
                </article>

                <article class="feature-premium-card animate-new-fade-in-up [animation-delay:360ms]">
                    <div class="feature-premium-card__shine"></div>
                    <div class="feature-premium-card__inner">
                        <div class="feature-premium-card__icon">
                            <i data-feather="layers" class="h-8 w-8"></i>
                        </div>
                        <h4 class="feature-premium-card__title">Workflow Automation</h4>
                        <p class="feature-premium-card__text">
                            Streamline repetitive tasks with smart automation flows. Reduce manual work, improve accuracy, and help your team focus on high-value activities every day.
                        </p>
                    </div>
                </article>

                <article class="feature-premium-card animate-new-fade-in-up [animation-delay:480ms]">
                    <div class="feature-premium-card__shine"></div>
                    <div class="feature-premium-card__inner">
                        <div class="feature-premium-card__icon">
                            <i data-feather="shield" class="h-8 w-8"></i>
                        </div>
                        <h4 class="feature-premium-card__title">Secure Data Management</h4>
                        <p class="feature-premium-card__text">
                            Keep business-critical information protected with reliable access control, organized records, and a secure system architecture built for long-term confidence.
                        </p>
                    </div>
                </article>

                <article class="feature-premium-card animate-new-fade-in-up [animation-delay:600ms]">
                    <div class="feature-premium-card__shine"></div>
                    <div class="feature-premium-card__inner">
                        <div class="feature-premium-card__icon">
                            <i data-feather="zap" class="h-8 w-8"></i>
                        </div>
                        <h4 class="feature-premium-card__title">Scalable Performance</h4>
                        <p class="feature-premium-card__text">
                            Grow without friction using systems built for speed, flexibility, and expansion. From startups to enterprises, your platform stays ready for what comes next.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section> -->
    {{-- SECTION: Why Choose Obejor Dev? --}}
      <section class="stripe-feature">
    <div class="container">

        {{-- HEADER --}}
        <div class="stripe-header text-center">
            <h2>Why choose Obejor Dev</h2>
            <p>
                Everything you need to manage, scale, and automate your business — all in one platform.
            </p>
        </div>

        {{-- CONTENT --}}
        <div class="stripe-feature-grid">

    {{-- LEFT --}}
    <div class="stripe-feature-list">

        <div class="feature-item active" data-image="{{ asset('uploads/products/pos.webp') }}">
            <div class="feature-icon">
                <!-- CRM Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M5.5 21a6.5 6.5 0 0 1 13 0"/>
                </svg>
            </div>
            <div>
                <h4>All-in-One CRM + POS</h4>
                <p>Centralize customers, sales, and operations.</p>
            </div>
        </div>

        <div class="feature-item" data-image="{{ asset('uploads/products/school.webp') }}">
            <div class="feature-icon">
                <!-- Chart Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 3v18h18"/>
                    <path d="M18 17l-5-5-4 4-3-3"/>
                </svg>
            </div>
            <div>
                <h4>Smart Reporting</h4>
                <p>Real-time analytics and insights.</p>
            </div>
        </div>

        <div class="feature-item" data-image="{{ asset('uploads/products/hms.webp') }}">
            <div class="feature-icon">
                <!-- Settings Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19 12a7 7 0 1 0-14 0 7 7 0 0 0 14 0z"/>
                </svg>
            </div>
            <div>
                <h4>Automation Tools</h4>
                <p>Automate workflows and save time.</p>
            </div>
        </div>

    </div>

    {{-- RIGHT IMAGE --}}
    <div class="stripe-feature-preview">
        <img id="featurePreviewImage" src="{{ asset('uploads/products/pos.webp') }}" alt="Preview">
    </div>

</div>
    </div>
</section>

     

<!-- <section class="section">
        <div class="container bring-to-front">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 col-lg-5 me-lg-auto position-relative">
                    <div class="position-absolute top-50 start-50 translate-middle opacity-25">
                        <div class="shape shape-background rounded-circle shadow-lg bg-info aos-init aos-animate" style="width:600px;height:600px" data-aos="zoom-in"></div>
                    </div>
                    <div class="device-twin mx-auto align-items-center">
                        <div class="mockup absolute aos-init aos-animate" data-aos="fade-left">
                            <div class="screen">
                                <img src="{{ asset('assets/front/img/update 2.png') }}" class="img-responsive" alt="...">
                            </div>
                            <span class="button"></span>
                        </div>
                        <div class="iphone-x front me-0">
                            <div class="screen shadow-box">
                                <img src="{{ asset('assets/front/img/updated 1.png') }}" alt="...">
                            </div>
                            <div class="notch"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <div class="section-heading">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <h3 class="section-title fw-bold">Why Choose Obejor Dev?</h3>
                        <p class="lead">Empowering your business with intelligent tools to save time, grow faster, and stay ahead.</p>
                    </div>
                     <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex flex-column flex-lg-row align-items-center align-items-md-start">
                                <div class="bg-warning-subtle text-warning p-3 rounded-2 me-lg-3 me-md-auto mx-auto ms-md-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-code">
                                        <polyline points="16 18 22 12 16 6"></polyline>
                                        <polyline points="8 6 2 12 8 18"></polyline>
                                    </svg>
                                </div>
                                <div class="mt-3 mt-lg-0">
                                    <h5 class="fw-bold mt-0 mb-1">All-in-One CRM + POS</h5>
                                    <p class="text-secondary m-0 d-md-none d-lg-block">Centralize customer data, transactions, sales tracking, and team activity in one cloud-based system.</p>
                                </div>
                            </div>
                        </div> 

                        <div class="col-md-6">
                            <div class="d-flex flex-column flex-lg-row align-items-center align-items-md-start">
                                <div class="bg-success-subtle text-success p-3 rounded-2 me-lg-3 me-md-auto mx-auto ms-md-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-star">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                </div>
                                <div class="mt-3 mt-lg-0">
                                    <h5 class="fw-bold mt-0 mb-1">Intuitive Interface</h5>
                                    <p class="text-secondary m-0 d-md-none d-lg-block">Designed for speed and ease — enjoy modern dashboards, clean workflows, and a mobile-first experience.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex flex-column flex-lg-row align-items-center align-items-md-start">
                                <div class="bg-info-subtle text-info p-3 rounded-2 me-lg-3 me-md-auto mx-auto ms-md-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-wind">
                                        <path d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"></path>
                                    </svg>
                                </div>
                                <div class="mt-3 mt-lg-0">
                                    <h5 class="fw-bold mt-0 mb-1">Workflow Automation</h5>
                                    <p class="text-secondary m-0 d-md-none d-lg-block">Automatically handle tasks like invoicing, follow-ups, ticketing, and reporting without manual effort.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex flex-column flex-lg-row align-items-center align-items-md-start">
                                <div class="bg-primary-subtle text-primary p-3 rounded-2 me-lg-3 me-md-auto mx-auto ms-md-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-clock">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                </div>
                                <div class="mt-3 mt-lg-0">
                                    <h5 class="fw-bold mt-0 mb-1">Real-Time Efficiency</h5>
                                    <p class="text-secondary m-0 d-md-none d-lg-block">Track inventory, customer activity, and sales in real time to make faster, smarter decisions.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>  -->
    {{-- SECTION: Progress Metrics --}}
        <section class="metrics-section">
    <div class="container">

        {{-- HEADER --}}
        <div class="metrics-header text-center">
            <h2>Trusted by growing businesses worldwide</h2>
            <p>
                At Obejor Dev, we craft intelligent SaaS solutions — from CRM to POS and everything in between — to help you streamline your operations, connect with customers, and accelerate growth.
            </p>
        </div>

        {{-- METRICS --}}
        <div class="metrics-grid">

            <!-- CARD 1 -->
            <div class="metric-card">
                <div class="metric-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M5.5 21a6.5 6.5 0 0 1 13 0"/>
                    </svg>
                </div>
                <h3 class="counter" data-target="954">0</h3>
                <p>Active Users</p>
            </div>

            <!-- CARD 2 -->
            <div class="metric-card">
                <div class="metric-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12"/>
                        <path d="M7 10l5 5 5-5"/>
                        <path d="M5 21h14"/>
                    </svg>
                </div>
                <h3 class="counter" data-target="37">0</h3>
                <p>Software Downloads</p>
            </div>

            <!-- CARD 3 -->
            <div class="metric-card">
                <div class="metric-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    </svg>
                </div>
                <h3 class="counter" data-target="19">0</h3>
                <p>Custom Plugins</p>
            </div>

            <!-- CARD 4 -->
            <div class="metric-card">
                <div class="metric-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
                        <polygon points="12 2 15 9 22 9 17 14 19 22 12 18 5 22 7 14 2 9 9 9"/>
                    </svg>
                </div>
                <h3 class="counter" data-target="31">0</h3>
                <p>Completed Projects</p>
            </div>

        </div>

    </div>
</section>

    <!-- <section class="section progress-metrics-section relative overflow-hidden bg-[#0A0C10] py-20 lg:py-28">
        <div class="nt-relative nt-z-10 nt-container">
            <div class="nt-text-center animate-new-fade-in-up" style="max-width: 800px; margin: 0 auto;">
                <div class="nt-mb-8 nt-relative nt-inline-flex nt-items-center nt-justify-center animate-new-float">
                    {{-- Outer Glow Ring --}}
                    <div class="nt-absolute nt-inset-0 nt-rounded-full nt-bg-orange-500/20 nt-blur-xl animate-new-orange-glow"></div>

                    {{-- Main Container --}}
                    <div class="nt-relative nt-flex nt-h-28 nt-w-28 nt-items-center nt-justify-center nt-rounded-full nt-border nt-border-white/10 nt-bg-white/5 nt-shadow-2xl nt-backdrop-blur-2xl">
                        {{-- Inner Glass Ring --}}
                        <div class="nt-absolute nt-inset-2 nt-rounded-full nt-border nt-border-white/5 nt-bg-white/5"></div>
                    </div>
                </div>

                <h3 class="pt-5 nt-text-3xl nt-font-semibold nt-tracking-tight nt-text-white">
                    Powering Progress Through Smart Software
                </h3>

                <p class="nt-mt-5 nt-text-slate-300" style="max-width: 650px; margin-left: auto; margin-right: auto; font-size: 1.125rem; line-height: 1.75rem;">
                    At Obejor Dev, we craft intelligent SaaS solutions — from CRM to POS and everything in between — to help you streamline your operations, connect with customers, and accelerate growth. We do the heavy lifting so you can focus on scaling your business.
                </p>
            </div>

            <div class="nt-mt-14">
                {{-- Metrics Section --}}
                <div class="nt-relative nt-z-10">
                    <div class="nt-grid nt-grid-cols-1 nt-grid-cols-2 nt-grid-cols-4 nt-gap-8">
                        <article class="metric-item animate-new-fade-in-up">
                            <div class="metric-ring-wrap">
                                <svg class="metric-ring" viewBox="0 0 120 120" aria-hidden="true">
                                    <circle class="metric-ring__track" cx="60" cy="60" r="46"></circle>
                                    <circle class="metric-ring__progress" cx="60" cy="60" r="46"></circle>
                                </svg>
                                <div class="metric-ring__content">
                                    <div class="metric-ring__icon">
                                        <i data-feather="user" style="width: 20px; height: 20px;"></i>
                                    </div>
                                    <div class="metric-ring__value">
                                        <span class="metric-counter" data-target="954" data-duration="1800">0</span>
                                    </div>
                                    <div class="metric-ring__percent">95%</div>
                                </div>
                            </div>
                            <div class="nt-mt-5 nt-text-center">
                                <p class="nt-text-white nt-font-semibold" style="font-size: 1.125rem;">Active Users</p>
                            </div>
                        </article>

                        <article class="metric-item animate-new-fade-in-up" style="animation-delay:120ms">
                            <div class="metric-ring-wrap">
                                <svg class="metric-ring" viewBox="0 0 120 120" aria-hidden="true">
                                    <circle class="metric-ring__track" cx="60" cy="60" r="46"></circle>
                                    <circle class="metric-ring__progress" cx="60" cy="60" r="46"></circle>
                                </svg>
                                <div class="metric-ring__content">
                                    <div class="metric-ring__icon">
                                        <i data-feather="download-cloud" style="width: 20px; height: 20px;"></i>
                                    </div>
                                    <div class="metric-ring__value">
                                        <span class="metric-counter" data-target="37" data-duration="1600">0</span>
                                    </div>
                                    <div class="metric-ring__percent">37%</div>
                                </div>
                            </div>
                            <div class="nt-mt-5 nt-text-center">
                                <p class="nt-text-white nt-font-semibold" style="font-size: 1.125rem;">Software Downloads</p>
                            </div>
                        </article>

                        <article class="metric-item animate-new-fade-in-up" style="animation-delay:220ms">
                            <div class="metric-ring-wrap">
                                <svg class="metric-ring" viewBox="0 0 120 120" aria-hidden="true">
                                    <circle class="metric-ring__track" cx="60" cy="60" r="46"></circle>
                                    <circle class="metric-ring__progress" cx="60" cy="60" r="46"></circle>
                                </svg>
                                <div class="metric-ring__content">
                                    <div class="metric-ring__icon">
                                        <i data-feather="box" style="width: 20px; height: 20px;"></i>
                                    </div>
                                    <div class="metric-ring__value">
                                        <span class="metric-counter" data-target="19" data-duration="1500">0</span>
                                    </div>
                                    <div class="metric-ring__percent">19%</div>
                                </div>
                            </div>
                            <div class="nt-mt-5 nt-text-center">
                                <p class="nt-text-white nt-font-semibold" style="font-size: 1.125rem;">Custom Plugins</p>
                            </div>
                        </article>

                        <article class="metric-item animate-new-fade-in-up" style="animation-delay:320ms">
                            <div class="metric-ring-wrap">
                                <svg class="metric-ring" viewBox="0 0 120 120" aria-hidden="true">
                                    <circle class="metric-ring__track" cx="60" cy="60" r="46"></circle>
                                    <circle class="metric-ring__progress" cx="60" cy="60" r="46"></circle>
                                </svg>
                                <div class="metric-ring__content">
                                    <div class="metric-ring__icon">
                                        <i data-feather="star" style="width: 20px; height: 20px;"></i>
                                    </div>
                                    <div class="metric-ring__value">
                                        <span class="metric-counter" data-target="31" data-duration="1700">0</span>
                                    </div>
                                    <div class="metric-ring__percent">31%</div>
                                </div>
                            </div>
                            <div class="nt-mt-5 nt-text-center">
                                <p class="nt-text-white nt-font-semibold" style="font-size: 1.125rem;">Completed Projects</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    {{-- SECTION: Feature Highlights (POS / CRM) --}}
    <section class="pro-feature-section">
    <div class="pro-container">

        <div class="pro-layout">

            <!-- LEFT SIDE (IMAGE) -->
            <div class="pro-visual">
                <img src="{{ asset('assets/front/img/PosMockup1.webp') }}" alt="Product Preview">
            </div>

            <!-- RIGHT SIDE (CONTENT) -->
            <div class="pro-content">

                <span class="pro-badge">Smart Business Tools</span>

                <h2 class="pro-title">
                    Everything you need to manage your business efficiently
                </h2>

                <p class="pro-desc">
                    From sales tracking to customer management, our platform gives you full control with powerful automation and real-time insights.
                </p>

                <!-- FEATURE LIST -->
                <div class="pro-features">

                    <!-- ITEM -->
                    <div class="pro-item active">
                        <div class="pro-icon">
                            <i data-feather="shopping-cart"></i>
                        </div>
                        <div>
                            <h4>Advanced POS System</h4>
                            <p>Track orders, payments, and inventory instantly.</p>
                        </div>
                    </div>

                    <div class="pro-item">
                        <div class="pro-icon">
                            <i data-feather="users"></i>
                        </div>
                        <div>
                            <h4>Customer Relationship Management</h4>
                            <p>Manage leads, clients, and communication easily.</p>
                        </div>
                    </div>

                    <div class="pro-item">
                        <div class="pro-icon">
                            <i data-feather="settings"></i>
                        </div>
                        <div>
                            <h4>Workflow Automation</h4>
                            <p>Automate repetitive tasks and boost efficiency.</p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

    <!-- <section class="feature-section">
    <div class="container">

        <div class="feature-grid">

            
            <div class="feature-content">

                <span class="tag">Powerful Features</span>

                <h2>Run your business smarter</h2>

                <p class="feature-subtext">
                    Manage sales, customers, and operations from one powerful platform built for modern businesses.
                </p>

               
                <div class="feature-item active">
                    <div class="feature-icon">
                        <i data-feather="shopping-cart"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Point of Sale System</h4>
                        <p>Track sales, inventory, and payments in real time.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i data-feather="bar-chart"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Smart CRM Solutions</h4>
                        <p>Manage leads and automate follow-ups easily.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i data-feather="cpu"></i>
                    </div>
                    <div class="feature-text">
                        <h4>Business Automation</h4>
                        <p>Automate workflows and save valuable time.</p>
                    </div>
                </div>

            </div>

            
            <div class="feature-image">
                <img src="{{ asset('assets/front/img/PosMockup1.webp') }}" alt="product">
            </div>

        </div>

    </div>
</section> -->
    
    <!-- <section class="section bg-body-secondary">
        <div class="container bring-to-front">
            <div class="row g-4">
                <div class="col-md-12">
                    <div class="d-flex flex-column align-items-center">
                        <img src="{{ asset('assets/front/img/PosMockup1.webp') }}" class="img-responsive w-60" alt="" style="border-radius: 20px;">
                    </div>

                    <div class="card shadow-box mt-4">
                        <div class="card-body d-flex align-items-center">
                            <i data-feather="shopping-cart" width="36" height="36" class="stroke-primary me-3"></i>
                            <div class="flex-fill ps-3 b-l">
                                <p class="fw-bold text-primary my-0">Point of Sale System</p>
                                <p class="my-0 text-muted">Track sales, inventory, and payments in real time — from any device, anywhere.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-box mt-4">
                        <div class="card-body d-flex align-items-center">
                            <i data-feather="bar-chart" class="stroke-primary me-3" width="36" height="36"></i>
                            <div class="flex-fill ps-3 b-l">
                                <p class="fw-bold text-primary my-0">Smart CRM Solutions</p>
                                <p class="my-0 text-muted">Manage leads, automate follow-ups, and grow customer relationships with ease.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-box mt-4">
                        <div class="card-body d-flex align-items-center">
                            <i data-feather="cpu" width="36" height="36" class="stroke-primary me-3"></i>
                            <div class="flex-fill ps-3 b-l">
                                <p class="fw-bold text-primary my-0">Business Automation</p>
                                <p class="my-0 text-muted">Automate repetitive tasks, reduce errors, and free up time for what matters most.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    
    {{-- SECTION: Our Products (Showcase Tabbed Slider) --}}
    <section class="faq-section">
    <div class="container">

        <!-- 🔥 ONLY ONE MAIN HEADING -->
        <div class="faq-main-header text-center">
            <h2>Frequently Asked Questions</h2>
            <p>Everything you need to know about our platform and how it works.</p>
        </div>

        <div class="row align-items-center">

            <!-- LEFT SIDE: THEORY -->
            <div class="col-md-5">
                <div class="faq-theory">

                    <p class="faq-subtitle">Why this platform</p>

                    <h3>Smarter Support for Modern Businesses</h3>

                    <p>
                        Our platform simplifies complex business operations into a single system.
                        It helps you manage customers, sales, and performance with ease.
                    </p>

                    <ul>
                        <li>✔ Fast & optimized workflow</li>
                        <li>✔ Secure business data</li>
                        <li>✔ Scalable architecture</li>
                        <li>✔ Modern SaaS design</li>
                    </ul>

                </div>
            </div>

            <!-- RIGHT SIDE: FAQ -->
            <div class="col-md-7">

                <div class="accordion faq-accordion" id="faqAccordion">

                    <!-- ITEM 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#a1">
                                What is this platform used for?
                            </button>
                        </h2>
                        <div id="a1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                It is an all-in-one system to manage sales, customers, and business operations.
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#a2">
                                Is it secure for business data?
                            </button>
                        </h2>
                        <div id="a2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we use advanced encryption and security standards.
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#a3">
                                Can I scale my business with this?
                            </button>
                        </h2>
                        <div id="a3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely! It grows with your business needs.
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#a4">
                                Do I need technical skills?
                            </button>
                        </h2>
                        <div id="a4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No, it's designed for non-technical users as well.
                            </div>
                        </div>
                    </div>

                    <!-- ITEM 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#a5">
                                Can I integrate other tools?
                            </button>
                        </h2>
                        <div id="a5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we support multiple integrations and APIs.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


    <!-- <section class="section block card">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 me-md-auto">
                    <nav id="sw-nav-shadow" class="nav flex-md-column nav-pills nav-fill nav-pills-light">
                        @foreach(products() as $index => $product)
                            <a class="nav-item text-start nav-link py-3 my-2 {{ $loop->first ? 'active' : '' }}" href="javascript:" data-step="{{ $index }}">
                                <h6 class="fw-bold text-uppercase">{{ $product->name }}</h6>
                                <p class="my-0 d-none d-md-block">{{ Str::limit($product->description, 50) }}</p>
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="col-md-6">
                    <div class="swiper mt-4 mt-md-0" data-sw-navigation="#sw-nav-shadow">
                        <div class="swiper-wrapper">
                            @foreach(products() as $product)
                                <div class="swiper-slide">
                                    <img src="{{ app()->environment('production') ? asset($product->image, '/') : asset($product->image) }}" class="img-responsive" alt="{{ $product->name }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    {{-- SECTION: Core SaaS Modules Grid --}}
        <section class="saas-section">
    <div class="container">

        <div class="row align-items-center g-5">

            <!-- LEFT SIDE CONTENT -->
            <div class="col-md-5 text-center text-md-start">

                <p class="saas-label text-primary fw-semibold mb-2">
                    Core SaaS Modules
                </p>

                <h2 class="saas-title">
                    All-in-One Tools to Run and Grow Your Business
                </h2>

                <p class="saas-desc text-muted">
                    From sales and customer management to real-time reporting and automation,
                    everything is built to simplify your workflow.
                </p>

            </div>

            <!-- RIGHT SIDE GRID -->
            <div class="col-md-7">

                <div class="row g-4">

                    <!-- CARD 1 -->
                    <!-- <div class="col-6">
                        <div class="saas-card bg-primary">
                            <h5>CRM System</h5>
                            <p>Track leads and manage customers efficiently.</p>
                            <a href="#" class="saas-btn">Explore</a>
                        </div>
                    </div> -->
                    <div class="col-6" data-aos="fade-up">
    <div class="saas-card glass bg-primary glow-border">
        <i class="fa-solid fa-users saas-icon"></i>
        <h5>CRM System</h5>
        <p>Track leads and manage customers efficiently.</p>
        <a href="#" class="saas-btn">Explore</a>
    </div>
</div>

                    
                    <div class="col-6" data-aos="fade-up" data-aos-delay="100">
    <div class="saas-card glass bg-danger glow-border">
        <i class="fa-solid fa-cash-register saas-icon"></i>
        <h5>POS System</h5>
        <p>Manage sales, inventory, and payments in real-time.</p>
        <a href="#" class="saas-btn">Explore</a>
    </div>
</div>

                   
                    <div class="col-6" data-aos="fade-up" data-aos-delay="100">
    <div class="saas-card glass bg-danger glow-border">
        <i class="fa-solid fa-cash-register saas-icon"></i>
        <h5>POS System</h5>
        <p>Manage sales, inventory, and payments in real-time.</p>
        <a href="#" class="saas-btn">Explore</a>
    </div>
</div>

                    <!-- CARD 4 -->
                     <div class="col-6" data-aos="fade-up" data-aos-delay="300">
    <div class="saas-card glass bg-success glow-border">
        <i class="fa-solid fa-robot saas-icon"></i>
        <h5>Automation</h5>
        <p>Automate tasks and improve productivity.</p>
        <a href="#" class="saas-btn">Explore</a>
    </div>
</div>
                  

                </div>

            </div>

        </div>

    </div>
</section>

    <!-- <section class="section">
        <div class="container bring-to-front">
            <div class="row g-4 align-items-center">
                <div class="col-md-5 col-lg-5 me-md-auto text-center text-lg-start">
                    <div class="section-heading mb-0">
                        <div class="bg-primary-subtle text-primary p-3 rounded-2 d-inline-block">
                            <i data-feather="box" width="36" height="36" class="stroke-primary"></i>
                        </div>
                        <p class="text-primary fw-bold mb-2 small">Core SaaS Modules</p>
                        <h3 class="section-title fw-bold">All-in-One Tools to Run and Grow Your Business</h3>
                        <p class="lead text-muted">
                            From sales and customer management to real-time reporting and automation — Obejor Dev gives you everything you need in one powerful platform.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-md-7 col-lg-6">
                    <div class="row g-4">
                        <div class="col-6 col-sm-5 col-md-6 col-lg-5 mt-6 ms-lg-auto">
                            <div class="text-light bg-primary bg-gradient shadow-primary rounded p-2 p-sm-4 text-center" data-aos="fade-up">
                                <p class="fw-bold mt-4">CRM System</p>
                                <p class="small opacity-75">Track leads, manage customers, and automate your sales pipeline with ease.</p>
                                <a href="{{ route('frontend.products') }}" class="btn btn-light mt-4">
                                    <i class="d-inline-block d-sm-none fas fa-long-arrow-right"></i> <span class="d-none d-sm-inline-block">Explore</span>
                                </a>
                            </div>
                        </div>
                        <div class="col-6 col-sm-5 col-md-6 col-lg-5 me-lg-auto">
                            <div class="text-light bg-danger bg-gradient shadow-danger rounded p-2 p-sm-4 text-center" data-aos="fade-up">
                                <p class="fw-bold mt-4">POS System</p>
                                <p class="small opacity-75">Manage retail or restaurant operations — sales, inventory, and payments — in real-time.</p>
                                <a href="{{ route('frontend.products') }}" class="btn btn-light mt-4">
                                    <i class="d-inline-block d-sm-none fas fa-long-arrow-right"></i> <span class="d-none d-sm-inline-block">Explore</span>
                                </a>
                            </div>
                        </div>
                        <div class="col-6 col-sm-5 col-md-6 col-lg-5 ms-lg-auto">
                            <div class="text-light bg-warning bg-gradient shadow-warning rounded p-2 p-sm-4 text-center" data-aos="fade-up">
                                <p class="fw-bold mt-4">ERP Module</p>
                                <p class="small opacity-75">Control HR, accounting, and operations from a centralized system tailored to your business.</p>
                                <a href="{{ route('frontend.products') }}" class="btn btn-light mt-4">
                                    <i class="d-inline-block d-sm-none fas fa-long-arrow-right"></i> <span class="d-none d-sm-inline-block">Explore</span>
                                </a>
                            </div>
                        </div>
                        <div class="col-6 col-sm-5 col-md-6 col-lg-5 mt-n5 me-lg-auto">
                            <div class="text-light bg-success bg-gradient shadow-success rounded p-2 p-sm-4 text-center" data-aos="fade-up">
                                <p class="fw-bold mt-4">Workflow Automation</p>
                                <p class="small opacity-75">Set triggers, automate tasks, and improve team productivity with smart workflows.</p>
                                <a href="{{ route('frontend.products') }}" class="btn btn-light mt-4">
                                    <i class="d-inline-block d-sm-none fas fa-long-arrow-right"></i> <span class="d-none d-sm-inline-block">Explore</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    {{-- SECTION: Blogs --}}
   <section class="home-blogs-section">
    <div class="container">

        <!-- HEADER -->
                <div class="home-blogs-heading text-center blog-header-pro"
     data-aos="fade-up">

    <!-- ICON + TITLE -->
    <div class="header-top">
        <span class="header-icon">🚀</span>
        <h2>Real ways businesses increase revenue with ObejorDev tools</h2>
    </div>

    <!-- DESCRIPTION -->
    <p class="header-desc">
        Explore practical strategies and product insights from our latest blog posts.
    </p>

    <!-- THEORY / FEATURE CHIPS -->
    <div class="header-theory">

        <div class="theory-chip">
            <span>📊</span> Data Driven Growth
        </div>

        <div class="theory-chip">
            <span>⚡</span> Automation First Approach
        </div>

        <div class="theory-chip">
            <span>💡</span> Smart SaaS Strategies
        </div>

    </div>

</div>

         

        @if(isset($blogs) && $blogs->count() > 0)

        <div class="row g-4">

            @foreach($blogs as $blog)

            <div class="col-md-6 col-lg-4">

                <article class="home-blog-card tilt-card blog-premium"
         data-aos="fade-up"
         data-aos-delay="{{ $loop->index * 100 }}">

    <!-- TOP RIBBON (SPECIAL) -->
    @if($loop->first)
        <div class="blog-ribbon">🔥Top Story</div>
    @endif

    <!-- BADGE -->
    <div class="home-blog-badge">
        <span>#{{ $loop->iteration }}</span>
        <span>{{ $blog->created_at?->format('M d, Y') }}</span>
    </div>

    <!-- CATEGORY + READ TIME -->
    <div class="blog-meta-top">
        <span class="blog-category">Laravel</span>
        <span class="blog-readtime">3 min read</span>
    </div>

    <!-- IMAGE WRAP (NEW HOVER EFFECT) -->
    <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="home-blog-image image-hover">
        <img src="{{ $blog->featured_image ? asset($blog->featured_image) : 'https://picsum.photos/seed/' . $blog->id . '/640/360' }}"
             alt="{{ $blog->title }}">

        <div class="img-overlay"></div>
    </a>

    <!-- CONTENT -->
    <div class="home-blog-content">

        <h4 class="home-blog-title">
            <a href="{{ route('frontend.blog.show', $blog->slug) }}">
                {{ Str::limit($blog->title, 72) }}
            </a>
        </h4>

        <p class="home-blog-desc">
            {{ Str::limit(strip_tags($blog->content), 145) }}
        </p>

        <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="home-blog-cta">
            Read Article →
        </a>

    </div>

</article>

            </div>

            @endforeach

        </div>

        @endif

    </div>
</section>

    <!-- <section class="home-blogs-section">
        <div class="container">
            <div class="home-blogs-heading">
                <h3 class="fw-bold text-light">Real ways businesses increase revenue with ObejorDev tools</h3>
                <p>Explore practical strategies and product insights from our latest blog posts.</p>
            </div>
            @if(isset($blogs) && $blogs->count() > 0)
                <div class="row g-4">
                    @foreach($blogs as $blog)
                        <div class="col-md-6 col-lg-4">
                            <article class="home-blog-card">
                                <div class="home-blog-badge">
                                    <span class="home-blog-number">{{ $loop->iteration }}</span>
                                    <span>{{ $blog->created_at?->format('M d, Y') }}</span>
                                </div>
                                <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="home-blog-image">
                                    <img src="{{ $blog->featured_image ? asset($blog->featured_image) : 'https://picsum.photos/seed/' . $blog->id . '/640/360' }}" alt="{{ $blog->title }}">
                                </a>
                                <div>
                                    <h4 class="home-blog-title fw-bold">
                                        <a href="{{ route('frontend.blog.show', $blog->slug) }}">{{ Str::limit($blog->title, 72) }}</a>
                                    </h4>
                                    <p class="home-blog-desc">{{ Str::limit(strip_tags($blog->content), 145) }}</p>
                                </div>
                                <p class="home-blog-meta mb-0">
                                    {{ Str::limit($blog->meta_description ?: strip_tags($blog->content), 78) }}
                                </p>
                                <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="btn btn-outline-primary home-blog-cta">Read Blog</a>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section> -->
    
    
<!-- ================= TEAM SECTION ================= -->
                

<section class="team-why-section">

    <div class="container">

        <!-- HEADER -->
        <div class="section-header text-center">
            <span class="badge">Our Team & Strength</span>

            <h2>
                Meet Our <span>Expert Team</span>
            </h2>

            <p>
                We build scalable SaaS products with a passionate team and strong engineering mindset.
            </p>
        </div>

        <!-- MAIN GRID -->
        <div class="team-why-grid">

            <!-- LEFT SIDE: TEAM -->
            <div class="team-side">

                <h3 class="side-title">Meet Our Team</h3>

                <div class="team-grid">

                    @foreach(team() as $member)
                    <div class="team-card">

                        <div class="team-img"
                             style="background-image: url('{{ app()->environment('production') ? asset('public/' . ltrim($member->image, '/')) : asset($member->image) }}');">
                        </div>

                        <div class="team-info">
                            <h5>{{ $member->name }}</h5>
                            <p>{{ $member->designation }}</p>

                            <div class="social">
                                @if($member->fb_url)
                                    <a href="{{ $member->fb_url }}">FB</a>
                                @endif

                                @if($member->tw_url)
                                    <a href="{{ $member->tw_url }}">TW</a>
                                @endif

                                @if($member->li_url)
                                    <a href="{{ $member->li_url }}">IN</a>
                                @endif
                            </div>
                        </div>

                    </div>
                    @endforeach

                </div>

            </div>

            <!-- RIGHT SIDE: WHY -->
            <div class="why-side">

                <h3 class="side-title">Why Work With Us</h3>

                <div class="why-list">

                    <div class="why-item">
                        <div class="why-icon">🚀</div>
                        <div>
                            <h4>Fast Delivery</h4>
                            <p>Agile workflow ensures quick and efficient delivery.</p>
                        </div>
                    </div>

                    <div class="why-item">
                        <div class="why-icon">🔐</div>
                        <div>
                            <h4>Secure Systems</h4>
                            <p>Enterprise-level security built into every product.</p>
                        </div>
                    </div>

                    <div class="why-item">
                        <div class="why-icon">💡</div>
                        <div>
                            <h4>Smart Solutions</h4>
                            <p>We design custom solutions for every business need.</p>
                        </div>
                    </div>

                     <div class="why-item">
                        <div class="why-icon">⚙️</div>
                        <div>
                            <h4>Scalable Architecture</h4>
                            <p>Systems that grow with your business smoothly.</p>
                        </div>
                    </div> 

                </div>

            </div>

        </div>

    </div>

</section>


<!-- <section class="team-section">

    <div class="container">

        
        <div class="team-header ">
            <h2>Meet Our Team</h2>
            <p>The people behind building powerful SaaS solutions for your business.</p>
        </div>

        <div class="row g-4 text-center">

            @foreach(team() as $member)
            <div class="col-md-6 col-lg-3">

                <div class="team-card">

                    <div class="team-img"
                         style="background-image: url('{{ app()->environment('production') ? asset('public/' . ltrim($member->image, '/')) : asset($member->image) }}');">
                    </div>

                    <div class="team-content text-center">

                        <h5 class="team-name">{{ $member->name }}</h5>
                        <p class="team-role">{{ $member->designation }}</p>

                        <div class="team-social">

                            @if($member->fb_url)
                                <a href="{{ $member->fb_url }}"><i class="fab fa-facebook"></i></a>
                            @endif

                            @if($member->tw_url)
                                <a href="{{ $member->tw_url }}"><i class="fab fa-twitter"></i></a>
                            @endif

                            @if($member->li_url)
                                <a href="{{ $member->li_url }}"><i class="fab fa-linkedin"></i></a>
                            @endif

                        </div>

                    </div>

                </div>

            </div>
            @endforeach

        </div>

       

      
                <div class="why-team nt-py-20">

    <div class="nt-container text-center">

        <h3 class="why-team-title">Why Work With Our Team?</h3>
        <p class="why-team-subtitle">Our team delivers solutions that combine speed, security, and creativity.</p>

        <div class="row g-4 mt-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🚀</div>
                    <h5 class="feature-title">Fast Delivery</h5>
                    <p class="feature-desc">We deliver projects with speed and precision.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h5 class="feature-title">Secure Systems</h5>
                    <p class="feature-desc">Enterprise-level security in every solution.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">💡</div>
                    <h5 class="feature-title">Creative Solutions</h5>
                    <p class="feature-desc">We think beyond limits to solve problems.</p>
                </div>
            </div>

        </div>

    </div>

</div>

        

    </div>
</section> -->



 <section class="services-section">
    <div class="container">

       
    
        <div class="section-header text-center">
            <span class="badge">Our Services</span>
            <h2>Solutions Designed for Your Business Growth</h2>
            <p>
                We provide powerful digital systems that streamline operations, improve efficiency,
                and help your business scale faster.
            </p>
        </div>

        <div class="services-grid">

   
    <div class="service-card">
        <div class="service-icon">
            <i data-feather="layers"></i>
        </div>
        <div>
            <h4>Modular Business Systems</h4>
            <p>Flexible architecture that adapts to your workflows and scales with your operations.</p>
        </div>
    </div>

    
    <div class="service-card">
        <div class="service-icon">
            <i data-feather="cpu"></i>
        </div>
        <div>
            <h4>Automation Engine</h4>
            <p>Streamline repetitive processes with intelligent automation and task orchestration.</p>
        </div>
    </div>

    
    <div class="service-card">
        <div class="service-icon">
            <i data-feather="database"></i>
        </div>
        <div>
            <h4>Centralized Data Control</h4>
            <p>Manage and access your business data securely from a single unified platform.</p>
        </div>
    </div>

   
    <div class="service-card">
        <div class="service-icon">
            <i data-feather="bar-chart-2"></i>
        </div>
        <div>
            <h4>Advanced Analytics</h4>
            <p>Gain real-time insights with dashboards designed for smarter decision-making.</p>
        </div>
    </div>

   
    <div class="service-card">
        <div class="service-icon">
            <i data-feather="shield"></i>
        </div>
        <div>
            <h4>Secure Infrastructure</h4>
            <p>Enterprise-grade security protocols to protect your data and system integrity.</p>
        </div>
    </div>

   
    <div class="service-card">
        <div class="service-icon">
            <i data-feather="zap"></i>
        </div>
        <div>
            <h4>High Performance Core</h4>
            <p>Optimized systems delivering speed, reliability, and seamless user experience.</p>
        </div>
    </div>

</div>

        </div>

    </div>
</section> 
   
    {{-- SECTION: Testimonials --}}
   
<section class="testimonials-section nt-py-28">

    <div class="nt-container">

        <!-- HEADER -->
        <div class="text-center nt-mb-12">
            <span class="testimonials-badge">Client Stories</span>

            <h2 class="testimonials-title">
                Loved by Businesses Worldwide
            </h2>

            <p class="testimonials-subtitle">
                Real feedback from our clients using our SaaS solutions
            </p>
        </div>

        <!-- 🔥 FEATURED TESTIMONIAL (BIG ONE) -->
        <div class="testimonial-featured">

            <p class="featured-quote">
                “ObejorDev completely transformed our business operations.
                The performance, UI, and automation tools exceeded our expectations.”
            </p>

            <div class="featured-user">
                <img src="https://i.pravatar.cc/150?img=5" alt="">
                <div>
                    <h4>Michael Johnson</h4>
                    <span>CEO, GrowthTech</span>
                </div>
            </div>

        </div>

        <!-- GRID -->
        <div class="testimonials-grid">

            @php
                $testimonials = [
                    [
                        'name' => 'Arianna Rivera',
                        'company' => 'SaaS Made Simple',
                        'message' => 'ObejorDev transformed our outdated platform into a sleek SaaS product.',
                        'image' => 'https://i.pravatar.cc/150?img=1'
                    ],
                    [
                        'name' => 'Daniel Kim',
                        'company' => 'TechFlow Inc.',
                        'message' => 'The dashboard and automation tools saved us hours every day.',
                        'image' => 'https://i.pravatar.cc/150?img=2'
                    ],
                    [
                        'name' => 'Sara Ahmed',
                        'company' => 'Smart Solutions',
                        'message' => 'Clean UI, fast performance and excellent support team.',
                        'image' => 'https://i.pravatar.cc/150?img=3'
                    ],
                ];
            @endphp

            @foreach($testimonials as $item)
                <div class="testimonial-item">

                    <!-- TAG -->
                    <span class="testimonial-tag">SaaS Client</span>

                    <!-- QUOTE -->
                    <p class="testimonial-quote">
                        “{{ $item['message'] }}”
                    </p>

                    <!-- RATING -->
                    <div class="testimonial-rating">
                        ⭐⭐⭐⭐⭐
                    </div>

                    <!-- USER -->
                    <div class="testimonial-user">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">

                        <div>
                            <h4>{{ $item['name'] }}</h4>
                            <span>{{ $item['company'] }}</span>
                        </div>
                    </div>

                </div>
            @endforeach

        </div>

        <!-- 🔥 TRUST STATS -->
        <div class="testimonial-stats">

            <div>
                <h3>98%</h3>
                <p>Client Satisfaction</p>
            </div>

            <div>
                <h3>120+</h3>
                <p>Projects Delivered</p>
            </div>

            <div>
                <h3>50+</h3>
                <p>Happy Clients</p>
            </div>

        </div>

    </div>

</section>



 <!-- <section class="testimonials-section nt-py-28">

    <div class="nt-container">

        
        <div class="text-center nt-mb-12">
            <h2 class="testimonials-title">
                Loved by Businesses Worldwide
            </h2>
            <p class="testimonials-subtitle">
                Real feedback from our clients
            </p>
        </div>

        
        <div class="testimonials-grid">

            @php
                $testimonials = [
                    [
                        'name' => 'Arianna Rivera',
                        'company' => 'SaaS Made Simple',
                        'message' => 'ObejorDev transformed our outdated platform into a sleek SaaS product.',
                        'image' => 'https://i.pravatar.cc/150?img=1'
                    ],
                    [
                        'name' => 'Daniel Kim',
                        'company' => 'TechFlow Inc.',
                        'message' => 'The dashboard and automation tools saved us hours every day.',
                        'image' => 'https://i.pravatar.cc/150?img=2'
                    ],
                    [
                        'name' => 'Sara Ahmed',
                        'company' => 'Smart Solutions',
                        'message' => 'Clean UI, fast performance and excellent support team.',
                        'image' => 'https://i.pravatar.cc/150?img=3'
                    ],
                ];
            @endphp

            @foreach($testimonials as $item)
                <div class="testimonial-item">

                    <p class="testimonial-quote">
                        “{{ $item['message'] }}”
                    </p>

                    <div class="testimonial-user">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">

                        <div>
                            <h4>{{ $item['name'] }}</h4>
                            <span>{{ $item['company'] }}</span>
                        </div>
                    </div>

                </div>
            @endforeach

        </div>

    </div>

</section>  -->
                

        <!-- <section class="testimonial-section"> -->

    <!-- <div class="container">

        
        <div class="section-header text-center">
            <h2>What Our Clients Say</h2>
            <p>Real feedback from businesses we’ve transformed</p>
        </div>

        <div class="testimonials-slider">
            <div class="swiper">

                <div class="swiper-wrapper">

                    
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="avatar">
                                <img src="../img/authors/avatar/1.jpg" alt="">
                            </div>

                            <p class="message">
                                ObejorDev transformed our outdated platform into a sleek SaaS product.
                            </p>

                            <div class="user">
                                <h4>Arianna Rivera</h4>
                                <span>SaaS Made Simple</span>
                            </div>
                        </div>
                    </div>

                    

                </div>

               
                <div class="swiper-button-prev custom-nav"></div>
                <div class="swiper-button-next custom-nav"></div>

            </div>
        </div>

    </div>

</section> -->




 <section class="work-gallery-section">

    <div class="container">

        
        <div class="work-header text-center">
             <span class="work-badge">Our Workspace</span>
           <h2>Where Great Products Come to Life</h2>

                 <p>
                A focused environment where designers, developers, and thinkers collaborate
                to build scalable SaaS solutions.
            </p>
        </div>

       
        <div class="work-gallery">

            <div class="work-item">
                <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d" alt="">
                <div class="work-caption">Team Collaboration</div>
            </div>

            <div class="work-item">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978" alt="">
                <div class="work-caption">Brainstorming Ideas</div>
            </div>

            <div class="work-item">
                <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72" alt="">
                <div class="work-caption">Developer Workspace</div>
            </div>

            <div class="work-item">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="">
                <div class="work-caption">Team Meetings</div>
            </div>

        </div>

        
        <div class="work-btn-wrap text-center">
            <a href="#" class="work-btn">Explore More</a>
        </div>

    </div>

</section> 



 <!-- <section class="business-hero">

   
    <div class="business-hero__overlay"></div>

    
    <div class="container">

        <div class="business-hero__inner">

            
            <div class="business-hero__content">
                <h1 class="business-hero__title">
                    Powering Businesses of All Sizes
                </h1>

                <p class="business-hero__subtitle">
                    Run your business on a modern, secure and scalable platform.
                </p>

                <div class="business-hero__actions">
                    <a href="#" class="btn btn-primary">Get Started</a>
                    <a href="#" class="btn btn-outline">Learn More</a>
                </div>
            </div>

            
            <div class="business-hero__media">
                <img 
    src="https://images.unsplash.com/photo-1581905764498-1b8f6b8b0c2a?w=1000" 
    alt="Business Illustration"
    style="max-width:100%; height:auto;">
            </div>

        </div>

    </div>

</section>  -->


<section class="process-flow">

    <div class="container">

        <!-- Heading -->
        <div class="process-flow__header">
            <h2>How It Works</h2>
            <p>Simple steps to get your business running smoothly.</p>
        </div>

        <!-- Timeline -->
        <div class="process-flow__timeline">

            <div class="process-flow__step">
                <div class="process-flow__number">01</div>
                <div class="process-flow__content">
                    <h3>Create Account</h3>
                    <p>Sign up and set up your business profile in minutes.</p>
                </div>
            </div>

            <div class="process-flow__step">
                <div class="process-flow__number">02</div>
                <div class="process-flow__content">
                    <h3>Customize Platform</h3>
                    <p>Adjust settings and tools according to your needs.</p>
                </div>
            </div>

            <div class="process-flow__step">
                <div class="process-flow__number">03</div>
                <div class="process-flow__content">
                    <h3>Launch & Grow</h3>
                    <p>Start managing and scaling your business effortlessly.</p>
                </div>
            </div>

        </div>

    </div>

</section>


     {{-- SECTION: Frequently Asked Questions --}}
    <!-- <section class="faq-section">
    <div class="container pb-10">
        <div class="row g-4">
            
            
            <div class="col-md-4">
                <h2>Have <span class="fw-bold">questions?</span></h2>
                <p class="lead">Still wondering how ObejorDev can support your business?</p>
                <p class="text-muted">Here are answers to some of the most common questions from our users to help you get started with clarity and confidence.</p>
            </div>

            
            <div class="col-md-8">
                <div class="accordion" id="accordion-faqs">
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fq1" aria-expanded="false">
                                What’s included in the Obejor Dev package?
                            </button>
                        </h2>
                        <div id="fq1" class="accordion-collapse collapse" data-bs-parent="#accordion-faqs">
                            <div class="accordion-body">
                                Your purchase includes all HTML, CSS, JS files, reusable components, and detailed documentation. While demo images are excluded, you’ll have access to all layouts and source files to customize everything with ease.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fq2" aria-expanded="false">
                                How fast is your support response time?
                            </button>
                        </h2>
                        <div id="fq2" class="accordion-collapse collapse" data-bs-parent="#accordion-faqs">
                            <div class="accordion-body">
                                We typically respond within a few hours during business days. For urgent issues, we aim to assist you as quickly as possible to minimize downtime.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fq3" aria-expanded="false">
                                Do I need coding experience to customize it?
                            </button>
                        </h2>
                        <div id="fq3" class="accordion-collapse collapse" data-bs-parent="#accordion-faqs">
                            <div class="accordion-body">
                                Basic knowledge of HTML, CSS, and JavaScript will help you get the most out of your experience. We also provide clear documentation to guide you through customizations.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fq4" aria-expanded="false">
                                Can I request a new feature?
                            </button>
                        </h2>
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
</section> -->

    
    {{-- SECTION: Our Clients --}}
    <section class="section">
        <div class="container">
            <div class="swiper" data-sw-show-items="5" data-sw-space-between="30" data-sw-autoplay="2500" data-sw-loop="true">
                <div class="swiper-wrapper align-items-center">
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/1.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/2.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/3.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/4.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/5.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/1.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/2.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/3.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/4.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                    <div class="swiper-slide"> 
                        <img src="{{ asset('assets/front/img/logos/5.svg') }}" class="img-responsive" alt="" style="max-height:48px">
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- SECTION: Call to Action --}}
    <!-- <section class="section bg-body-secondary">
        <div class="shapes-container">
            <div class="static-shape shape-main start-0"></div>
        </div>
        <div class="container text-center text-md-start">
            <div class="row">
                <div class="col-md-8 section-heading">
                    <p class="fw-bold mb-0 text-gradient text-gradient-primary">
                        Ready to transform your workflow?
                    </p>
                    <h3 class="mt-0">
                        Start your free account today!
                    </h3>
                    <p class="text-muted">
                        Join thousands of users who’ve streamlined their projects, improved collaboration,
                        and boosted productivity. No credit card required—get full access now and see why
                        our platform is trusted by teams worldwide.
                    </p>
                </div>
            </div>
            <a href="{{ route('customer.sign-up') }}" class="btn btn-primary btn-lg mt-2 mt-md-0 mx-auto">
                Get Started for Free
            </a>
        </div>
    </section> -->

    @include('frontend.components.modal')
</main>
@endsection
