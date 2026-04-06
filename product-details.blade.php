@extends('frontend.layouts.app')

@section('title', $product->name ?? 'Product detail')

@section('content')
<main class="position-relative overflow-hidden">
    <header class="section header bg-body-secondary">
        <div class="container text-center pb-5">
            <div class="row mb-5">
                <div class="col-md-10 mx-md-auto">
                    <h3 class="display-md-4 fw-bold">Product Details</h3>
                </div>
            </div>
        </div>
    </header>
    <section class="section ">
        <div class="container pt-5">
            <article class="pt-5" id="blog-post">
                <h1 class="fw-bold mb-lg-4 pt-3 pt-md-4 pt-xl-5">{{ $product->name }}:</h1>
                <p>{{ Str::limit($product->description, 300, '...') }}.</p>
                <div class="col-md-12 shadow rounded mb-5 alpha-4">
                    <img class="img-responsive rounded" src="{{ app()->environment('production') ? asset($product->image, '/') : asset($product->image) }}" alt="" />
                </div>
                <h1 class="fw-bold mb-lg-4 pt-3 pt-md-4 pt-xl-5">Features:</h1>
                <p>{!! $product->features !!}</p>
            </article>
        </div>
    </section>
        <!-- Product Training Video Section -->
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
                            Watch our comprehensive training video to learn how {{ $product->name }} can transform your business operations and boost your sales.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row align-items-center">
                <!-- Video Section -->
                <div class="col-lg-8 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="video-container position-relative">
                        <div class="video-wrapper rounded-4 overflow-hidden shadow-lg">
                            <iframe 
                                width="100%" 
                                height="450" 
                                src="{{ $product->embedded_video ?: 'https://www.youtube.com/embed/2KTk8WMRFpE?si=TBHFUxu782rwVJu8' }}"
                                title="Product Training Video" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen
                                class="training-video">
                            </iframe>
                        </div>
                        <div class="video-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="play-button-overlay bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; opacity: 0.9;">
                                <i data-feather="play" class="text-white" style="width: 32px; height: 32px; margin-left: 4px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Training Benefits -->
                <div class="col-lg-4" data-aos="fade-left">
                    <div class="training-benefits">
                        <h4 class="fw-bold mb-4">What You'll Learn</h4>
                        
                        <div class="benefit-item d-flex align-items-start mb-3">
                            <div class="benefit-icon bg-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; min-width: 40px;">
                                <i data-feather="shopping-cart" class="text-white" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Sales Management</h6>
                                <p class="text-muted small mb-0">Process transactions, manage inventory, and handle customer data efficiently.</p>
                            </div>
                        </div>

                        <div class="benefit-item d-flex align-items-start mb-3">
                            <div class="benefit-icon bg-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; min-width: 40px;">
                                <i data-feather="bar-chart-2" class="text-white" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Analytics & Reports</h6>
                                <p class="text-muted small mb-0">Generate detailed reports and gain insights into your business performance.</p>
                            </div>
                        </div>

                        <div class="benefit-item d-flex align-items-start mb-3">
                            <div class="benefit-icon bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; min-width: 40px;">
                                                            <i data-feather="settings" class="text-white" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">System Setup</h6>
                                <p class="text-muted small mb-0">Configure your POS system, add products, and customize settings for your business.</p>
                            </div>
                        </div>

                        <div class="benefit-item d-flex align-items-start mb-4">
                            <div class="benefit-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; min-width: 40px;">
                                <i data-feather="users" class="text-white" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Team Management</h6>
                                <p class="text-muted small mb-0">Add staff members, set permissions, and manage user roles effectively.</p>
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
                                <p class="text-muted mb-0">Access our complete training library, documentation, and get personalized support from our experts.</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="{{ route('frontend.products.show', $product->slug) }}" class="btn btn-outline-primary me-2">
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
