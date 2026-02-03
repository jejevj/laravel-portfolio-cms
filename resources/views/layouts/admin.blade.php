<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="DexignLab">
    <meta name="robots" content="">
    <meta name="keywords" content="admin, dashboard">
    <meta name="description" content="Admin dashboard">
    <meta property="og:title" content="Admin Dashboard">
    <meta property="og:description" content="Admin dashboard">
    <meta name="format-detection" content="telephone=no">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard')</title>

    <link rel="shortcut icon" type="image/png" href="/admin/images/favicon.png">
    <link href="/admin/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link href="/admin/vendor/swiper/css/swiper-bundle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <link href="/admin/css/style.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer"> -->
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 48;
            font-size: 20px;
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <div id="preloader">
        <div class="loader">
            <div class="loader__bar"></div>
            <div class="loader__bar"></div>
            <div class="loader__bar"></div>
            <div class="loader__bar"></div>
            <div class="loader__bar"></div>
            <div class="loader__ball"></div>
        </div>
    </div>

    <div id="main-wrapper">
        <div class="nav-header">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <img class="logo-abbr" src="/admin/images/logo.png" alt="">
                <img class="logo-compact" src="/admin/images/logo-text.png" alt="">
                <img class="brand-title" src="/admin/images/logo-full.png" alt="">
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>

        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="dashboard_bar">
                                @yield('page_title', 'Dashboard')
                            </div>
                        </div>
                        <ul class="navbar-nav header-right">
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                                    <img src="/admin/images/profile.jpg" width="20" alt="">
                                    <div class="header-info">
                                        <span>{{ auth()->user()?->name ?? 'Admin' }}</span>
                                        <small>Administrator</small>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>

        <div class="dlabnav">
            <div class="dlabnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="mm-active"><a href="{{ route('dashboard') }}" class="" aria-expanded="false"><i class="fab fa-instagram"></i><span class="nav-text">Dashboard</span></a></li>
                    <li><a href="{{ route('admin.profile') }}" class="" aria-expanded="false"><i class="fas fa-user-circle"></i><span class="nav-text">Profile</span></a></li>
                    <li><a href="{{ route('admin.settings') }}" class="" aria-expanded="false"><i class="fas fa-sliders-h"></i><span class="nav-text">Site Settings</span></a></li>
                    <li><a href="{{ route('admin.social-links') }}" class="" aria-expanded="false"><i class="fas fa-share-nodes"></i><span class="nav-text">Social Links</span></a></li>
                    <li><a href="{{ route('admin.skills') }}" class="" aria-expanded="false"><i class="fas fa-certificate"></i><span class="nav-text">Skills</span></a></li>
                    <li><a href="{{ route('admin.languages') }}" class="" aria-expanded="false"><i class="fas fa-language"></i><span class="nav-text">Languages</span></a></li>
                    <li><a href="{{ route('admin.knowledge') }}" class="" aria-expanded="false"><i class="fas fa-book-open"></i><span class="nav-text">Knowledge</span></a></li>
                    <li><a href="{{ route('admin.education') }}" class="" aria-expanded="false"><i class="fas fa-user-graduate"></i><span class="nav-text">Education</span></a></li>
                    <li><a href="{{ route('admin.work') }}" class="" aria-expanded="false"><i class="fas fa-briefcase"></i><span class="nav-text">Work</span></a></li>
                    <li><a href="{{ route('admin.testimonials') }}" class="" aria-expanded="false"><i class="fas fa-comment-dots"></i><span class="nav-text">Testimonials</span></a></li>
                    <li><a href="{{ route('admin.services') }}" class="" aria-expanded="false"><i class="fas fa-tools"></i><span class="nav-text">Services</span></a></li>
                    <li><a href="{{ route('admin.counters') }}" class="" aria-expanded="false"><i class="fas fa-chart-line"></i><span class="nav-text">Counters</span></a></li>
                    <li><a href="{{ route('admin.brands') }}" class="" aria-expanded="false"><i class="fas fa-tags"></i><span class="nav-text">Brands</span></a></li>
                </ul>
            </div>
        </div>

        <div class="content-body">
            <div class="container-fluid">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <div class="footer footer-outer">
            <div class="copyright">
                <p>Copyright © Designed &amp; Developed by <a href="https://dexignlab.com/" target="_blank">DexignLab</a> 2023</p>
            </div>
        </div>
    </div>

    <script src="/admin/vendor/global/global.min.js"></script>
    <script src="/admin/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="/admin/vendor/swiper/js/swiper-bundle.min.js"></script>
    <script src="/admin/js/custom.min.js"></script>
    <script src="/admin/js/dlabnav-init.js"></script>
</body>
</html>
