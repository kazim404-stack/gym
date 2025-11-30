<!DOCTYPE html><!--
    * CoreUI PRO Bootstrap Admin Template
    * @version v5.6.0
    * @link https://coreui.io/product/bootstrap-dashboard-template/
    * Copyright (c) 2025 creativeLabs Łukasz Holeczek
    * License (https://coreui.io/pro/license/)
    -->
<html lang="en" dir="rtl">

<head>
    <base href="">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="description" content="CoreUI - Bootstrap Admin Template">
    <meta name="author" content="Łukasz Holeczek">
    <meta name="keyword" content="Bootstrap,Admin,Template,SCSS,HTML,RWD,Dashboard">
    <title>CoreUI Bootstrap Admin Template</title>
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('assets/favicon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('assets/favicon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/favicon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/favicon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/favicon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('assets/favicon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('assets/favicon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('assets/favicon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/favicon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('assets/favicon/ms-icon-144x144.png') }}">
    <meta name="theme-color" content="#ffffff">
    <!-- Vendors styles-->
    <link rel="stylesheet" href="{{ asset('assets/vendors/simplebar/css/simplebar.css') }}">
    <!-- Main styles for this application-->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <!-- We use those styles to show code examples, you should remove them in your application.-->
    <link href="{{ asset('assets/css/examples.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script src="{{ asset('assets/js/color-modes.js') }}"></script>
    <!-- Google Tag Manager-->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-KX4JH47');
    </script>
    <!-- End Google Tag Manager-->
    <link href="{{ asset('assets/vendors/@coreui/chartjs/css/coreui-chartjs.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Google Tag Manager (noscript)-->
    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KX4JH47" height="0" width="0"
            style="display:none;visibility:hidden"></iframe>
    </noscript>
    <!-- End Google Tag Manager (noscript)-->
    <div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
        <div class="sidebar-header border-bottom">
            <div class="sidebar-brand">
                <svg class="sidebar-brand-full" width="110" height="32" alt="CoreUI Logo">
                    <use xlink:href="assets/brand/coreui.svg#full"></use>
                </svg>
                <svg class="sidebar-brand-narrow" width="32" height="32" alt="CoreUI Logo">
                    <use xlink:href="assets/brand/coreui.svg#signet"></use>
                </svg>
            </div>
            <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="Close"
                onclick="coreui.Sidebar.getInstance(document.querySelector(&quot;#sidebar&quot;)).toggle()"></button>
        </div>
        <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
            <li class="nav-item"><a class="nav-link" href="index.html">
                    <svg class="nav-icon">
                        <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-speedometer') }}">
                        </use>
                    </svg><span data-coreui-i18n="dashboard">Dashboard</span></a></li>
            <li class="nav-title" data-coreui-i18n="theme">Theme</li>
            <li class="nav-item"><a class="nav-link" href="colors.html">
                    <svg class="nav-icon">
                        <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-drop') }}"></use>
                    </svg><span data-coreui-i18n="colors">Colors</span></a></li>
            <li class="nav-item"><a class="nav-link" href="typography.html">
                    <svg class="nav-icon">
                        <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-pencil') }}"></use>
                    </svg><span data-coreui-i18n="typography">Typography</span></a></li>
            <li class="nav-title" data-coreui-i18n="components">Components</li>
            <li class="nav-group"><a class="nav-link nav-group-toggle" href="index.html#">
                    <svg class="nav-icon">
                        <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-puzzle') }}"></use>
                    </svg><span data-coreui-i18n="base">Base</span></a>
                <ul class="nav-group-items compact">
                    <li class="nav-item"><a class="nav-link" href="base/accordion.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span><span
                                data-coreui-i18n="accordion">Accordion</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="base/breadcrumb.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Breadcrumb</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/calendar.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span><span
                                data-coreui-i18n="calendar">Calendar</span><span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="base/cards.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Cards</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/carousel.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Carousel</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/collapse.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Collapse</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/list-group.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> List group</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/navs-tabs.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Navs &amp; Tabs</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/pagination.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Pagination</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/placeholders.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Placeholders</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/popovers.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Popovers</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/progress.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Progress</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/spinners.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Spinners</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/tables.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Tables</a></li>
                    <li class="nav-item"><a class="nav-link" href="base/tooltips.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Tooltips</a></li>
                </ul>
            </li>
            <li class="nav-group"><a class="nav-link nav-group-toggle" href="index.html#">
                    <svg class="nav-icon">
                        <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-cursor') }}"></use>
                    </svg><span data-coreui-i18n="buttons">Buttons</span></a>
                <ul class="nav-group-items compact">
                    <li class="nav-item"><a class="nav-link" href="buttons/buttons.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Buttons</a></li>
                    <li class="nav-item"><a class="nav-link" href="buttons/button-group.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Buttons Group</a></li>
                    <li class="nav-item"><a class="nav-link" href="buttons/loading-buttons.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Loading Buttons<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="buttons/dropdowns.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Dropdowns</a></li>
                </ul>
            </li>
            <li class="nav-group"><a class="nav-link nav-group-toggle" href="index.html#">
                    <svg class="nav-icon">
                        <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-notes') }}"></use>
                    </svg><span data-coreui-i18n="forms">Forms</span></a>
                <ul class="nav-group-items compact">
                    <li class="nav-item"><a class="nav-link" href="forms/autocomplete.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Autocomplete<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/checks-radios.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Checks &amp; radios</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="forms/date-picker.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Date Picker<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/date-range-picker.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Date Range Picker<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/floating-labels.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Floating labels</a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/form-control.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Form Control</a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/input-group.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Input group</a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/multi-select.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Multi Select<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/password-input.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Password input<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/range.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Range</a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/range-slider.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Range Slider<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/rating.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Rating<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/select.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Select</a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/stepper.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span> Stepper<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/time-picker.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span> Time Picker<span
                                class="badge bg-danger-gradient ms-auto">PRO</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/layout.html"><span class="nav-icon"><span
                                    class="nav-icon-bullet"></span></span><span
                                data-coreui-i18n="layout">Layout</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="forms/validation.html"><span
                                class="nav-icon"><span class="nav-icon-bullet"></span></span><span
                                data-coreui-i18n="validation">Validation</span></a></li>
                </ul>
            </li>
     
        </ul>
        <div class="sidebar-footer border-top d-none d-lg-flex">
            <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
        </div>
    </div>
    <div class="sidebar sidebar-light sidebar-lg sidebar-end sidebar-overlaid border-start" id="aside">
        <div class="sidebar-header p-0 position-relative">
            <ul class="nav nav-underline-border w-100" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-coreui-toggle="tab" href="index.html#timeline"
                        role="tab">
                        <svg class="icon">
                            <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-list') }}"></use>
                        </svg></a></li>
                <li class="nav-item"><a class="nav-link" data-coreui-toggle="tab" href="index.html#messages"
                        role="tab">
                        <svg class="icon">
                            <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-speech') }}">
                            </use>
                        </svg></a></li>
                <li class="nav-item"><a
                        class="{{ asset('assets/nav-link" data-coreui-toggle="tab" href="index.html#settings') }}"
                        role="tab">
                        <svg class="icon">
                            <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-settings') }}">
                            </use>
                        </svg></a></li>
            </ul>
            <button class="btn-close position-absolute top-50 end-0 translate-middle my-0" type="button"
                aria-label="Close"
                onclick="coreui.Sidebar.getInstance(document.querySelector(&quot;#aside&quot;)).toggle()"></button>
        </div>
        <!-- Tab panes-->
        <div class="tab-content">
            <div class="tab-pane active" id="timeline" role="tabpanel">
                <div class="list-group list-group-flush">
                    <div class="list-group-item border-start-4 border-start-secondary bg-body-tertiary text-center fw-bold text-body-secondary text-uppercase small"
                        data-coreui-i18n="today">Today</div>
                    <div class="list-group-item border-start-4 border-start-warning list-group-item-divider">
                        <div class="avatar avatar-lg float-end"><img class="avatar-img"
                                src="{{ asset('assets/img/avatars/7.jpg') }}" alt="user@email.com"></div>
                        <div>Meeting with <strong>Lucas</strong></div><small class="text-body-secondary me-3">
                            <svg class="icon">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-calendar') }}">
                                </use>
                            </svg> 1 - 3pm</small><small class="text-body-secondary">
                            <svg class="icon">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-location-pin') }}">
                                </use>
                            </svg> Palo Alto, CA</small>
                    </div>
                    <div class="list-group-item border-start-4 border-start-info">
                        <div class="avatar avatar-lg float-end"><img class="avatar-img"
                                src="{{ asset('assets/img/avatars/4.jpg') }}" alt="user@email.com"></div>
                        <div>Skype with <strong>Megan</strong></div><small class="text-body-secondary me-3">
                            <svg class="icon">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-calendar') }}">
                                </use>
                            </svg> 4 - 5pm</small><small class="text-body-secondary">
                            <svg class="icon">
                                <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/brand.svg#cib-skype') }}">
                                </use>
                            </svg> On-line</small>
                    </div>
                    <div class="list-group-item border-start-4 border-start-secondary bg-body-tertiary text-center fw-bold text-body-secondary text-uppercase small"
                        data-coreui-i18n="tomorrow">Tomorrow</div>
                    <div class="list-group-item border-start-4 border-start-danger list-group-item-divider">
                        <div>New UI Project - <strong>deadline</strong></div><small class="text-body-secondary me-3">
                            <svg class="icon">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-calendar') }}">
                                </use>
                            </svg> 10 - 11pm</small><small class="text-body-secondary">
                            <svg class="icon">
                                <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-home') }}">
                                </use>
                            </svg> creativeLabs HQ</small>
                        <div class="avatars-stack mt-2">
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/2.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/3.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/4.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/5.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/6.jpg')}}"
                                    alt="user@email.com"></div>
                        </div>
                    </div>
                    <div class="list-group-item border-start-4 border-start-success list-group-item-divider">
                        <div><strong>#10 Startups.Garden</strong> Meetup</div><small class="text-body-secondary me-3">
                            <svg class="icon">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-calendar') }}">
                                </use>
                            </svg> 1 - 3pm</small><small class="text-body-secondary">
                            <svg class="icon">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-location-pin') }}">
                                </use>
                            </svg> Palo Alto, CA</small>
                    </div>
                    <div class="list-group-item border-start-4 border-start-primary list-group-item-divider">
                        <div><strong>Team meeting</strong></div><small class="text-body-secondary me-3">
                            <svg class="icon">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-calendar') }}">
                                </use>
                            </svg> 4 - 6pm</small><small class="text-body-secondary">
                            <svg class="icon">
                                <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-home') }}">
                                </use>
                            </svg> creativeLabs HQ</small>
                        <div class="avatars-stack mt-2">
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/2.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/3.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/4.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/5.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/6.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/7.jpg')}}"
                                    alt="user@email.com"></div>
                            <div class="avatar avatar-xs"><img class="avatar-img" src="{{ asset('assets/img/avatars/8.jpg')}}"
                                    alt="user@email.com"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane p-3" id="messages" role="tabpanel">
                <div class="message">
                    <div class="py-3 pb-5 me-3 float-start">
                        <div class="avatar"><img class="avatar-img" src="{{ asset('assets/img/avatars/7.jpg')}}"
                                alt="user@email.com"><span class="avatar-status bg-success"></span></div>
                    </div>
                    <div><small class="text-body-secondary">Lukasz Holeczek</small><small
                            class="text-body-secondary float-end mt-1">1:52 PM</small></div>
                    <div class="text-truncate fw-bold">Lorem ipsum dolor sit amet</div><small
                        class="text-body-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                        eiusmod tempor incididunt...</small>
                </div>
                <hr>
                <div class="message">
                    <div class="py-3 pb-5 me-3 float-start">
                        <div class="avatar"><img class="avatar-img" src="{{ asset('assets/img/avatars/7.jpg')}}"
                                alt="user@email.com"><span class="avatar-status bg-success"></span></div>
                    </div>
                    <div><small class="text-body-secondary">Lukasz Holeczek</small><small
                            class="text-body-secondary float-end mt-1">1:52 PM</small></div>
                    <div class="text-truncate fw-bold">Lorem ipsum dolor sit amet</div><small
                        class="text-body-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                        eiusmod tempor incididunt...</small>
                </div>
                <hr>
                <div class="message">
                    <div class="py-3 pb-5 me-3 float-start">
                        <div class="avatar"><img class="avatar-img" src="{{ asset('assets/img/avatars/7.jpg') }}"
                                alt="user@email.com"><span class="avatar-status bg-success"></span></div>
                    </div>
                    <div><small class="text-body-secondary">Lukasz Holeczek</small><small
                            class="text-body-secondary float-end mt-1">1:52 PM</small></div>
                    <div class="text-truncate fw-bold">Lorem ipsum dolor sit amet</div><small
                        class="text-body-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                        eiusmod tempor incididunt...</small>
                </div>
                <hr>
                <div class="message">
                    <div class="py-3 pb-5 me-3 float-start">
                        <div class="avatar"><img class="avatar-img" src="{{ asset('assets/img/avatars/7.jpg')}}"
                                alt="user@email.com"><span class="avatar-status bg-success"></span></div>
                    </div>
                    <div><small class="text-body-secondary">Lukasz Holeczek</small><small
                            class="text-body-secondary float-end mt-1">1:52 PM</small></div>
                    <div class="text-truncate fw-bold">Lorem ipsum dolor sit amet</div><small
                        class="text-body-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                        eiusmod tempor incididunt...</small>
                </div>
                <hr>
                <div class="message">
                    <div class="py-3 pb-5 me-3 float-start">
                        <div class="avatar"><img class="avatar-img" src="{{ asset('assets/img/avatars/7.jpg')}}"
                                alt="user@email.com"><span class="avatar-status bg-success"></span></div>
                    </div>
                    <div><small class="text-body-secondary">Lukasz Holeczek</small><small
                            class="text-body-secondary float-end mt-1">1:52 PM</small></div>
                    <div class="text-truncate fw-bold">Lorem ipsum dolor sit amet</div><small
                        class="text-body-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                        eiusmod tempor incididunt...</small>
                </div>
            </div>
            <div class="tab-pane p-3" id="settings" role="tabpanel">
                <h6 data-coreui-i18n="settings">Settings</h6>
                <div class="aside-options">
                    <div class="clearfix mt-4">
                        <div class="form-check form-switch form-switch-lg">
                            <input class="form-check-input me-0" id="flexSwitchCheckDefaultLg" type="checkbox"
                                checked="">
                            <label class="form-check-label fw-semibold small" for="flexSwitchCheckDefaultLg">Option
                                1</label>
                        </div>
                    </div>
                    <div><small class="text-body-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                            sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</small></div>
                </div>
                <div class="aside-options">
                    <div class="clearfix mt-3">
                        <div class="form-check form-switch form-switch-lg">
                            <input class="form-check-input me-0" id="flexSwitchCheckDefaultLg" type="checkbox">
                            <label class="form-check-label fw-semibold small" for="flexSwitchCheckDefaultLg">Option
                                2</label>
                        </div>
                    </div>
                    <div><small class="text-body-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                            sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</small></div>
                </div>
                <div class="aside-options">
                    <div class="clearfix mt-3">
                        <div class="form-check form-switch form-switch-lg">
                            <input class="form-check-input me-0" id="flexSwitchCheckDefaultLg" type="checkbox">
                            <label class="form-check-label fw-semibold small" for="flexSwitchCheckDefaultLg">Option
                                3</label>
                        </div>
                    </div>
                </div>
                <div class="aside-options">
                    <div class="clearfix mt-3">
                        <div class="form-check form-switch form-switch-lg">
                            <input class="form-check-input me-0" id="flexSwitchCheckDefaultLg" type="checkbox"
                                checked="">
                            <label class="form-check-label fw-semibold small" for="flexSwitchCheckDefaultLg">Option
                                4</label>
                        </div>
                    </div>
                </div>
                <hr>
                <h6 data-coreui-i18n="systemUtilization">System Utilization</h6>
                <div class="small text-uppercase fw-semibold mb-1 mt-4" data-coreui-i18n="cpuUsage">CPU Usage</div>
                <div class="progress progress-thin">
                    <div class="progress-bar bg-info" role="progressbar" style="width: 25%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="small text-body-secondary"
                    data-coreui-i18n="cpuUsageDescription, { 'number_of_processes': 358, 'number_of_cores': '1/4' }">
                    348 Processes. 1/4 Cores.</div>
                <div class="small text-uppercase fw-semibold mb-1 mt-2" data-coreui-i18n="memoryUsage">Memory Usage
                </div>
                <div class="progress progress-thin">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 70%" aria-valuenow="70"
                        aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="small text-body-secondary">11444GB/16384MB</div>
                <div class="small text-uppercase fw-semibold mb-1 mt-2" data-coreui-i18n="ssdUsage">SSD Usage</div>
                <div class="progress progress-thin">
                    <div class="progress-bar bg-danger" role="progressbar" style="width: 95%" aria-valuenow="95"
                        aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="small text-body-secondary">243GB/256GB</div>
                <div class="small text-uppercase fw-semibold mb-1 mt-2" data-coreui-i18n="ssdUsage">SSD Usage</div>
                <div class="progress progress-thin">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 10%" aria-valuenow="10"
                        aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="small text-body-secondary">25GB/256GB</div>
            </div>
        </div>
    </div>
    <div class="wrapper d-flex flex-column min-vh-100">
        <header class="header header-sticky p-0 mb-4">
            <div class="container-fluid px-4 border-bottom">
                <button class="header-toggler" type="button"
                    onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"
                    style="margin-inline-start: -14px">
                    <svg class="icon icon-lg">
                        <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-menu"></use>
                    </svg>
                </button>
                <ul class="header-nav d-none d-md-flex">
                    <li class="nav-item"><a class="nav-link" href="index.html#"
                            data-coreui-i18n="dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#" data-coreui-i18n="users">Users</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="index.html#"
                            data-coreui-i18n="settings">Settings</a></li>
                </ul>
                <ul class="header-nav d-none d-md-flex ms-auto">
                    <li class="nav-item dropdown"><a class="nav-link" data-coreui-toggle="dropdown"
                            href="index.html#" role="button" aria-haspopup="true" aria-expanded="false">
                            <svg class="icon icon-lg my-1 mx-2">
                                <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-bell') }}">
                                </use>
                            </svg><span
                                class="badge rounded-pill position-absolute top-0 end-0 bg-danger-gradient">5</span></a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg pt-0">
                            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2"
                                data-coreui-i18n="notificationsCounter, { 'counter': 5 }">You have 5 notifications
                            </div><a class="dropdown-item" href="index.html#">
                                <svg class="icon me-2 text-success">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-user-follow') }}">
                                    </use>
                                </svg><span data-coreui-i18n="newUserRegistered">New user registered</span></a><a
                                class="dropdown-item" href="index.html#">
                                <svg class="icon me-2 text-danger">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-user-unfollow') }}">
                                    </use>
                                </svg><span data-coreui-i18n="userDeleted">User deleted</span></a><a
                                class="dropdown-item" href="index.html#">
                                <svg class="icon me-2 text-info">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-chart') }}">
                                    </use>
                                </svg><span data-coreui-i18n="salesReportIsReady">Sales report is ready</span></a><a
                                class="dropdown-item" href="index.html#">
                                <svg class="icon me-2 text-success">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-basket') }}">
                                    </use>
                                </svg><span data-coreui-i18n="newClient">New client</span></a><a class="dropdown-item"
                                href="index.html#">
                                <svg class="icon me-2 text-warning">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-speedometer') }}">
                                    </use>
                                </svg><span data-coreui-i18n="serverOverloaded">Server overloaded</span></a>
                            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold my-2"
                                data-coreui-i18n="server">Server</div><a class="dropdown-item d-block py-2"
                                href="index.html#">
                                <div class="text-uppercase small fw-semibold mb-1" data-coreui-i18n="cpuUsage">CPU
                                    Usage</div>
                                <div class="progress progress-thin">
                                    <div class="progress-bar bg-info-gradient" role="progressbar" style="width: 25%"
                                        aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="small text-body-secondary"
                                    data-coreui-i18n="cpuUsageDescription, { 'number_of_processes': 358, 'number_of_cores': '1/4' }">
                                    348 Processes. 1/4 Cores.</div>
                            </a><a class="dropdown-item d-block py-2" href="index.html#">
                                <div class="text-uppercase small fw-semibold mb-1" data-coreui-i18n="memoryUsage">
                                    Memory Usage</div>
                                <div class="progress progress-thin">
                                    <div class="progress-bar bg-warning-gradient" role="progressbar"
                                        style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <div class="small text-body-secondary">11444MB/16384MB</div>
                            </a><a class="dropdown-item d-block py-2" href="index.html#">
                                <div class="text-uppercase small fw-semibold mb-1" data-coreui-i18n="ssdUsage">SSD
                                    Usage</div>
                                <div class="progress progress-thin">
                                    <div class="progress-bar bg-danger-gradient" role="progressbar"
                                        style="width: 95%" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <div class="small text-body-secondary">243GB/256GB</div>
                            </a>
                        </div>
                    </li>
                    <li class="nav-item dropdown"><a class="nav-link" data-coreui-toggle="dropdown"
                            href="index.html#" role="button" aria-haspopup="true" aria-expanded="false">
                            <svg class="icon icon-lg my-1 mx-2">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-list-rich') }}">
                                </use>
                            </svg><span
                                class="badge rounded-pill position-absolute top-0 end-0 bg-warning-gradient">5</span></a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg pt-0">
                            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2"
                                data-coreui-i18n="taskCounter, { 'counter': 5 }">You have 5 pending tasks</div><a
                                class="dropdown-item d-block py-2" href="index.html#">
                                <div class="d-flex justify-content-between mb-1">
                                    <div class="small">Upgrade NPM</div>
                                    <div class="fw-semibold">0%</div>
                                </div>
                                <div class="progress progress-thin">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: 0%"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </a><a class="dropdown-item d-block py-2" href="index.html#">
                                <div class="d-flex justify-content-between mb-1">
                                    <div class="small">ReactJS Version</div>
                                    <div class="fw-semibold">25%</div>
                                </div><span class="progress progress-thin">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 25%"
                                        aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </span>
                            </a><a class="dropdown-item d-block py-2" href="index.html#">
                                <div class="d-flex justify-content-between mb-1">
                                    <div class="small">VueJS Version</div>
                                    <div class="fw-semibold">50%</div>
                                </div><span class="progress progress-thin">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 50%"
                                        aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </span>
                            </a><a class="dropdown-item d-block py-2" href="index.html#">
                                <div class="d-flex justify-content-between mb-1">
                                    <div class="small">Add new layouts</div>
                                    <div class="fw-semibold">75%</div>
                                </div><span class="progress progress-thin">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: 75%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                </span>
                            </a><a class="dropdown-item d-block py-2" href="index.html#">
                                <div class="d-flex justify-content-between mb-1">
                                    <div class="small">Angular Version</div>
                                    <div class="fw-semibold">100%</div>
                                </div><span class="progress progress-thin">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%"
                                        aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                </span>
                            </a>
                            <div class="dropdown-divider"></div><a class="dropdown-item text-center fw-semibold"
                                href="index.html#" data-coreui-i18n="viewAllTasks">View all tasks</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown"><a class="nav-link" data-coreui-toggle="dropdown"
                            href="index.html#" role="button" aria-haspopup="true" aria-expanded="false">
                            <svg class="icon icon-lg my-1 mx-2">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-envelope-open') }}">
                                </use>
                            </svg><span
                                class="badge rounded-pill position-absolute top-0 end-0 bg-info-gradient">7</span></a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-md pt-0" style="min-width: 24rem">
                            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2"
                                data-coreui-i18n="messagesCounter, { 'counter': 7 }">You have 4 messages</div><a
                                class="dropdown-item" href="index.html#">
                                <div class="d-flex">
                                    <div class="avatar flex-shrink-0 my-3 me-3"><img class="avatar-img"
                                            src="{{ asset('assets/img/avatars/1.jpg') }}" alt="user@email.com"><span
                                            class="avatar-status bg-success"></span></div>
                                    <div class="message text-wrap">
                                        <div class="d-flex justify-content-between mt-1">
                                            <div class="small text-body-secondary">Jessica Williams</div>
                                            <div class="small text-body-secondary">Just now</div>
                                        </div>
                                        <div class="fw-semibold"><span class="text-danger">! </span>Urgent: System
                                            Maintenance Tonight</div>
                                        <div class="small text-body-secondary">Attention team, we'll be conducting
                                            critical system maintenance tonight from 10 PM to 2 AM. Plan accordingly...
                                        </div>
                                    </div>
                                </div>
                            </a><a class="dropdown-item" href="index.html#">
                                <div class="d-flex">
                                    <div class="avatar flex-shrink-0 my-3 me-3"><img class="avatar-img"
                                            src="{{ asset('assets/img/avatars/2.jpg') }}" alt="user@email.com"><span
                                            class="avatar-status bg-warning"></span></div>
                                    <div class="message text-wrap">
                                        <div class="d-flex justify-content-between mt-1">
                                            <div class="small text-body-secondary">Richard Johnson</div>
                                            <div class="small text-body-secondary">5 minutes ago</div>
                                        </div>
                                        <div class="fw-semibold"><span class="text-danger">! </span>Project Update:
                                            Milestone Achieved</div>
                                        <div class="small text-body-secondary">Kudos on hitting sales targets last
                                            quarter! Let's keep the momentum. New goals, new victories ahead...</div>
                                    </div>
                                </div>
                            </a><a class="dropdown-item" href="index.html#">
                                <div class="d-flex">
                                    <div class="avatar flex-shrink-0 my-3 me-3"><img class="avatar-img"
                                            src="{{ asset('assets/img/avatars/4.jpg') }}" alt="user@email.com"><span
                                            class="avatar-status bg-secondary"></span></div>
                                    <div class="message text-wrap">
                                        <div class="d-flex justify-content-between mt-1">
                                            <div class="small text-body-secondary">Angela Rodriguez</div>
                                            <div class="small text-body-secondary">1:52 PM</div>
                                        </div>
                                        <div class="fw-semibold">Social Media Campaign Launch</div>
                                        <div class="small text-body-secondary">Exciting news! Our new social media
                                            campaign goes live tomorrow. Brace yourselves for engagement...</div>
                                    </div>
                                </div>
                            </a><a class="dropdown-item" href="index.html#">
                                <div class="d-flex">
                                    <div class="avatar flex-shrink-0 my-3 me-3"><img class="avatar-img"
                                            src="{{ asset('assets/img/avatars/5.jpg') }}" alt="user@email.com"><span
                                            class="avatar-status bg-success"></span></div>
                                    <div class="message text-wrap">
                                        <div class="d-flex justify-content-between mt-1">
                                            <div class="small text-body-secondary">Jane Lewis</div>
                                            <div class="small text-body-secondary">4:03 PM</div>
                                        </div>
                                        <div class="fw-semibold">Inventory Checkpoint</div>
                                        <div class="small text-body-secondary">Team, it's time for our monthly
                                            inventory check. Accurate counts ensure smooth operations. Let's nail it...
                                        </div>
                                    </div>
                                </div>
                            </a><a class="dropdown-item" href="index.html#">
                                <div class="d-flex">
                                    <div class="avatar flex-shrink-0 my-3 me-3"><img class="avatar-img"
                                            src="{{ asset('assets/img/avatars/3.jpg') }}" alt="user@email.com"><span
                                            class="avatar-status bg-secondary"></span></div>
                                    <div class="message text-wrap">
                                        <div class="d-flex justify-content-between mt-1">
                                            <div class="small text-body-secondary">Ryan Miller</div>
                                            <div class="small text-body-secondary">3 days ago</div>
                                        </div>
                                        <div class="fw-semibold">Customer Feedback Results</div>
                                        <div class="small text-body-secondary">Our latest customer feedback is in.
                                            Let's analyze and discuss improvements for an even better service...</div>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div><a class="dropdown-item text-center fw-semibold"
                                href="index.html#" data-coreui-i18n="viewAllMessages">View all messages</a>
                        </div>
                    </li>
                </ul>
                <ul class="header-nav ms-auto ms-md-0">
                    <li class="nav-item py-1">
                        <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
                    </li>
                    <li class="nav-item dropdown">
                        <button class="btn btn-link nav-link" type="button" aria-expanded="false"
                            data-coreui-toggle="dropdown">
                            <svg class="icon icon-lg">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-language') }}">
                                </use>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="--cui-dropdown-min-width: 8rem;">
                            <li>
                                <button class="dropdown-item d-flex align-items-center" type="button"
                                    data-coreui-language-value="en"
                                    onclick="i18next.changeLanguage(&quot;en&quot;)">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/flag/cif-af.svg') }}">
                                        </use>
                                    </svg>English
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center" type="button"
                                    data-coreui-language-value="es"
                                    onclick="i18next.changeLanguage(&quot;es&quot;)">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/flag/cif-es.svg') }}">
                                        </use>
                                    </svg>Español
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center" type="button"
                                    data-coreui-language-value="pl"
                                    onclick="i18next.changeLanguage(&quot;pl&quot;)">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/flag/cif-pl.svg') }}">
                                        </use>
                                    </svg>Polski
                                </button>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <button class="btn btn-link nav-link" type="button" aria-expanded="false"
                            data-coreui-toggle="dropdown">
                            <svg class="icon icon-lg theme-icon-active">
                                <use
                                    xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-contrast') }}">
                                </use>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="--cui-dropdown-min-width: 8rem;">
                            <li>
                                <button class="dropdown-item d-flex align-items-center" type="button"
                                    data-coreui-theme-value="light">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-sun') }}">
                                        </use>
                                    </svg><span data-coreui-i18n="light">Light</span>
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center" type="button"
                                    data-coreui-theme-value="dark">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-moon') }}">
                                        </use>
                                    </svg><span data-coreui-i18n="dark"> Dark</span>
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center active" type="button"
                                    data-coreui-theme-value="auto">
                                    <svg class="icon icon-lg me-3">
                                        <use
                                            xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-contrast') }}">
                                        </use>
                                    </svg>Auto
                                </button>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item py-1">
                        <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
                    </li>
                    <li class="nav-item dropdown"><a class="nav-link py-0" data-coreui-toggle="dropdown"
                            href="index.html#" role="button" aria-haspopup="true" aria-expanded="false">
                            <div class="avatar avatar-md"><img class="avatar-img" src="{{ asset('assets/img/avatars/8.jpg') }}"
                                    alt="user@email.com"></div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end pt-0">
                            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2"
                                data-coreui-i18n="account">Account</div><a class="dropdown-item"
                                href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-bell') }}">
                                    </use>
                                </svg><span data-coreui-i18n="updates">Updates</span><span
                                    class="badge badge-sm bg-info-gradient ms-2">42</span></a><a
                                class="dropdown-item" href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-envelope-open') }}">
                                    </use>
                                </svg><span data-coreui-i18n="messages">Messages</span><span
                                    class="badge badge-sm badge-sm bg-success ms-2">42</span></a><a
                                class="dropdown-item" href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-task') }}">
                                    </use>
                                </svg><span data-coreui-i18n="tasks">Tasks</span><span
                                    class="badge badge-sm bg-danger-gradient ms-2">42</span></a><a
                                class="dropdown-item" href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-comment-square') }}">
                                    </use>
                                </svg><span data-coreui-i18n="comments">Comments</span><span
                                    class="badge badge-sm bg-warning-gradient ms-2">42</span></a>
                            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold my-2"
                                data-coreui-i18n="settings">Settings</div><a class="dropdown-item"
                                href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-user') }}">
                                    </use>
                                </svg><span data-coreui-i18n="profile">Profile</span></a><a class="dropdown-item"
                                href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-settings') }}">
                                    </use>
                                </svg><span data-coreui-i18n="settings">Settings</span></a><a class="dropdown-item"
                                href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-credit-card') }}">
                                    </use>
                                </svg><span data-coreui-i18n="payments">Payments</span><span
                                    class="badge badge-sm bg-secondary-gradient text-dark ms-2">42</span></a><a
                                class="dropdown-item" href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-file') }}">
                                    </use>
                                </svg><span data-coreui-i18n="projects">Projects</span><span
                                    class="badge badge-sm bg-primary-gradient ms-2">42</span></a>
                            <div class="dropdown-divider"></div><a class="dropdown-item" href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-lock-locked') }}">
                                    </use>
                                </svg><span data-coreui-i18n="lockAccount">Lock Account</span></a><a
                                class="dropdown-item" href="index.html#">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-account-logout') }}">
                                    </use>
                                </svg><span data-coreui-i18n="logout">Logout</span></a>
                        </div>
                    </li>
                </ul>
                <button class="header-toggler" type="button"
                    onclick="coreui.Sidebar.getInstance(document.querySelector('#aside')).show()"
                    style="margin-inline-end: -12px">
                    <svg class="icon icon-lg">
                        <use
                            xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-applications-settings') }}">
                        </use>
                    </svg>
                </button>
            </div>
            <div class="container-fluid px-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb my-0">
                        <li class="breadcrumb-item"><a href="index.html#" data-coreui-i18n="home">Home</a>
                        </li>
                        <li class="breadcrumb-item active"><span data-coreui-i18n="dashboard">Dashboard</span>
                        </li>
                    </ol>
                </nav>
            </div>
        </header>
        <div class="body flex-grow-1">
            <div class="container-lg px-4">
                <div class="row g-4 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="card text-white bg-primary-gradient">
                            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fs-4 fw-semibold">26K <span class="fs-6 fw-normal">(-12.4%
                                            <svg class="icon">
                                                <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-arrow-bottom')}}">
                                                </use>
                                            </svg>)</span></div>
                                    <div data-coreui-i18n="users">Users</div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-transparent text-white p-0" type="button"
                                        data-coreui-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg class="icon">
                                            <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-options')}}"></use>
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                            href="index.html#" data-coreui-i18n="action">Action</a><a
                                            class="dropdown-item" href="index.html#"
                                            data-coreui-i18n="anotherAction">Another action</a><a
                                            class="dropdown-item" href="index.html#"
                                            data-coreui-i18n="somethingElseHere">Something else here</a></div>
                                </div>
                            </div>
                            <div class="c-chart-wrapper mt-3 mx-3" style="height:70px;">
                                <canvas class="chart" id="card-chart1" height="70"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card text-white bg-info-gradient">
                            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fs-4 fw-semibold">$6.200 <span class="fs-6 fw-normal">(40.9%
                                            <svg class="icon">
                                                <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-arrow-top')}}">
                                                </use>
                                            </svg>)</span></div>
                                    <div data-coreui-i18n="income">Income</div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-transparent text-white p-0" type="button"
                                        data-coreui-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg class="icon">
                                            <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-options')}}"></use>
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                            href="index.html#" data-coreui-i18n="action">Action</a><a
                                            class="dropdown-item" href="index.html#"
                                            data-coreui-i18n="anotherAction">Another action</a><a
                                            class="dropdown-item" href="index.html#"
                                            data-coreui-i18n="somethingElseHere">Something else here</a></div>
                                </div>
                            </div>
                            <div class="c-chart-wrapper mt-3 mx-3" style="height:70px;">
                                <canvas class="chart" id="card-chart2" height="70"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card text-white bg-warning-gradient">
                            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fs-4 fw-semibold">2.49% <span class="fs-6 fw-normal">(84.7%
                                            <svg class="icon">
                                                <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-arrow-top')}}">
                                                </use>
                                            </svg>)</span></div>
                                    <div data-coreui-i18n="conversionRate">Conversion Rate</div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-transparent text-white p-0" type="button"
                                        data-coreui-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg class="icon">
                                            <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-options')}}"></use>
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                            href="index.html#" data-coreui-i18n="action">Action</a><a
                                            class="dropdown-item" href="index.html#"
                                            data-coreui-i18n="anotherAction">Another action</a><a
                                            class="dropdown-item" href="index.html#"
                                            data-coreui-i18n="somethingElseHere">Something else here</a></div>
                                </div>
                            </div>
                            <div class="c-chart-wrapper mt-3" style="height:70px;">
                                <canvas class="chart" id="card-chart3" height="70"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card text-white bg-danger-gradient">
                            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fs-4 fw-semibold">44K <span class="fs-6 fw-normal">(-23.6%
                                            <svg class="icon">
                                                <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-arrow-bottom')}}">
                                                </use>
                                            </svg>)</span></div>
                                    <div data-coreui-i18n="sessions">Sessions</div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-transparent text-white p-0" type="button"
                                        data-coreui-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg class="icon">
                                            <use xlink:href="{{ asset('assets/vendors/@coreui/icons/svg/free.svg#cil-options')}}"></use>
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item"
                                            href="index.html#" data-coreui-i18n="action">Action</a><a
                                            class="dropdown-item" href="index.html#"
                                            data-coreui-i18n="anotherAction">Another action</a><a
                                            class="dropdown-item" href="index.html#"
                                            data-coreui-i18n="somethingElseHere">Something else here</a></div>
                                </div>
                            </div>
                            <div class="c-chart-wrapper mt-3 mx-3" style="height:70px;">
                                <canvas class="chart" id="card-chart4" height="70"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-->
                </div>
                <!-- /.row-->
           
                <!-- /.card.mb-4-->
      
                <!-- /.row-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header" data-coreui-i18n="trafficAndSales">Traffic &amp; Sales</div>
             
                        </div>
                    </div>
                    <!-- /.col-->
                </div>
                <!-- /.row-->
            </div>
        </div>
        <footer class="footer px-4">
            <div><a href="https://coreui.io">CoreUI </a><a
                    href="https://coreui.io/product/bootstrap-dashboard-template/">Bootstrap Admin Template</a> © 2025
                creativeLabs.</div>
            <div class="ms-auto">Powered by&nbsp;<a href="https://coreui.io/bootstrap/docs/">CoreUI PRO UI
                    Components</a></div>
        </footer>
    </div>
    <!-- CoreUI and necessary plugins-->
    <script src="{{ asset('assets/vendors/@coreui/coreui-pro/js/coreui.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/i18next/js/i18next.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/i18next-http-backend/js/i18nextHttpBackend.js') }}"></script>
    <script src="{{ asset('assets/vendors/i18next-browser-languagedetector/js/i18nextBrowserLanguageDetector.js') }}"></script>
    <script src="{{ asset('assets/js/i18next.js') }}"></script>
    <script>
        const header = document.querySelector('header.header');

        document.addEventListener('scroll', () => {
            if (header) {
                header.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0);
            }
        });
    </script>
    <!-- Plugins and scripts required by this view-->
    {{-- <script src="{{ asset('assets/vendors/chart.js/js/chart.umd.js') }}"></script>
    <script src="{{ asset('assets/vendors/@coreui/chartjs/js/coreui-chartjs.js') }}"></script> --}}
    {{-- <script src="{{ asset('assets/vendors/@coreui/utils/js/index.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script> --}}
    <script></script>

</body>

</html>
