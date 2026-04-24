<!--
=========================================================
* Quantum EMS - Luxury Edition
* Workforce Management System
=========================================================
-->
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
    <meta name="author" content="Quantum Management Solutions">
    <title>
        @yield('title')
    </title>
    <!-- Favicon -->
    <link rel="icon" href="{{ URL::to('../assets/img/brand/favicon.png') }}" type="image/png">
    <!-- Fonts -->
    <link rel="stylesheet" href="{{ URL::to('https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700') }}">
    <!-- Icons -->
    <link rel="stylesheet" href="{{ URL::to('../assets/vendor/nucleo/css/nucleo.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ URL::to('../assets/vendor/@fortawesome/fontawesome-free/css/all.min.css') }}" type="text/css">
    <!-- Added CSS -->
    <link rel="stylesheet" href="{{ URL::to('../assets/vendor/select2/dist/css/select2.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ URL::to('../assets/vendor/sweetalert2/dist/sweetalert2.min.css') }}" type="text/css">
    <!-- Datatable CSS -->
    <link rel="stylesheet" href="{{ URL::to('../assets/vendor/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ URL::to('../assets/vendor/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ URL::to('../assets/vendor/datatables.net-select-bs4/css/select.bootstrap4.min.css') }}" type="text/css">
    <!-- Custom Luxury Branding CSS -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap');

        :root {
            --primary: #d4af37; /* Luxury Gold */
            --primary-dark: #b8860b;
            --black: #050505;
            --charcoal: #111111;
            --gold-glow: rgba(212, 175, 55, 0.2);
        }

        body {
            font-family: 'Outfit', sans-serif !important;
            background-color: var(--black) !important;
            color: #e0e0e0 !important;
        }

        .bg-primary { background-color: var(--primary) !important; }
        .btn-primary { 
            background-color: var(--primary) !important; 
            border-color: var(--primary) !important; 
            color: #000 !important;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-primary:hover {
            background-color: var(--primary-dark) !important;
            box-shadow: 0 0 15px var(--gold-glow);
        }
        .text-primary { color: var(--primary) !important; }

        /* Sidenav Luxury Styling */
        .sidenav {
            background-color: var(--black) !important;
            border-right: 1px solid var(--primary) !important;
        }
        .sidenav-header { background-color: var(--black) !important; }
        .navbar-vertical .navbar-nav .nav-link {
            color: #aaa !important;
            font-weight: 400;
        }
        .navbar-vertical .navbar-nav .nav-link i { color: #888 !important; }
        .navbar-vertical .navbar-nav .nav-link.active {
            color: var(--primary) !important;
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.1) 0%, transparent 100%);
        }
        .navbar-vertical .navbar-nav .nav-link.active i { color: var(--primary) !important; }

        /* Navbar & Content */
        .navbar-top.bg-primary { 
            background-color: var(--black) !important; 
            border-bottom: 1px solid #222 !important;
        }
        .card {
            background-color: var(--charcoal) !important;
            border: 1px solid #222 !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5) !important;
        }
        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid #222 !important;
        }
        .card-header h3, .card-header h6 {
            color: var(--primary) !important;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Tables */
        .table { color: #ccc !important; }
        .table thead th {
            background-color: #1a1a1a !important;
            color: var(--primary) !important;
            border-bottom: 1px solid var(--primary) !important;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }
        .table td { border-top: 1px solid #222 !important; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--black); }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

        /* Footer */
        .footer .copyright, .footer .nav-link { color: #666 !important; }
        .footer a:hover { color: var(--primary) !important; }
    </style>
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ URL::to('../assets/css/quantum.css?v=1.2.0') }}" type="text/css">
</head>

<body>

    <!-- Sidenav -->
    <nav class="sidenav navbar navbar-vertical  fixed-left  navbar-expand-xs navbar-light bg-white" id="sidenav-main">
        <div class="scrollbar-inner">
            <!-- Brand -->
            <div class="sidenav-header d-flex align-items-center">
                <a class="navbar-brand" href="{{ route('admin.profile.show' , ['user' => Auth::user() -> id ])}}">
                    <img src="{{ URL::to('../assets/img/brand/logo.png') }}" class="navbar-brand-img" alt="Quantum EMS Logo" style="max-height: 40px;">
                </a>
                <div class=" ml-auto ">
                    <!-- Sidenav toggler -->
                    <div class="sidenav-toggler d-none d-xl-block" data-action="sidenav-unpin" data-target="#sidenav-main">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="navbar-inner">
                <!-- Collapse -->
                <div class="collapse navbar-collapse" id="sidenav-collapse-main">
                    <!-- Nav items -->
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.html">
                                <i class="ni ni-tv-2 text-primary"></i>
                                <span class="nav-link-text">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ 'profile/'.Auth::user()->id == request()->path() ? 'active' : ''}}" href="{{ route('admin.profile.show' , ['user' => Auth::user() -> id ])}}">
                                <i class="ni ni-single-02 text-yellow"></i>
                                <span class="nav-link-text">Profile</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ 'leave/create' == request()->path() ? 'active' : ''}}" href="{{ route('admin.leave.create')}}">
                                <i class="ni ni-pin-3 text-primary"></i>
                                <span class="nav-link-text">Apply</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ 'leaves/'.Auth::user()->id == request()->path() ? 'active' : ''}}" href="/leaves/{{Auth::user()->id}}">
                                <i class="ni ni-planet text-orange"></i>
                                <span class="nav-link-text">Requests</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ 'leaves/'.Auth::user()->id == request()->path() ? 'active' : ''}}" href="/leave/{{Auth::user()->id}}">
                                <i class="ni ni-key-25 text-info"></i>
                                <span class="nav-link-text">Approval</span>
                            </a>
                        </li>

                        @can('view-users')
                        <li class="nav-item">
                            <a class="nav-link {{ 'leave-types' == request()->path() ? 'active' : ''}}" href="/leave-types">
                                <i class="ni ni-bullet-list-67 text-default"></i>
                                <span class="nav-link-text">Leave Types</span>
                            </a>
                        </li>
                        @endcan

                        <li class="nav-item">
                            <a class="nav-link" href="register.html">
                                <i class="ni ni-circle-08 text-pink"></i>
                                <span class="nav-link-text">Register</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ 'employeesNew' == request()->path() ? 'active' : ''}}" href="/employeesNew">
                                <i class="ni ni-single-02 text-yellow"></i>
                                <i class="ni ni-single-02 text-yellow"></i>
                                <span class="nav-link-text">Employees NEW</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ 'employees' == request()->path() ? 'active' : ''}}" href="/employees">
                                <i class="ni ni-single-02 text-yellow"></i>
                                <i class="ni ni-single-02 text-yellow"></i>
                                <span class="nav-link-text">Employees</span>
                            </a>
                        </li>
                    </ul>
                    <!-- Divider -->
                    <hr class="my-3">
                    <!-- Sidebar Documentation Links Removed -->
                </div>
            </div>
        </div>
    </nav>


    <!-- Main content -->
    <div class="main-content" id="panel">
        <!-- Topnav -->
        <nav class="navbar navbar-top navbar-expand navbar-dark bg-primary border-bottom">
            <div class="container-fluid">
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Search form -->
                    <form class="navbar-search navbar-search-light form-inline mr-sm-3" id="navbar-search-main">
                        <div class="form-group mb-0">
                            <div class="input-group input-group-alternative input-group-merge">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                                <input class="form-control" placeholder="Search" type="text">
                            </div>
                        </div>
                        <button type="button" class="close" data-action="search-close" data-target="#navbar-search-main" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </form>
                    <!-- Navbar links -->
                    <ul class="navbar-nav align-items-center  ml-md-auto ">
                        <li class="nav-item d-xl-none">
                            <!-- Sidenav toggler -->
                            <div class="pr-3 sidenav-toggler sidenav-toggler-dark" data-action="sidenav-pin" data-target="#sidenav-main">
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item d-sm-none">
                            <a class="nav-link" href="#" data-action="search-show" data-target="#navbar-search-main">
                                <i class="ni ni-zoom-split-in"></i>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ni ni-bell-55"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-xl  dropdown-menu-right  py-0 overflow-hidden">
                                <!-- Dropdown header -->
                                <div class="px-3 py-3">
                                    <h6 class="text-sm text-muted m-0">You have <strong class="text-primary">13</strong> notifications.</h6>
                                </div>
                                <!-- List group -->
                                <div class="list-group list-group-flush">
                                    <a href="#!" class="list-group-item list-group-item-action">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <!-- Avatar -->
                                                <img alt="Image placeholder" src="{{ URL::to('../assets/img/theme/team-1.jpg' ) }}" class="avatar rounded-circle">
                                            </div>
                                            <div class="col ml--2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h4 class="mb-0 text-sm">John Snow</h4>
                                                    </div>
                                                    <div class="text-right text-muted">
                                                        <small>2 hrs ago</small>
                                                    </div>
                                                </div>
                                                <p class="text-sm mb-0">Let's meet at Starbucks at 11:30. Wdyt?</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#!" class="list-group-item list-group-item-action">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <!-- Avatar -->
                                                <img alt="Image placeholder" src="{{ URL::to('../assets/img/theme/team-2.jpg' ) }}" class="avatar rounded-circle">
                                            </div>
                                            <div class="col ml--2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h4 class="mb-0 text-sm">John Snow</h4>
                                                    </div>
                                                    <div class="text-right text-muted">
                                                        <small>3 hrs ago</small>
                                                    </div>
                                                </div>
                                                <p class="text-sm mb-0">A new update is available for QuantumEMS.</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#!" class="list-group-item list-group-item-action">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <!-- Avatar -->
                                                <img alt="Image placeholder" src="{{ URL::to('../assets/img/theme/team-3.jpg' ) }}" class="avatar rounded-circle">
                                            </div>
                                            <div class="col ml--2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h4 class="mb-0 text-sm">John Snow</h4>
                                                    </div>
                                                    <div class="text-right text-muted">
                                                        <small>5 hrs ago</small>
                                                    </div>
                                                </div>
                                                <p class="text-sm mb-0">Your posts have been liked a lot.</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#!" class="list-group-item list-group-item-action">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <!-- Avatar -->
                                                <img alt="Image placeholder" src="{{ URL::to('../assets/img/theme/team-4.jpg' ) }}" class="avatar rounded-circle">
                                            </div>
                                            <div class="col ml--2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h4 class="mb-0 text-sm">John Snow</h4>
                                                    </div>
                                                    <div class="text-right text-muted">
                                                        <small>2 hrs ago</small>
                                                    </div>
                                                </div>
                                                <p class="text-sm mb-0">Let's meet at Starbucks at 11:30. Wdyt?</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#!" class="list-group-item list-group-item-action">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <!-- Avatar -->
                                                <img alt="Image placeholder" src="{{ URL::to('../assets/img/theme/team-5.jpg' ) }}" class="avatar rounded-circle">
                                            </div>
                                            <div class="col ml--2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h4 class="mb-0 text-sm">John Snow</h4>
                                                    </div>
                                                    <div class="text-right text-muted">
                                                        <small>3 hrs ago</small>
                                                    </div>
                                                </div>
                                                <p class="text-sm mb-0">A new update is available for QuantumEMS.</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <!-- View all -->
                                <a href="#!" class="dropdown-item text-center text-primary font-weight-bold py-3">View all</a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ni ni-ungroup"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-dark bg-default  dropdown-menu-right ">
                                <div class="row shortcuts px-4">
                                    <a href="#!" class="col-4 shortcut-item">
                                        <span class="shortcut-media avatar rounded-circle bg-gradient-red">
                                            <i class="ni ni-calendar-grid-58"></i>
                                        </span>
                                        <small>Calendar</small>
                                    </a>
                                    <a href="#!" class="col-4 shortcut-item">
                                        <span class="shortcut-media avatar rounded-circle bg-gradient-orange">
                                            <i class="ni ni-email-83"></i>
                                        </span>
                                        <small>Email</small>
                                    </a>
                                    <a href="#!" class="col-4 shortcut-item">
                                        <span class="shortcut-media avatar rounded-circle bg-gradient-info">
                                            <i class="ni ni-credit-card"></i>
                                        </span>
                                        <small>Payments</small>
                                    </a>
                                    <a href="#!" class="col-4 shortcut-item">
                                        <span class="shortcut-media avatar rounded-circle bg-gradient-green">
                                            <i class="ni ni-books"></i>
                                        </span>
                                        <small>Reports</small>
                                    </a>
                                    <a href="#!" class="col-4 shortcut-item">
                                        <span class="shortcut-media avatar rounded-circle bg-gradient-purple">
                                            <i class="ni ni-pin-3"></i>
                                        </span>
                                        <small>Maps</small>
                                    </a>
                                    <a href="#!" class="col-4 shortcut-item">
                                        <span class="shortcut-media avatar rounded-circle bg-gradient-yellow">
                                            <i class="ni ni-basket"></i>
                                        </span>
                                        <small>Shop</small>
                                    </a>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <ul class="navbar-nav align-items-center  ml-auto ml-md-0 ">
                        <li class="nav-item dropdown">
                            <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="media align-items-center">
                                    <span class="avatar avatar-sm rounded-circle">
                                        <img alt="Image placeholder" src="{{ URL::to('../assets/img/theme/team-4.jpg' ) }}">
                                    </span>
                                    <div class="media-body  ml-2  d-none d-lg-block">
                                        <!--<span class="mb-0 text-sm  font-weight-bold">John Snow</span> -->
                                        {{ Auth::user()->first_name }} {{ Auth::user()->last_name }} <span class=" caret "></span>
                                    </div>
                                </div>
                            </a>
                            <div class=" dropdown-menu dropdown-menu-right ">
                                <div class=" dropdown-header noti-title">
                                    <h6 class="text-overflow m-0">Welcome!</h6>
                                </div>
                                <a href="#!" class="dropdown-item">
                                    <i class="ni ni-single-02"></i>
                                    <span>My profile</span>
                                </a>
                                <a href="#!" class="dropdown-item">
                                    <i class="ni ni-settings-gear-65"></i>
                                    <span>Settings</span>
                                </a>
                                <a href="#!" class="dropdown-item">
                                    <i class="ni ni-calendar-grid-58"></i>
                                    <span>Activity</span>
                                </a>
                                <a href="#!" class="dropdown-item">
                                    <i class="ni ni-support-16"></i>
                                    <span>Support</span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    <i class="ni ni-user-run"></i>
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>


        <!-- Header -->
        <!-- Header -->
        @yield('header')


        <!-- Page content -->
        <div class="container-fluid mt--6">

            @yield('content')

            <!-- Footer -->
            <footer class="footer pt-0">
                <div class="row align-items-center justify-content-lg-between">
                    <div class="col-lg-6">
                        <div class="copyright text-center  text-lg-left  text-muted">
                            &copy; {{ date('Y') }} <a href="#" class="font-weight-bold ml-1" target="_blank">Quantum Management Solutions</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                            <li class="nav-item">
                                <a href="#" class="nav-link" target="_blank">Quantum Management</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link" target="_blank">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link" target="_blank">Blog</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link" target="_blank">License</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </footer>


        </div>

    </div>
    <!-- Core Scripts -->
    <!-- Core -->
    <script src="{{ URL::to('../assets/vendor/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/js-cookie/js.cookie.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <!-- Added JS -->
    <script src="{{ URL::to('../assets/vendor/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/list.js/dist/list.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <!-- Added JS -->
    <script src="{{ URL::to('../assets/vendor/moment.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/bootstrap-datetimepicker.js') }}"></script>
    <!-- Datatable JS -->
    <script src="{{ URL::to('../assets/vendor/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/datatables.net-buttons/js/buttons.flash.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ URL::to('../assets/vendor/datatables.net-select/js/dataTables.select.min.js') }}"></script>
    <!-- Core JS -->
    <script src="{{ URL::to('../assets/js/quantum.js?v=1.2.0') }}"> </script>

    @yield('scripts')

</body>

</html>