<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="apple-touch-icon" sizes="180x180" href="/dashboard/img/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/dashboard/img/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="/dashboard/img/favicon.ico">

    <title>@yield('titulo')</title>


    {{-- sweetalert --}}
    <link rel="stylesheet" href="/css/sweetalert2.css">
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/sweetalert2.all.min.js"></script>


    {{-- Editor de Texto Ckeditor --}}
    <script src="/ckeditor/ckeditor.js"></script>


    <!-- Bootstrap core CSS -->
    <link href="/dashboard/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery UI -->
    <link href="/dashboard/css/jquery-ui.min.css" rel="stylesheet">
    <!-- Page Specific CSS (Slick Slider.css) -->
    <link href="/dashboard/css/slick.css" rel="stylesheet">
    <!-- medboard styles -->
    <link href="/dashboard/css/style.css" rel="stylesheet">

    <!-- Page Specific CSS (Morris Charts.css) -->
    <link href="/dashboard/css/morris.css" rel="stylesheet">

    <!-- Iconic Fonts -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="/dashboard/vendors/iconic-fonts/font-awesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/dashboard/vendors/iconic-fonts/flat-icons/flaticon.css">
    <link rel="stylesheet" href="/dashboard/vendors/iconic-fonts/cryptocoins/cryptocoins.css">
    <link rel="stylesheet" href="/dashboard/vendors/iconic-fonts/cryptocoins/cryptocoins-colors.css">

</head>

