@extends('frontend.layouts.app')
@section('title', 'Inventory Management Services')
@section('content')
<main class="position-relative overflow-hidden">
    <header class="header section bg-primary gradient-primary">
        <div class="container">
            <h1 class="fw-bold display-md-4 text-light">Inventory Management Services</h1>
            <p class="h5 text-light">Run your business efficiently with real-time stock control, seamless sales tracking, and automated reports.</p>
        </div>
    </header>
    <div class="position-relative">
        <div class="shape-divider shape-divider-bottom shape-divider-curve shape-divider-fluid-x text-body-emphasis">
            <svg viewBox="0 0 2880 48" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 48h2880V0h-720C1442.5 52 720 0 720 0H0v48z" />
            </svg>
        </div>
    </div>

    <section class="section">
        <div class="container bring-to-front">
            <div class="section-heading">
                <p class="d-inline-block text-success-emphasis bg-success-subtle rounded-pill px-3 py-1 fw-bold mb-2">Inventory Solutions</p>
                <h2 class="section-title text-gradient text-gradient-warning fw-bold">Empower Your Operations with Smart Stock Control</h2>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="card h-100 shadow-box hover-shadow hover-lift">
                        <div class="card-body p-5">
                            <i class="fas fa-box-open mb-3 text-primary fs-1"></i>
                            <h5 class="fw-bold mb-3">Centralized Inventory</h5>
                            <p class="text-muted mb-4">Track and manage all your inventory in one place — stay updated across locations and devices.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-box hover-shadow hover-lift">
                        <div class="card-body p-5">
                            <i class="fas fa-chart-line mb-3 text-primary fs-1"></i>
                            <h5 class="fw-bold mb-3">Real-Time Analytics</h5>
                            <p class="text-muted mb-4">Monitor stock levels, identify trends, and make data-driven decisions with live reports.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-box hover-shadow hover-lift">
                        <div class="card-body p-5">
                            <i class="fas fa-cogs mb-3 text-primary fs-1"></i>
                            <h5 class="fw-bold mb-3">Automation & Alerts</h5>
                            <p class="text-muted mb-4">Set low stock alerts, automate purchase orders, and streamline reordering to avoid stockouts.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-box hover-shadow hover-lift">
                        <div class="card-body p-5">
                            <i class="fas fa-warehouse mb-3 text-primary fs-1"></i>
                            <h5 class="fw-bold mb-3">Warehouse Optimization</h5>
                            <p class="text-muted mb-4">Organize inventory locations, bin tracking, and improve warehouse pick-pack-ship efficiency.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-box hover-shadow hover-lift">
                        <div class="card-body p-5">
                            <i class="fas fa-sync-alt mb-3 text-primary fs-1"></i>
                            <h5 class="fw-bold mb-3">Multi-Channel Sync</h5>
                            <p class="text-muted mb-4">Automatically sync stock across your POS, website, Amazon, Etsy, and other sales platforms.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-box hover-shadow hover-lift">
                        <div class="card-body p-5">
                            <i class="fas fa-users-cog mb-3 text-primary fs-1"></i>
                            <h5 class="fw-bold mb-3">Role-Based Access</h5>
                            <p class="text-muted mb-4">Grant staff access based on roles — control what each user can view or modify.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container bring-to-front">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow p-4 hover-lift">
                        <div class="card-body">
                            <div class="bg-primary-subtle text-primary p-3 rounded-2 d-inline-block mb-4">
                                <i class="fas fa-plug fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-capitalize mb-3">Effortless Integrations</h5>
                            <p class="text-muted mb-0">
                                Connect your inventory system with payment gateways, CRMs, and e-commerce platforms in minutes.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow p-4 hover-lift">
                        <div class="card-body">
                            <div class="bg-success-subtle text-success p-3 rounded-2 d-inline-block mb-4">
                                <i class="fas fa-smile-beam fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-capitalize mb-3">User-Friendly Dashboard</h5>
                            <p class="text-muted mb-0">
                                A simple, intuitive interface for managing inventory, generating reports, and making updates — no training needed.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
