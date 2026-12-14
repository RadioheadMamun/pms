<!doctype html>
<html class="no-js" lang="">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title')</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/login/css/fontawesome-all.min.css') }}">
    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/login/font/flaticon.css') }}">
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/normalize.css') }}">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/flaticon.css') }}">
    <!-- Full Calender CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/datepicker.min.css') }}">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
    <!-- Select 2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">
    <!-- Datatable CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.dataTables.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/css/buttons.dataTables.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/css/style1.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/login/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <!-- Modernize js -->
    <script src="{{ asset('assets/js/modernizr-3.6.0.min.js') }}"></script>
    <style>
        .dashboard-item-hover .dashboard-summery-one {
            transition: all .3s linear;
        }

        .dashboard-item-hover .dashboard-summery-one:hover {
            box-shadow: 1px 1px 10px -3px rgba(0, 0, 0, 0.75);
        }
        .new-added-form .form-group i {
            position: absolute;
            top: 56px;
            right: 34px;
            font-size: 15px;
            color: #000;
        }
    </style>
</head>

<body>
    <!-- Preloader Start Here -->
    <div id="preloader"></div>
    <!-- Preloader End Here -->
    <div id="wrapper" class="wrapper bg-ash">
        <!-- Header Menu Area Start Here -->
        <div class="navbar navbar-expand-md header-menu-one bg-light">
            <div class="nav-bar-header-one">
                <div class="header-logo">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="logo">
                    </a>
                </div>
                <div class="toggle-button sidebar-toggle">
                    <button type="button" class="item-link">
                        <span class="btn-icon-wrap">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                </div>
            </div>
            <div class="d-md-none mobile-nav-bar">
                <button class="navbar-toggler pulse-animation" type="button" data-toggle="collapse" data-target="#mobile-navbar" aria-expanded="false">
                    <i class="far fa-arrow-alt-circle-down"></i>
                </button>
                <button type="button" class="navbar-toggler sidebar-toggle-mobile">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <div class="header-main-menu collapse navbar-collapse" id="mobile-navbar">

                <h2>
                    <ul class="navbar-nav" style="color: black; padding-top: 15px;">Project Management System</ul>
                </h2>
                <ul class="navbar-nav">
                    <li class="navbar-item dropdown header-admin">
                        <a class="navbar-nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                            <div class="admin-title">
                                <h5 class="item-title">{{ Auth::user()->name }}</h5>
                                <span>
                                    
                                </span>
                            </div>
                            <div class="admin-img">
                                <img src="{{ asset('upload/users/' . Auth::user()->image) ?? 'N/A' }}" alt="{{ Auth::user()->name }}" style="height:40px;width:40px;">
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="item-header">
                                <h6 class="item-title">{{ Auth::user()->name }}</h6>
                            </div>
                            <div class="item-content">
                                <ul class="settings-list">
                                    <li><a href="{{ route('EditUser', Auth::user()->id) }}"><i class="flaticon-gear-loading"></i>Account Settings</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <a href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                                <span><i class="flaticon-turn-off"></i>Log Out</span>
                                            </a>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Header Menu Area End Here -->
        <!-- Page Area Start Here -->
        <div class="dashboard-page-one">
            <!-- Sidebar Area Start Here -->
            <div class="sidebar-main sidebar-menu-one sidebar-expand-md sidebar-color">
                <div class="mobile-sidebar-header d-md-none">
                    <div class="header-logo">
                        <a href="{{ route('dashboard') }}"><img src="{{ asset('assets/img/logo1.png') }}" alt="logo" style="height: 40px;"></a>
                    </div>
                </div>
                <div class="sidebar-menu-content">
                    <ul class="nav nav-sidebar-menu sidebar-toggle-view">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link"><i class="flaticon-dashboard"></i><span> Dashboard</span></a>
                        </li>

                        {{-- Project menu --}}
                        @canany(['projects.view', 'projects.view-assigned', 'projects.view-all', 'projects.create'])
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i class="flaticon-books"></i><span> Project</span></a>
                            <ul class="nav sub-group-menu">
                                @can('projects.view-all')
                                <li class="nav-item"><a href="{{ route('AllProjects') }}" class="nav-link"><i class="fas fa-city text-orange-peel"></i> All Project</a></li>
                                @endcan
                                @can('projects.view-assigned')
                                <li class="nav-item"><a href="{{ route('Projects') }}" class="nav-link"><i class="fas fa-city text-orange-peel"></i> Projects</a></li>
                                @endcan
                                @can('projects.create')
                                <li class="nav-item"><a href="{{ route('AddProject') }}" class="nav-link"><i class="fas fa-plus-circle text-orange"></i> Add Project</a></li>
                                @endcan
                                @can('projects.view')
                                <li class="nav-item"><a href="{{ route('OngoingProjects') }}" class="nav-link"><i class="far fa-file-alt text-dark-pastel-green"></i> Ongoing Project</a></li>
                                <li class="nav-item"><a href="{{ route('RunningProjects') }}" class="nav-link"><i class="fas fa-cogs text-blue"></i> Running Project</a></li>
                                <li class="nav-item"><a href="{{ route('ProgressProjects') }}" class="nav-link"><i class="fa fa-chart-line text-green"></i> Project Progress</a></li>
                                <li class="nav-item"><a href="{{ route('CompleteProjects') }}" class="nav-link"><i class="far fa-check-circle text-green"></i> Complete Project</a></li>
                                @endcan
                                @can('projects.manage-user-access')
                                <li class="nav-item"><a href="{{ route('ProjectPermission') }}" class="nav-link"><i class="fas fa-user-cog text-yellow"></i> Project Permission</a></li>
                                @endcan
                                @can('projects.trash')
                                <li class="nav-item"><a href="{{ route('TrashProjects') }}" class="nav-link"><i class="far fa-trash-alt text-red"></i> Trash Project</a></li>
                                @endcan
                            </ul>
                        </li>
                        @endcanany

                        {{-- Expenses menu --}}
                        @canany(['expenses.view', 'expenses.create', 'expense-categories.view', 'expense-categories.create'])
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i class="flaticon-money text-red"></i><span> Expense</span></a>
                            <ul class="nav sub-group-menu">
                                @can('expense-categories.view')
                                <li class="nav-item"><a href="{{ route('ExpensesCategory') }}" class="nav-link"><i class="far fa-money-bill-alt text-blue"></i> Expenses Category</a></li>
                                @endcan
                                @can('expenses.view')
                                <li class="nav-item"><a href="{{ route('AllExpenses') }}" class="nav-link"><i class="fas fa-list text-orange"></i> List Expenses</a></li>
                                @endcan
                                @can('expenses.create')
                                <li class="nav-item"><a href="{{ route('AddExpense') }}" class="nav-link"><i class="fas fa-cart-plus text-blue"></i> Add Project Expense</a></li>
                                @endcan
                                @can('expense-categories.trash')
                                <li class="nav-item"><a href="{{ route('TrashExpensesCategory') }}" class="nav-link"><i class="far fa-trash-alt text-red"></i> Trash Category</a></li>
                                @endcan
                                @can('expenses.trash')
                                <li class="nav-item"><a href="{{ route('TrashExpenses') }}" class="nav-link"><i class="far fa-trash-alt text-red"></i> Trash Project Expense</a></li>
                                @endcan
                            </ul>
                        </li>
                        @endcanany

                        {{-- Bill Collection menu --}}
                        @canany(['bill-collections.view', 'bill-collections.create'])
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i class="fas fa-file-invoice-dollar text-green"></i><span> Bill Collection</span></a>
                            <ul class="nav sub-group-menu">
                                @can('bill-collections.view')
                                <li class="nav-item"><a href="{{ route('AllBillCollections') }}" class="nav-link"><i class="far fa-money-bill-alt text-blue"></i> List Bill Collections</a></li>
                                @endcan
                                @can('bill-collections.create')
                                <li class="nav-item"><a href="{{ route('AddBillCollection') }}" class="nav-link"><i class="fas fa-plus-circle text-orange"></i> Add Bill Collection</a></li>
                                @endcan
                                @can('bill-collections.trash')
                                <li class="nav-item"><a href="{{ route('TrashBillCollections') }}" class="nav-link"><i class="far fa-trash-alt text-red"></i> Trash Bill Collections</a></li>
                                @endcan
                            </ul>
                        </li>
                        @endcanany

                        {{-- Settings menu --}}
                        @canany(['users.view', 'users.create', 'users.trash', 'roles.view'])
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i class="flaticon-settings"></i><span> Settings</span></a>
                            <ul class="nav sub-group-menu">
                                @canany(['users.view', 'users.create', 'users.trash'])
                                <li class="nav-item sidebar-nav-item">
                                    <a href="#" class="nav-link"><i class="fas fa-users text-warning"></i><span> User</span></a>
                                    <ul class="nav sub-group-menu">
                                        @can('users.view')
                                        <li class="nav-item"><a href="{{ route('AllUsers') }}" class="nav-link"><i class="fas fa-users text-warning"></i> All User</a></li>
                                        @endcan
                                        @can('users.create')
                                        <li class="nav-item"><a href="{{ route('AddUser') }}" class="nav-link"><i class="fas fa-user-plus text-warning"></i> Add User</a></li>
                                        @endcan
                                        @can('users.trash')
                                        <li class="nav-item"><a href="{{ route('TrashUsers') }}" class="nav-link"><i class="far fa-trash-alt text-red"></i> Trash User</a></li>
                                        @endcan
                                    </ul>
                                </li>
                                @endcanany
                                @role('Administrator')
                                <li class="nav-item"><a href="{{ route('RoleManager') }}" class="nav-link"><i class="fas fa-user-shield text-warning"></i> Role Management</a></li>
                                @endrole
                            </ul>
                        </li>
                        @endcanany
                    </ul>
                </div>
            </div>
            <!-- Sidebar Area End Here -->
            <div class="dashboard-content-one">
                @yield('content')
                <!-- Footer Area Start Here -->
                <footer class="footer-wrap-layout1">
                    <div class="copyright">© 2026 PMS · Team: Shawon &amp; Abdullah Al Mamun · Contact: shawonazadi10@gmail.com</div>
                </footer>
                <!-- Footer Area End Here -->
            </div>
        </div>
        <!-- Page Area End Here -->
    </div>
    <!-- jquery-->
    <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
    <!-- Plugins js -->
    <script src="{{ asset('assets/js/plugins.js') }}"></script>
    <!-- Popper js -->
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <!-- Bootstrap js -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!-- Counterup Js -->
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <!-- Moment Js -->
    <script src="{{ asset('assets/js/moment.min.js') }}"></script>
    <!-- Waypoints Js -->
    <script src="{{ asset('assets/js/jquery.waypoints.min.js') }}"></script>
    <!-- Scroll Up Js -->
    <script src="{{ asset('assets/js/jquery.scrollUp.min.js') }}"></script>
    <!-- Full Calender Js -->
    <script src="{{ asset('assets/js/datepicker.min.js') }}"></script>
    <!-- Select 2 Js -->
    <script src="{{ asset('assets/js/select2.min.js') }}"></script>
    <!-- Data Table Js -->
    <script src="{{ asset('assets/js/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/js/dataTables.bootstrap4.min.js') }}"></script>
    <!-- Imagesloaded js -->
    <script src="{{ asset('assets/login/js/imagesloaded.pkgd.min.js') }}"></script>
    <!-- Custom Js -->
    <script src="{{ asset('assets/login/js/main.js') }}"></script>
    <!-- Custom Js -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/front.js')}}"></script>

    <!-- export Scripts -->
    <script>
        // Store the user's table page-size preference in a non-sensitive cookie.
        function getCookie(name) {
            const prefix = name + '=';
            const cookie = document.cookie.split('; ').find(row => row.startsWith(prefix));
            return cookie ? decodeURIComponent(cookie.substring(prefix.length)) : null;
        }

        function setCookie(name, value, days) {
            const expires = new Date(Date.now() + days * 24 * 60 * 60 * 1000).toUTCString();
            document.cookie = name + '=' + encodeURIComponent(value)
                + '; expires=' + expires
                + '; path=/; SameSite=Lax'
                + (window.location.protocol === 'https:' ? '; Secure' : '');
        }

        $(document).ready(function(){
            const allowedPageLengths = [10, 25, 50, 100, -1];
            const savedPageLength = parseInt(getCookie('pms_table_page_length'), 10);
            const initialPageLength = allowedPageLengths.includes(savedPageLength) ? savedPageLength : 25;

            const table = $('#example').DataTable({
                pageLength: initialPageLength,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [
                    {extend: 'copy'},
                    {extend: 'csv'},
                    {extend: 'excel', title: 'ExampleFile'},
                    {extend: 'pdf', title: 'ExampleFile'},

                    {extend: 'print',
                        customize: function (win){
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');

                            $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');
                        }
                    }
                ]
            });

            // Save the selected number of rows for 30 days.
            $('#example').on('length.dt', function (event, settings, length) {
                if (allowedPageLengths.includes(length)) {
                    setCookie('pms_table_page_length', length, 30);
                }
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            $(".alert").fadeOut(5000);
        });
    </script>

    <script type="text/javascript">
        (function(){
            $('.from-prevent-multiple-submits').on('submit', function(){
                $('.from-prevent-multiple-submits').attr('disabled','true');
            })
        })();
    </script>

    <script type="text/javascript">
        function printDiv(divName){
            $('#header').show();
            $('#thwprint').hide();
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>

    <script>
        $('a').click(function () {
            if ($(this).hasClass('pressed')) {
                event.preventDefault();
            } else {
                $(this).addClass('pressed');
            }
        });
    </script>

    <script>
        // document.getElementById('today').value = new Date().toISOString().substring(0, 10);
        // $(document).ready( function() {
        //     $('#datePicker').val(toDateInputValue(new Date()));
        // });​

        $(document).ready(function(){
            $(".nav-tabs input").click(function(){
                $(this).tab('show');
            });
        });
    </script>

</body>

</html>
