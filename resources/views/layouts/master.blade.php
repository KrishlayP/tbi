<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Rahul Tiwari Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, management, minimal, modern, accounts, invoice, html5, responsive, CRM, Projects">
    <meta name="author" content="Rahul Tiwari Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>SIIC Incubation Portal - Dashboard</title>
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ URL::to('assets/img/siic-compact-logo.jpg') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ URL::to('assets/css/bootstrap.min.css') }}">
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ URL::to('assets/css/font-awesome.min.css') }}">
    <!-- Lineawesome CSS -->
    <link rel="stylesheet" href="{{ URL::to('assets/css/line-awesome.min.css') }}">
    <!-- Datatable CSS -->
    <link rel="stylesheet" href="{{ URL::to('assets/css/dataTables.bootstrap4.min.css') }}">
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ URL::to('assets/css/select2.min.css') }}">
    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ URL::to('assets/css/bootstrap-datetimepicker.min.css') }}">
    <!-- Chart CSS -->
    <link rel="stylesheet" href="{{ URL::to('assets/plugins/morris/morris.css') }}">

    <link rel="stylesheet" href="{{ URL::to('assets/plugins/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ URL::to('assets/plugins/icons/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ URL::to('assets/plugins/simple-calendar/simple-calendar.css') }}">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ URL::to('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/siic-portal-theme.css') }}?v={{ filemtime(public_path('assets/css/siic-portal-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/siic-dashboard-shell.css') }}?v={{ filemtime(public_path('assets/css/siic-dashboard-shell.css')) }}">

    {{-- message toastr --}}
    <link rel="stylesheet" href="{{ URL::to('assets/css/toastr.min.css') }}">
    <script src="{{ URL::to('assets/js/toastr_jquery.min.js') }}"></script>
    <script src="{{ URL::to('assets/js/toastr.min.js') }}"></script>
    <!-- <script>
        // To set default avatar on error (if not able to load required image)
        function setDefaultAvatar() {
            var img = document.getElementById('userAvatar');
            var img2 = document.getElementById('userAvatar2');

            img.onerror = null; // Prevent infinite loop if the default image also fails to load
            img2.onerror = null;

            // Update the image sources to the path of your default image in storage
            img.src = "{{ asset('assets/images/default-entity.png') }}";
            img2.src = "{{ asset('assets/images/default-entity.png') }}";
        }
    </script> -->
<meta name="csrf-token" content="{{ csrf_token() }}">

</head>

<body class="siic-portal-shell">
    @yield('style')
    <style>
        .invalid-feedback {
            font-size: 14px;
        }

        .error {
            color: red;
        }
    </style>
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Loader -->
        <div id="loader-wrapper">
            <div id="loader">
                <div class="loader-ellips">
                    <span class="loader-ellips__dot"></span>
                    <span class="loader-ellips__dot"></span>
                    <span class="loader-ellips__dot"></span>
                    <span class="loader-ellips__dot"></span>
                </div>
            </div>
        </div>
        <script>
            (function () {
                var loaderDismissed = false;

                function dismissPageLoader() {
                    if (loaderDismissed) return;

                    var wrapper = document.getElementById('loader-wrapper');
                    if (!wrapper) return;

                    loaderDismissed = true;
                    wrapper.style.pointerEvents = 'none';
                    wrapper.style.opacity = '0';
                    wrapper.setAttribute('aria-hidden', 'true');

                    window.setTimeout(function () {
                        wrapper.style.display = 'none';
                    }, 350);
                }

                document.addEventListener('DOMContentLoaded', dismissPageLoader, { once: true });
                window.addEventListener('load', dismissPageLoader, { once: true });

                // Do not leave the page blocked if a third-party image/script hangs.
                window.setTimeout(dismissPageLoader, 8000);
            })();
        </script>
        <!-- /Loader -->

        <!-- Header -->
        <div class="header legacy-header">
            <!-- Logo -->
            <div class="header-left">
                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ URL::to('assets/img/siic-logo-header.png') }}" alt="SIIC IIT Kanpur">
                </a>
            </div>


            <!-- /Logo -->
            <a id="legacy_toggle_btn" href="javascript:void(0);">
                <span class="bar-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </a>
            <!-- Header Title -->
            <div class="page-title-box">
                <h3>Incubation Portal</h3>
            </div>
            <!-- /Header Title -->
            <a id="legacy_mobile_btn" class="mobile_btn" href="#sidebar"><i class="fa fa-bars"></i></a>
            <!-- Header Menu -->
            <ul class="nav user-menu">
                {{-- <li class="nav-item siic-notification">
                    <a class="nav-link" href="javascript:void(0)" aria-label="Notifications">
                        <i class="fa fa-bell-o" aria-hidden="true"></i>
                        <span class="notification-dot"></span>
                    </a>
                </li> --}}
                <li class="nav-item siic-date-pill">
                    <span><i class="fa fa-calendar-o" aria-hidden="true"></i>{{ now()->format('D, d M Y') }}</span>
                </li>
                <!-- Search -->
                <li class="nav-item">
                    <div class="top-nav-search">
                        <a href="javascript:void(0);" class="responsive-search"> <i class="fa fa-search"></i> </a>
                        {{-- <form action="search.html">
                            <input class="form-control" type="text" placeholder="Search here">
                            <button class="btn" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </form> --}}
                    </div>
                </li>
                <!-- /Search -->

                <!-- Flag -->
                <li class="nav-item dropdown has-arrow flag-nav">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button">
                        <img src="{{ URL::to('assets/img/flags/in.png') }}" alt="" height="20"> <span>India</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="javascript:void(0);" class="dropdown-item">
                            <img src="{{ URL::to('assets/img/flags/in.png') }}" alt="" height="16"> India </a>
                        {{-- <a href="javascript:void(0);" class="dropdown-item">
                            <img src="{{ URL::to('assets/img/flags/us.png') }}" alt="" height="16"> USA </a> --}}
                    </div>
                </li>
                <!-- /Flag -->

                <!-- Notifications -->
                <li class="nav-item dropdown">
                    {{-- <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                        <i class="fa fa-bell-o"></i>
                        <span class="badge badge-pill">3</span>
                    </a> --}}
                    <div class="dropdown-menu notifications">
                        <div class="topnav-dropdown-header">
                            <span class="notification-title">Notifications</span>
                            <a href="javascript:void(0)" class="clear-noti"> Clear All </a>
                        </div>
                        <div class="noti-content">
                            <ul class="notification-list">
                                <li class="notification-message">
                                    <a href="activities.html">
                                        <div class="media">
                                            <span class="avatar">
                                                <img alt="" src="{{ URL::to('/assets/images/'.$authUser->avatar) }}">
                                            </span>
                                            <div class="media-body">
                                                <p class="noti-details"><span class="noti-title">Rahul Tiwari</span> added
                                                    new task <span class="noti-title">Incubatees appointment booking</span>
                                                </p>
                                                <p class="noti-time"><span class="notification-time">4 mins ago</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="notification-message">
                                    <a href="activities.html">
                                        <div class="media">
                                            <span class="avatar">
                                                <img alt="" src="{{ URL::to('/assets/images/'.$authUser->avatar) }}">
                                            </span>
                                            <div class="media-body">
                                                <p class="noti-details"><span class="noti-title">Sandeep Singh</span>
                                                    changed the task name <span class="noti-title">Appointment booking
                                                        with payment gateway</span></p>
                                                <p class="noti-time"><span class="notification-time">6 mins ago</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="notification-message">
                                    <a href="activities.html">
                                        <div class="media">
                                            <span class="avatar">
                                                <img alt="" src="{{ URL::to('/assets/images/'.$authUser->avatar) }}">
                                            </span>
                                            <div class="media-body">
                                                <p class="noti-details"><span class="noti-title">Rahul Tiwari</span>
                                                    added <span class="noti-title">Prashant</span> and <span class="noti-title">Sandeep</span> to project <span class="noti-title">Mentor available module</span></p>
                                                <p class="noti-time"><span class="notification-time">8 mins ago</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="notification-message">
                                    <a href="activities.html">
                                        <div class="media">
                                            <span class="avatar">
                                                <img alt="" src="{{ URL::to('/assets/images/'.$authUser->avatar) }}">
                                            </span>
                                            <div class="media-body">
                                                <p class="noti-details"><span class="noti-title">Rahul Tiwari</span>
                                                    completed task <span class="noti-title">Patient and Doctor video
                                                        conferencing</span></p>
                                                <p class="noti-time"><span class="notification-time">12 mins ago</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="notification-message">
                                    <a href="activities.html">
                                        <div class="media">
                                            <span class="avatar">
                                                <img alt="" src="{{ URL::to('/assets/images/'.$authUser->avatar) }}">
                                            </span>
                                            <div class="media-body">
                                                <p class="noti-details"><span class="noti-title">Rahul Tiwari</span>
                                                    added new task <span class="noti-title">Private chat module</span>
                                                </p>
                                                <p class="noti-time"><span class="notification-time">2 days ago</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="topnav-dropdown-footer"> <a href="activities.html">View all Notifications</a> </div>
                    </div>
                </li>
                <!-- /Notifications -->

                <!-- Message Notifications -->
                <li class="nav-item dropdown">
                    {{-- <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                        <i class="fa fa-comment-o"></i> <span class="badge badge-pill">8</span>
                    </a> --}}
                    <div class="dropdown-menu notifications">
                        <div class="topnav-dropdown-header">
                            <span class="notification-title">Messages</span>
                            <a href="javascript:void(0)" class="clear-noti"> Clear All </a>
                        </div>
                        <div class="noti-content">
                            <ul class="notification-list">
                                <li class="notification-message">
                                    <a href="chat.html">
                                        <div class="list-item">
                                            <div class="list-left">
                                                <span class="avatar">
                                                    <img alt="" src="{{ URL::to('/assets/images/'.$authUser->avatar) }}">
                                                </span>
                                            </div>
                                            <div class="list-body">
                                                <span class="message-author">Rahul Tiwari </span>
                                                <span class="message-time">12:28 AM</span>
                                                <div class="clearfix"></div>
                                                <span class="message-content">Message content</span>
                                            </div>
                                        </div>
                                    </a>
                                </li>

                                <li class="notification-message">
                                    <a href="chat.html">
                                        <div class="list-item">
                                            <div class="list-left">
                                                <span class="avatar">
                                                    <img alt="" src="{{ URL::to('/assets/images/'.$authUser->avatar) }}">
                                                </span>
                                            </div>
                                            <div class="list-body">
                                                <span class="message-author"> Rahul Tiwari </span>
                                                <span class="message-time">27 Feb</span>
                                                <div class="clearfix"></div>
                                                <span class="message-content">Message content</span>

                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="topnav-dropdown-footer"> <a href="chat.html">View all Messages</a> </div>
                    </div>
                </li>
                <!-- /Message Notifications -->
                <li class="nav-item dropdown has-arrow main-drop">
                    <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                        <span class="user-img">
                       
      
      
                            <img onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'" src="{{ route('images.show', ['filename' => $authUser->avatar]) }}" alt="{{ $authUser->name }}">
                            <span class="status online"></span>
                        </span>
                        <span>{{ Session::get('name') }}</span>
                    </a>
                    <div class="dropdown-menu">
                        @can('admin-access')
                        <a class="dropdown-item" href="{{ route('profile_user') }}">My Profile</a>
                        @endcan
                        @unless($authUser->role_name == 'Admin')
                        <a class="dropdown-item" href="{{ route('change/password') }}">Change Password</a>
                        @endunless
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item" id="logoutBtn" type="submit">Logout</button>
                        </form>
                    </div>
                </li>

            </ul>
            <!-- /Header Menu -->

            <!-- Mobile Menu -->
            <div class="dropdown mobile-user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    @can('admin-access')
                    <a class="dropdown-item" href="{{ route('profile_user') }}">My Profile</a>

                    @endcan
                    @unless($authUser->role_name == 'Admin')
                    <a class="dropdown-item" href="{{ route('change/password') }}">Change Password</a>
                    @endunless
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit">Logout</button>
                    </form>

                </div>
            </div>
            <!-- /Mobile Menu -->

        </div>
        <!-- /Header -->
        <header class="header siic-app-header">
            <div class="header-left">
                <a href="{{ route('home') }}" class="logo" aria-label="SIIC IIT Kanpur dashboard">
                    <img class="siic-logo-full" src="{{ URL::to('assets/img/siic-logo-header.png') }}" alt="SIIC IIT Kanpur">
                    <img class="siic-logo-compact" src="{{ URL::to('assets/img/siic-compact-logo.jpg') }}" alt="" aria-hidden="true">
                </a>
            </div>
            <button id="toggle_btn" class="siic-sidebar-toggle" type="button" aria-label="Collapse sidebar"><i class="la la-angle-left"></i></button>
            <a id="mobile_btn" class="mobile_btn" href="#sidebar" aria-label="Open navigation"><i class="fa fa-bars"></i></a>
            <div class="siic-header-spacer"></div>
            <nav class="siic-header-actions" aria-label="Account navigation">
                <div class="siic-date-pill"><span><i class="fa fa-calendar-o"></i>{{ now()->format('D, d M Y') }}</span></div>
                <div class="dropdown siic-account-menu">
                    @can('admin-access')
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="siic-account-avatar"><img onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'" src="{{ route('images.show', ['filename' => $authUser->avatar]) }}" alt="{{ $authUser->name }}"></span>
                        <span class="siic-account-copy"><strong>{{ Session::get('name') }}</strong><small>{{ $authUser->role_name ?? 'User' }}</small></span>
                        <i class="la la-angle-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="{{ route('profile_user') }}"><i class="la la-user"></i> My Profile</a>
                    </div>
                    @else
                    <!-- <div class="siic-account-identity">
                        <span class="siic-account-avatar"></span>
                        <span class="siic-account-copy"><strong>{{ Session::get('name') }}</strong><small>{{ $authUser->role_name ?? 'User' }}</small></span>
                    </div> -->
                    @endcan
                </div>
            </nav>
        </header>
        <!-- Sidebar -->
        @include('sidebar.sidebar')
        <!-- /Sidebar -->
        <!-- Page Wrapper -->
        @yield('content')
        <!-- /Page Wrapper -->
    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="{{ URL::to('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/siic-portal.js') }}?v={{ filemtime(public_path('assets/js/siic-portal.js')) }}"></script>
    <!-- Bootstrap Core JS -->
    <script src="{{ URL::to('assets/js/popper.min.js') }}"></script>
    <script src="{{ URL::to('assets/js/bootstrap.min.js') }}"></script>
    <!-- Chart JS -->
    <script src="{{ URL::to('assets/plugins/morris/morris.min.js') }}"></script>
    <script src="{{ URL::to('assets/plugins/raphael/raphael.min.js') }}"></script>
    <script src="{{ URL::to('assets/js/chart.js') }}"></script>
    <script src="{{ URL::to('assets/js/Chart.min.js') }}"></script>
    <script src="{{ URL::to('assets/js/line-chart.js') }}"></script>
    <script src="{{ URL::to('assets/plugins/simple-calendar/jquery.simple-calendar.js') }}"></script>
    <script src="{{ URL::to('assets/js/calander.js') }}"></script>
    <script src="{{ URL::to('assets/js/circle-progress.min.js') }}"></script>
    <!-- Slimscroll JS -->
    <script src="{{ URL::to('assets/js/jquery.slimscroll.min.js') }}"></script>
    <!-- Select2 JS -->
    <script src="{{ URL::to('assets/js/select2.min.js') }}"></script>
    <!-- Datetimepicker JS -->
    <script src="{{ URL::to('assets/js/moment.min.js') }}"></script>
    <script src="{{ URL::to('assets/js/bootstrap-datetimepicker.min.js') }}"></script>
    <!-- Datatable JS -->
    <script src="{{ URL::to('assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::to('assets/js/dataTables.bootstrap4.min.js') }}"></script>

    <script src="{{ URL::to('assets/export/cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::to('assets/export/cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js') }}"></script>

    <script src="{{ URL::to('assets/export/cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js') }}"></script>

    <script src="{{ URL::to('assets/export/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js') }}"></script>

    <script src="{{ URL::to('assets/export/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js') }}"></script>

    <script src="{{ URL::to('assets/export/cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::to('assets/export/cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js') }}"></script>


    <!-- Multiselect JS -->
    <script src="{{ URL::to('assets/js/multiselect.min.js') }}"></script>
    <!-- validation-->
    <script src="{{ URL::to('assets/js/jquery.validate.js') }}"></script>
    <!-- Custom JS -->
    <script src="{{ URL::to('assets/js/app.js') }}"></script>
    <script src="{{ URL::to('assets/js/sweet.js') }}"></script>


    @yield('script')
</body>

</html>
