@extends('frontend.layouts.app')

@section('content')
    <main class="position-relative overflow-hidden">
        <header class="header section bg-primary gradient-primary">
            <div class="container">
                <h2 class="fw-bold display-md-4 text-light">Pricing</h2>
                <p class="h5 text-light">Display your solution prices when it comes to a non-free product.</p>
            </div>
        </header>

        <section class="section ">
            <div class="container pt-9">
                <h1>Sell smarter, not harder — online</h1>
                <p class="text-muted small fw-bold">Last updated on July 03rd, 2023</p>
                <hr class="my-4">
                <p class="fw-bold">Welcome to Dashcore</p>
                <p>These Dashcore Terms and Conditions, is a legal agreement between Dashcore, Inc. and the person (you) who
                    registered an Account using the Register Page available at our web site Lorem ipsum dolor sit amet,
                    consectetur adipisicing elit. Aliquam autem commodi eum inventore nihil omnis sunt ullam voluptates.
                    Consequuntur deleniti doloremque itaque mollitia officia optio, porro quaerat quasi quis tempora!</p>
                <p class="text-uppercase mb-5">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium,
                    aliquam
                    amet aspernatur at delectus dicta dignissimos esse excepturi facilis in ipsum laboriosam minima officiis
                    quae
                    quibusdam quos rem vero voluptatibus!</p>
            </div>
        </section>

        <section class="section block card">
            <div class="container">
                <div class="card shadow-lg">
                    <div class="card-body pricing-element">
                        <div class="section-heading text-center">
                            <div class="btn-group btn-group-toggle mt-5 mb-3 pricing-table-basis" data-toggle="buttons">
                                <input type="radio" class="btn-check" name="pricing-basis" id="pricing-table-value-monthly"
                                    value="monthly" checked=""> <label class="btn btn-outline-primary"
                                    for="pricing-table-value-monthly">Monthly</label> <input type="radio" class="btn-check"
                                    name="pricing-basis" id="pricing-table-value-yearly" value="yearly"> <label
                                    class="btn btn-outline-primary" for="pricing-table-value-yearly">Yearly</label> </div>
                            <p class="text-muted">Pay annually and get 2 months free</p>
                        </div>
                        <div class="pricing-table">
                            <div class="d-md-none">
                                <div class="btn-group btn-group-toggle pricing-table-tabs mb-3" data-toggle="buttons">
                                    <input type="radio" class="btn-check" name="pricing-plan" id="rg-1" value="1"> <label
                                        class="btn btn-primary" for="rg-1"> Free </label> <input type="radio"
                                        class="btn-check" name="pricing-plan" id="rg-2" value="2" checked=""> <label
                                        class="btn btn-primary" for="rg-2"> Starter </label> <input type="radio"
                                        class="btn-check" name="pricing-plan" id="rg-3" value="3"> <label
                                        class="btn btn-primary" for="rg-3"> Power </label> </div>
                            </div>
                            <div class="table-wrapper">
                                <table class="table yearly-display">
                                    <thead class="expand-mobile">
                                        <tr>
                                            <th class="title text-start"><span class="hidden fw-bold">Choose Your
                                                    Plan</span></th>
                                            <th id="ph-1">
                                                <p class="h3 pricing-title fw-bold my-0">Free</p>
                                                <p class="my-0">For individuals</p>
                                            </th>
                                            <th id="ph-2" class="visible-cell overflow-hidden position-relative">
                                                <p class="h3 pricing-title fw-bold my-0">Starter</p>
                                                <p class="my-0">For small business</p>
                                            </th>
                                            <th id="ph-3">
                                                <p class="h3 pricing-title fw-bold my-0">Power</p>
                                                <p class="my-0">For large companies</p>
                                            </th>
                                            <th id="ph-4">
                                                <p class="h3 pricing-title fw-bold my-0">Reseller</p>
                                                <p class="my-0">For business partners</p>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="pricing-details">
                                        <tr>
                                            <th><span>Monthly price</span></th>
                                            <td headers="ph-1">
                                                <div class="pricing"> <span class="pricing-value"> <span
                                                            class="price odometer odometer-auto-theme" data-monthly="0"
                                                            data-yearly="0">
                                                            <div class="odometer-inside"><span class="odometer-digit"><span
                                                                        class="odometer-digit-spacer">8</span><span
                                                                        class="odometer-digit-inner"><span
                                                                            class="odometer-ribbon"><span
                                                                                class="odometer-ribbon-inner"><span
                                                                                    class="odometer-value">0</span></span></span></span></span>
                                                            </div>
                                                        </span> </span> </div>
                                            </td>
                                            <td headers="ph-2" class="visible-cell">
                                                <div class="pricing"> <span class="pricing-value"> <span
                                                            class="price odometer odometer-auto-theme" data-monthly="24"
                                                            data-yearly="19">
                                                            <div class="odometer-inside"><span class="odometer-digit"><span
                                                                        class="odometer-digit-spacer">8</span><span
                                                                        class="odometer-digit-inner"><span
                                                                            class="odometer-ribbon"><span
                                                                                class="odometer-ribbon-inner"><span
                                                                                    class="odometer-value">1</span></span></span></span></span><span
                                                                    class="odometer-digit"><span
                                                                        class="odometer-digit-spacer">8</span><span
                                                                        class="odometer-digit-inner"><span
                                                                            class="odometer-ribbon"><span
                                                                                class="odometer-ribbon-inner"><span
                                                                                    class="odometer-value">9</span></span></span></span></span>
                                                            </div>
                                                        </span> </span> </div>
                                            </td>
                                            <td headers="ph-3">
                                                <div class="pricing"> <span class="pricing-value"> <span
                                                            class="price odometer odometer-auto-theme" data-monthly="99"
                                                            data-yearly="79">
                                                            <div class="odometer-inside"><span class="odometer-digit"><span
                                                                        class="odometer-digit-spacer">8</span><span
                                                                        class="odometer-digit-inner"><span
                                                                            class="odometer-ribbon"><span
                                                                                class="odometer-ribbon-inner"><span
                                                                                    class="odometer-value">7</span></span></span></span></span><span
                                                                    class="odometer-digit"><span
                                                                        class="odometer-digit-spacer">8</span><span
                                                                        class="odometer-digit-inner"><span
                                                                            class="odometer-ribbon"><span
                                                                                class="odometer-ribbon-inner"><span
                                                                                    class="odometer-value">9</span></span></span></span></span>
                                                            </div>
                                                        </span> </span> </div>
                                            </td>
                                            <td headers="ph-4">
                                                <div class="pricing"> <span
                                                        class="pricing-value h5 fw-bold text-primary">Custom</span> </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody class="pricing-details">
                                        <tr>
                                            <th id="pc-1">Always-on recording</th>
                                            <td headers="ph-1 pc-1"> <svg class="svg-inline--fa fa-xmark text-danger"
                                                    aria-hidden="true" focusable="false" data-prefix="fas" data-icon="xmark"
                                                    role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"
                                                    data-fa-i2svg="">
                                                    <path fill="currentColor"
                                                        d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z">
                                                    </path>
                                                </svg><!-- <i class="fas fa-times text-danger"></i> Font Awesome fontawesome.com -->
                                            </td>
                                            <td headers="ph-2 pc-1" class="visible-cell"> <svg
                                                    class="svg-inline--fa fa-check text-success" aria-hidden="true"
                                                    focusable="false" data-prefix="fas" data-icon="check" role="img"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                                    data-fa-i2svg="">
                                                    <path fill="currentColor"
                                                        d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z">
                                                    </path>
                                                </svg><!-- <i class="fas fa-check text-success"></i> Font Awesome fontawesome.com -->
                                            </td>
                                            <td headers="ph-3 pc-1"> <svg class="svg-inline--fa fa-check text-success"
                                                    aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check"
                                                    role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                                    data-fa-i2svg="">
                                                    <path fill="currentColor"
                                                        d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z">
                                                    </path>
                                                </svg><!-- <i class="fas fa-check text-success"></i> Font Awesome fontawesome.com -->
                                            </td>
                                            <td headers="ph-4 pc-1"> <svg class="svg-inline--fa fa-check text-success"
                                                    aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check"
                                                    role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                                    data-fa-i2svg="">
                                                    <path fill="currentColor"
                                                        d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z">
                                                    </path>
                                                </svg>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th id="pc-2">Events</th>
                                            <td headers="ph-1 pc-2"> 2 </td>
                                            <td headers="ph-2 pc-2" class="visible-cell"> 2 </td>
                                            <td headers="ph-3 pc-2"> Unlimited </td>
                                            <td headers="ph-4 pc-2"> Custom </td>
                                        </tr>
                                        <tr>
                                            <th id="pc-3">Funnels</th>
                                            <td headers="ph-1 pc-3"> 1 </td>
                                            <td headers="ph-2 pc-3" class="visible-cell"> 1 </td>
                                            <td headers="ph-3 pc-3"> Unlimited </td>
                                            <td headers="ph-4 pc-3"> Custom </td>
                                        </tr>
                                        <tr>
                                            <th id="pc-4">Heatmaps</th>
                                            <td headers="ph-1 pc-4"> 3 </td>
                                            <td headers="ph-2 pc-4" class="visible-cell"> Unlimited </td>
                                            <td headers="ph-3 pc-4"> Unlimited </td>
                                            <td headers="ph-4 pc-4"> Custom </td>
                                        </tr>
                                        <tr>
                                            <th id="pc-5">Sessions/month</th>
                                            <td headers="ph-1 pc-5"> 1,500 </td>
                                            <td headers="ph-2 pc-5" class="visible-cell"> <select name="sessions_starter"
                                                    id="sessions_starter" class="form-select" data-toggle="price">
                                                    <option value="5000">5000</option>
                                                    <option value="25000">25,000</option>
                                                    <option value="50000">50,000</option>
                                                </select> </td>
                                            <td headers="ph-3 pc-5"> <select name="sessions_power" id="sessions_power"
                                                    class="form-select" data-toggle="price">
                                                    <option value="25000">25,000</option>
                                                    <option value="50000">50,000</option>
                                                    <option value="100000">100,000</option>
                                                </select> </td>
                                            <td headers="ph-4 pc-5"> Flexible </td>
                                        </tr>
                                        <tr>
                                            <th id="pc-6">Data history</th>
                                            <td headers="ph-1 pc-6"> 1 month </td>
                                            <td headers="ph-2 pc-6" class="visible-cell"> <select name="data_starter"
                                                    id="data_starter" class="form-select" data-toggle="price">
                                                    <option value="1">1 month</option>
                                                    <option value="3">3 months</option>
                                                </select> </td>
                                            <td headers="ph-3 pc-6"> <select name="data_power" id="data_power"
                                                    class="form-select" data-toggle="price">
                                                    <option value="1">1 month</option>
                                                    <option value="3">3 months</option>
                                                    <option value="6">6 months</option>
                                                    <option value="12">12 months</option>
                                                </select> </td>
                                            <td headers="ph-4 pc-6"> Custom </td>
                                        </tr>
                                    </tbody>
                                    <tbody class="expand-mobile">
                                        <tr>
                                            <td class="text-start">Prices don't include tax.</td>
                                            <td headers="ph-1 "> <a
                                                    href="https://5studios.net/themes/dashcore/v4/html/javascript:;"
                                                    class="btn btn-primary">Get Free Plan</a> </td>
                                            <td headers="ph-2 " class="visible-cell"> <a
                                                    href="https://5studios.net/themes/dashcore/v4/html/javascript:;"
                                                    class="btn btn-primary">Get Starter Plan</a> </td>
                                            <td headers="ph-3 "> <a
                                                    href="https://5studios.net/themes/dashcore/v4/html/javascript:;"
                                                    class="btn btn-primary">Get Power Plan</a> </td>
                                            <td headers="ph-4 "> <a href="{{ route('reseller.form') }}"
                                                    class="btn btn-outline-primary shadow-sm">Become a Reseller</a> </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4">
                                                <p class="pricing-disclaimer my-3"> <span class="fw-bold">15-day money-back
                                                        guarantee.</span> <span>If you're not 100% satisfied, we'll give
                                                        your money back.</span> </p>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection