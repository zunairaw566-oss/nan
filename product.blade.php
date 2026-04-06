@extends('frontend.layouts.app')

@section('title', 'Our Products')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/front/css/custom/products.css') }}">
<main class="position-relative overflow-hidden">
    <header class="header section products-hero">
        <div class="container text-center">
            <p class="products-kicker mb-3">SaaS Product Suite</p>
            <h2 class="fw-bold display-md-4 text-light">Our Products</h2>
            <p class="h5 text-light">Finally, the simple solutions that actually work for your business.</p>
        </div>
    </header>

    <section class="section">
        <div class="container ">
            <div class="section-heading text-center products-section-title">
                <h2 class="fw-bold">All our products include</h2>
                <p class="lead text-muted">Powerful tools to manage CRM, POS, and Hospital systems with ease</p>
            </div>
        </div>
    </section>

    <section class="section products-list-section">
        <div class="container pt-4">
            <div class="products-alt-list">
                @php
                    $staticProductContent = [
                        'pos' => [
                            'description' => 'Our POS suite is built to keep your counters fast and your operations organized. It combines billing, stock, and sales oversight in one streamlined workflow so your team can process orders quickly, avoid inventory mistakes, and stay in control during peak business hours.',
                            'features' => [
                                'Fast billing with receipts and invoice support',
                                'Live stock sync on every sale and return',
                                'Daily sales summaries and cashier tracking',
                                'Multi-user access with clear role permissions',
                                'Product, discount, and tax handling in one flow',
                            ],
                        ],
                        'school' => [
                            'description' => 'The School Management System brings academics and administration into one connected platform. From admissions to attendance and fee tracking, it helps school teams reduce manual work, improve communication, and maintain accurate records across daily operations.',
                            'features' => [
                                'Student records, classes, and attendance in one place',
                                'Fee management with payment visibility',
                                'Teacher and parent communication workflows',
                                'Exam, result, and timetable management modules',
                                'Administrative reporting for data-driven decisions',
                            ],
                        ],
                        'hospital' => [
                            'description' => 'The Hospital Management System is designed to simplify both front-desk and clinical workflows. It helps healthcare teams manage appointments, patient records, billing, and service coordination with better accuracy, reduced paperwork, and faster response times for patients.',
                            'features' => [
                                'Patient profiles with visit and treatment history',
                                'Appointment scheduling and queue visibility',
                                'Billing and service tracking with audit-ready logs',
                                'Doctor, department, and ward coordination support',
                                'Centralized records for safer and faster care delivery',
                            ],
                        ],
                        'default' => [
                            'description' => null,
                            'features' => [
                                'Role-based access for secure operations',
                                'Actionable reports for better decisions',
                                'Scalable setup for growing teams',
                            ],
                        ],
                    ];
                @endphp
                @foreach($products as $product)
                @php
                    $slug = strtolower((string) $product->slug);
                    $contentKey = 'default';

                    if (str_contains($slug, 'school')) {
                        $contentKey = 'school';
                    } elseif (str_contains($slug, 'hospital') || str_contains($slug, 'hms')) {
                        $contentKey = 'hospital';
                    } elseif (str_contains($slug, 'pos')) {
                        $contentKey = 'pos';
                    }

                    $content = $staticProductContent[$contentKey];
                    $staticDescription = $content['description'] ?? null;
                    $descriptionText = $staticDescription ?: Str::limit(strip_tags($product->description), 180);
                @endphp
                <article class="product-alt-item {{ $loop->even ? 'is-reverse' : '' }}">
                    <div class="row g-4 align-items-center product-alt-row">
                        <div class="col-lg-6 product-alt-media-col">
                            <div class="product-alt-media">
                                <a href="{{ route('pricing-plans', $product->slug) }}">
                                    <img src="{{ app()->environment('production') ? asset($product->image, '/') : asset($product->image) }}" class="img-responsive" alt="{{ $product->name }}">
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 product-alt-content-col">
                            <div class="product-alt-content">
                                <h3 class="fw-bold mb-3">
                                    <a href="{{ route('frontend.products.show', $product->slug) }}" class="product-title-link">{{ $product->name }}</a>
                                </h3>
                                <p class="product-desc mb-3">{{ $descriptionText }}</p>
                                <ul class="product-features mb-4">
                                    @foreach($content['features'] as $feature)
                                        <li>{{ $feature }}</li>
                                    @endforeach
                                </ul>
                                <div class="product-actions fw-bold small">
                                    <a href="{{ route('pricing-plans', $product->slug) }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 mb-0">
                                        Get started
                                    </a>
                                    <a href="{{ route('frontend.products.show', $product->slug) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 mb-0">
                                        Documentation
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
