@extends('frontend.layouts.app')
@section('title', $blog->meta_title ?: $blog->title)
@section('meta_description', $blog->meta_description)
@section('meta_keywords', $blog->meta_keywords)

@section('content')
<main class="position-relative overflow-hidden">
    {{-- Header --}}
    <header class="header section bg-primary gradient-primary">
        <div class="container">
            <h1 class="fw-bold display-md-4 text-light">{{ $blog->title }}</h1>
            <p class="h4 text-light">{{ $blog->meta_description ?: Str::limit(strip_tags($blog->content), 160) }}</p>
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

    {{-- Blog Detail Content --}}
    <section class="section blog-detail">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    @if($blog->featured_image)
                        <div class="mb-4 text-center">
                            <img src="{{ asset( $blog->featured_image) }}"
                                 alt="{{ $blog->title }}"
                                 class="img-fluid rounded-4 shadow-sm">
                        </div>
                    @endif

                    <div class="text-muted small mb-3">
                        <span>By <strong>Admin</strong></span> |
                        <span>{{ $blog->created_at->format('F j, Y') }}</span>
                        @if($blog->updated_at != $blog->created_at)
                            <span>| Updated: {{ $blog->updated_at->format('F j, Y') }}</span>
                        @endif
                    </div>

                    <div class="content text-secondary">
                        {!! nl2br($blog->content) !!}
                    </div>

					                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="{{ route('frontend.blogs') }}" class="btn btn-outline-primary">&larr; Back to Blogs</a>

                            <div class="d-flex align-items-center gap-3 share-icons">
                                <span class="me-1">Share:</span>

						  <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
							 target="_blank" title="Facebook">
							<i class="fab fa-facebook-f"></i>
						  </a>

						  <a href="https://x.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($blog->title) }}"
							 target="_blank" title="X">
							<i class="fa-brands fa-twitter"></i>
						  </a>

						  <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}"
							 target="_blank" title="LinkedIn">
							<i class="fab fa-linkedin-in"></i>
						  </a>

						  <a href="https://www.instagram.com/?url={{ urlencode(request()->fullUrl()) }}"
							 target="_blank" title="Instagram">
							<i class="fab fa-instagram"></i>
						  </a>

						  <a href="https://wa.me/?text={{ urlencode($blog->title.' '.request()->fullUrl()) }}"
							 target="_blank" title="WhatsApp">
							<i class="fab fa-whatsapp"></i>
						  </a>
                            </div>
                        </div>

                    {{-- Comments List --}}
                    @if($comments->count())
                        <hr class="my-5">
                        <h5 class="mb-4">Comments ({{ $comments->count() }})</h5>
                        <div id="commentsWrap">
                            @foreach($comments as $c)
                                <div class="mb-4">
                                    <strong>{{ $c->name }}</strong>
                                    <small class="text-muted">— {{ $c->created_at->diffForHumans() }}</small>
                                    <p class="mb-0">{{ nl2br(e($c->body)) }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div id="commentsWrap"></div>
                    @endif
                        {{-- Flash placeholder (AJAX) --}}
                        <div id="commentAlert" class="alert d-none mt-4"></div>
                        {{-- Comment Form --}}
                        <hr class="my-5">
                        <h5 class="mb-3">Leave a Comment</h5>
                        <form id="commentForm" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Your name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="col-12">
                                <textarea name="body" rows="4" class="form-control" placeholder="Your comment..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary" id="commentBtn">Post Comment</button>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </section>
    <style>
        .share-icons a{color:#adb5bd;font-size:18px;line-height:1;transition:.2s}
        .share-icons a:hover{color:#0d6efd}
    </style>


    {{-- Related Blogs --}}
    @if($relatedBlogs->count() > 0)
        <section class="section bg-dark">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-4">
                        <h3 class="fw-bold">Related Articles</h3>
                        <p class="text-secondary">You might also be interested in these posts</p>
                    </div>
                </div>
                <div class="row g-4">
                    @foreach($relatedBlogs as $relatedBlog)
                        <div class="col-md-4">
                            <div class="card rounded-4 overflow-hidden shadow-sm h-100">
                                <div class="image-background cover"
                                     style="background-image: url('{{ $relatedBlog->featured_image ? asset($relatedBlog->featured_image) : 'https://picsum.photos/seed/' . $relatedBlog->id . '/350/200' }}'); height: 200px;">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="fw-bold">{{ $relatedBlog->title }}</h6>
                                    <p class="small text-secondary mb-3 flex-grow-1">{{ Str::limit(strip_tags($relatedBlog->content), 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('frontend.blog.show', $relatedBlog->slug) }}" class="btn btn-outline-primary btn-sm">Read More</a>
                                        <small class="text-muted">{{ $relatedBlog->created_at->format('M d') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

</main>
@endsection

@section('customJs')
<script>
document.getElementById('commentForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const btn   = document.getElementById('commentBtn');
    const alert = document.getElementById('commentAlert');
    const list  = document.getElementById('commentsWrap');
    const form  = e.target;

    btn.disabled = true;
    alert.className = 'alert d-none';

    try {
        const res = await fetch("{{ route('frontend.blog.comment', $blog->slug) }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: new FormData(form)
        });

        if (res.status === 422) {
            const data = await res.json();
            const firstError = Object.values(data.errors)[0][0];
            throw new Error(firstError);
        }

        const data = await res.json();
        if (!data.status) throw new Error(data.message || 'Something went wrong');

        // Success UI
        alert.textContent = data.message;
        alert.className = 'alert alert-success mt-4';

        // Append new comment
        // const html = `
        //     <div class="mb-4">
        //         <strong>${data.comment.name}</strong>
        //         <small class="text-muted">— ${data.comment.time}</small>
        //         <p class="mb-0">${data.comment.body}</p>
        //     </div>
        // `;
        // list.insertAdjacentHTML('afterbegin', html);

        form.reset();

    } catch (err) {
        alert.textContent = err.message;
        alert.className = 'alert alert-danger mt-4';
    } finally {
        btn.disabled = false;
    }
});
</script>
@endsection
