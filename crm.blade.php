@extends('frontend.layouts.app')
@section('title', 'Crm & Business Automation')
@section('content')
<main class="position-relative overflow-hidden">
    <header class="header section bg-primary gradient-primary">
        <div class="container">
            <h2 class="fw-bold display-md-4 text-light">Smarter CRM & Business Operations</h2>
            <p class="h5 text-light">Modern tools to automate your customer journeys and streamline operations — all in one place.</p>
        </div>
    </header>

    <section class="section extend-core border-top bg-body-secondary">
        <div class="shapes-container">
            <div class="shape shape-circle"><div></div></div>
        </div>
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6 text-center text-lg-start">
                    <div class="section-heading">
                        <p class="text-gradient fw-bold mb-2 small text-uppercase text-gradient-warning mb-3"> Seamless CRM Integration </p>
                        <h2 class="section-title fw-bold"> Connect & Automate with Obejor Dev </h2>
                        <p class="lead">
                            Obejor Dev provides real-time CRM tools and operational features to simplify lead tracking, client communication, team collaboration, and data-driven decision-making.
                            Easily integrate your favorite apps and automate entire business workflows.
                        </p>
                    </div>
                    <a href="{{ route('frontend.products') }}" class="btn btn-primary shadow-primary">Start Free Trial</a>
                </div>
                <div class="col-lg-6">
                    <div class="icons-wrapper position-relative">
                        @php
                            $integrations = ['blossom', 'dockbit', 'zapier', 'bitnami', 'slack', 'monero', 'dropbox'];
                            $positions = [
                                'left:100%;top:30%',
                                'left:60%;top:-10%',
                                'left:25%;top:0',
                                'left:0;top:50%',
                                'left:23%;top:70%',
                                'left:65%;top:44%',
                                'left:95%;top:83%'
                            ];
                        @endphp
                        @foreach($integrations as $index => $integration)
                            <div class="floating icon icon-xxl bg-body-tertiary rounded-circle p-3 shadow m-0 position-absolute d-flex justify-content-center align-items-center" style="{{ $positions[$index] }}" data-aos="fade-left">
                                <img src="{{ asset('assets/front/img/integration/' . $integration . '.svg') }}" class="img-responsive" alt="{{ $integration }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container pt-9">
            <h1>Empower Your Business with Smart CRM & Automation Tools</h1>
            <hr class="my-4">
            <p>Obejor Dev is built for businesses that demand agility, visibility, and automation. From contact management to pipeline tracking and performance analytics — our CRM solutions simplify it all.</p>

            <p class="text-uppercase mb-5">Connected. Customizable. Scalable.</p>

            <p>Use intelligent workflows to auto-assign leads, track communication history, manage tasks, and create customer journeys that convert. Our system is designed for both developers and non-technical teams alike.</p>

            <p>Integrate with tools like Slack, Zapier, and Dropbox to extend functionality, or use our REST API for custom business logic. You're in control — build automations that fit your exact process.</p>

            <p>Data protection is our top priority. All customer data remains yours — fully encrypted and never shared. We adhere to strict privacy standards and offer full access controls across user roles.</p>

            <p>Stay secure with multi-factor authentication, session tracking, and access logs. Whether you're managing a small team or scaling across departments, Obejor Dev grows with you.</p>
        </div>
    </section>
</main>
@endsection