<body class="ms-body ms-aside-left-open ms-primary-theme ms-has-quickbar">
    <!-- Setting Panel -->

    <!-- Preloader -->
    <div id="preloader-wrap">
        <div class="spinner spinner-8">
            <div class="ms-circle1 ms-child"></div>
            <div class="ms-circle2 ms-child"></div>
            <div class="ms-circle3 ms-child"></div>
            <div class="ms-circle4 ms-child"></div>
            <div class="ms-circle5 ms-child"></div>
            <div class="ms-circle6 ms-child"></div>
            <div class="ms-circle7 ms-child"></div>
            <div class="ms-circle8 ms-child"></div>
            <div class="ms-circle9 ms-child"></div>
            <div class="ms-circle10 ms-child"></div>
            <div class="ms-circle11 ms-child"></div>
            <div class="ms-circle12 ms-child"></div>
        </div>
    </div>
    <!-- Overlays -->
    <div class="ms-aside-overlay ms-overlay-left ms-toggler" data-target="#ms-side-nav" data-toggle="slideLeft"></div>
    <div class="ms-aside-overlay ms-overlay-right ms-toggler" data-target="#ms-recent-activity"
        data-toggle="slideRight">
    </div>


    {{-- MENU --}}
    @include('layouts._includes.dashboard.Menu')

    <main class="body-content">
        <!-- Navigation Bar -->
        <nav class="navbar ms-navbar">
            <div class="ms-aside-toggler ms-toggler pl-0" data-target="#ms-side-nav" data-toggle="slideLeft">
                <span class="ms-toggler-bar bg-white"></span>
                <span class="ms-toggler-bar bg-white"></span>
                <span class="ms-toggler-bar bg-white"></span>
            </div>
            <div class="logo-sn logo-sm ms-d-block-sm">
                <a class="pl-0 ml-0 text-center navbar-brand mr-0" href="index.html"><img
                        src="/dashboard/img/medboard-logo-84x41.png" alt="logo"> </a>
            </div>



            <ul class="ms-nav-list ms-inline mb-0" id="ms-nav-options">

                <li class="ms-nav-item  ms-d-none">
                    <a href="#mymodal" class="text-white" data-toggle="modal"><i
                            class="flaticon-spreadsheet mr-2"></i>Marcar
                        Consulta ou Consultas Externas</a>
                </li>

                <li class="ms-nav-item ms-d-none">
                    <a href="#prescription" class="text-white" data-toggle="modal"><i
                            class="flaticon-pencil mr-2"></i>Triagem</a>
                </li>

                <li class="ms-nav-item ms-d-none">
                    <a href="#report1" class="text-white" data-toggle="modal"><i class="flaticon-list mr-2"></i>
                        Generate
                        Report</a>
                </li>

                <li class="ms-nav-item dropdown">

                    <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="notificationDropdown">
                        <li class="dropdown-menu-header">
                            <h6 class="dropdown-header ms-inline m-0"><span class="text-disabled">Notifications</span>
                            </h6>
                            <span class="badge badge-pill badge-info">4 New</span>
                        </li>
                        <li class="dropdown-divider"></li>
                        <li class="ms-scrollable ms-dropdown-list">
                            <a class="media p-2" href="#">
                                <div class="media-body">
                                    <span>12 ways to improve your crypto dashboard</span>
                                    <p class="fs-10 my-1 text-disabled"><i class="material-icons">access_time</i> 30
                                        seconds ago</p>
                                </div>
                            </a>
                            <a class="media p-2" href="#">
                                <div class="media-body">
                                    <span>You have newly registered users</span>
                                    <p class="fs-10 my-1 text-disabled"><i class="material-icons">access_time</i> 45
                                        minutes ago</p>
                                </div>
                            </a>
                            <a class="media p-2" href="#">
                                <div class="media-body">
                                    <span>Your account was logged in from an unauthorized IP</span>
                                    <p class="fs-10 my-1 text-disabled"><i class="material-icons">access_time</i> 2
                                        hours ago</p>
                                </div>
                            </a>
                            <a class="media p-2" href="#">
                                <div class="media-body">
                                    <span>An application form has been submitted</span>
                                    <p class="fs-10 my-1 text-disabled"><i class="material-icons">access_time</i> 1 day
                                        ago</p>
                                </div>
                            </a>
                        </li>
                        <li class="dropdown-divider"></li>
                        <li class="dropdown-menu-footer text-center">
                            <a href="#">View all Notifications</a>
                        </li>
                    </ul>
                </li>
                <li class="ms-nav-item ms-nav-user dropdown">
                    <a href="#" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <ul class="dropdown-menu dropdown-menu-right user-dropdown" aria-labelledby="userDropdown">
                            <li class="dropdown-menu-header">
                                <h6 class="dropdown-header ms-inline m-0"><span class="text-disabled">Welcome, Dr
                                        Samuel
                                        Deo</span></h6>
                            </li>
                            <li class="dropdown-divider"></li>
                            <li class="ms-dropdown-list">
                                <a class="media fs-14 p-2" href="pages/prebuilt-pages/user-profile.html"> <span><i
                                            class="flaticon-user mr-2"></i> Profile</span> </a>
                                <a class="media fs-14 p-2" href="pages/apps/email.html"> <span><i
                                            class="flaticon-mail mr-2"></i>
                                        Inbox</span> <span class="badge badge-pill badge-info">3</span> </a>
                                <a class="media fs-14 p-2" href="pages/prebuilt-pages/user-profile.html"> <span><i
                                            class="flaticon-gear mr-2"></i> Account Settings</span> </a>
                            </li>
                            <li class="dropdown-divider"></li>
                            <li class="dropdown-menu-footer">
                                <a class="media fs-14 p-2" href="pages/prebuilt-pages/lock-screen.html"> <span><i
                                            class="flaticon-security mr-2"></i> Lock</span> </a>
                            </li>
                            <li class="dropdown-menu-footer">
                                <a class="media fs-14 p-2" href="pages/prebuilt-pages/default-login.html"> <span><i
                                            class="flaticon-shut-down mr-2"></i> Logout</span> </a>
                            </li>
                        </ul>
                </li>
            </ul>






            <div class="ms-toggler ms-d-block-sm pr-0 ms-nav-toggler" data-toggle="slideDown"
                data-target="#ms-nav-options">
                <span class="ms-toggler-bar bg-white"></span>
                <span class="ms-toggler-bar bg-white"></span>
                <span class="ms-toggler-bar bg-white"></span>
            </div>
        </nav>
