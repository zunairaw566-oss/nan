@extends('frontend.layouts.app')
@section('title', 'Blogs')

@section('content')
<main class="position-relative overflow-hidden">

    {{-- Header --}}
    <header class="header section bg-primary gradient-primary">
        <div class="container">
            <h1 class="fw-bold display-md-4 text-light">Our Blog</h1>
            <p class="h4 text-light">Insights, tips, and stories from the Obejor Dev team.</p>
        </div>
    </header>

    {{-- Shape Divider --}}
    <div class="position-relative">
        <div class="shape-divider shape-divider-bottom shape-divider-curve shape-divider-fluid-x text-body-emphasis">
            <svg viewBox="0 0 2880 48" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 48h2880V0h-720C1442.5 52 720 0 720 0H0v48z" />
            </svg>
        </div>
    </div>

    {{-- Dynamic Blog Cards --}}
    <section class="section blog-list">
        <div class="container">
            @if($blogs->count() > 0)
                <div class="row g-4">
                    @foreach($blogs as $blog)
                        <div class="col-md-6 col-lg-4">
                            <div class="card rounded-4 overflow-hidden shadow-sm">
                                <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="text-decoration-none">
                                    <div class="image-background cover"
                                         style="background-image: url('{{ $blog->featured_image ? asset($blog->featured_image) : 'https://picsum.photos/seed/' . $blog->id . '/350/200' }}'); height: 200px;">
                                    </div>
                                </a>
                                <div class="card-body">
                                    <h5 class="fw-bold">
                                        <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="text-decoration-none text-white">
                                            {{ $blog->title }}
                                        </a>
                                    </h5>
                                    <p class="small text-secondary mb-3">{{ Str::limit(strip_tags($blog->content), 120) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="btn btn-outline-light btn-sm">Read More</a>
                                        <small class="text-muted">{{ $blog->created_at->format('M d, Y') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
        {{ $blogs->links('pagination::bootstrap-5') }}

            @else
                <div class="text-center py-5">
                    <h3 class="text-muted">No blog posts found</h3>
                    <p class="text-secondary">Check back later for new content!</p>
                </div>
            @endif
        </div>
    </section>

</main>
@endsection
