{{-- resources/views/frontend/thankyou.blade.php --}}
@extends('frontend.layouts.app')
@section('title', 'Thank You')

@section('content')
    <main class="position-relative overflow-hidden">
        {{-- Hero Header --}}
        <header class="header section bg-primary gradient-primary">
            <div class="container text-center">
                <h2 class="fw-bold display-md-4 text-light">Thank You!</h2>
                <p class="h5 text-light">Your subscription is now active. Use the details below to access your dashboard.</p>
            </div>
        </header>

        {{-- Details Card --}}
        <section class="section">
            <div class="container pt-4">
                <div class="row justify-content-center py-5">
                    <div class="col-md-8">
                        <div class="card shadow rounded-4 p-4">
                            @php
                                $data = session('plan_data', []);
                                $loginUrl = $data['loginUrl'] ?? '/';
                                $dashboard = url('/customer/dashboard');
                            @endphp

                            <h5 class="text-center mb-4">Here Are Your Login Credentials</h5>
                            <hr>

                            <div class="mb-3">
                                <label class="form-label"><strong>Dashboard URL</strong></label>
                                <p>
                                    <a href="{{ $loginUrl }}" target="_blank" class="text-primary">
                                        {{ $loginUrl }}
                                    </a>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Admin Email</strong></label>
                                <p>{{ $data['email'] ?? '-' }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Admin Password</strong></label>
                                <p>{{ $data['password'] ?? '-' }}</p>
                            </div>

                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <a href="{{ $loginUrl }}" class="btn btn-primary btn-lg">
                                    Login to Dashboard
                                </a>
                                <a href="{{ $dashboard }}" class="btn btn-outline-secondary btn-lg">
                                    Go to My Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
