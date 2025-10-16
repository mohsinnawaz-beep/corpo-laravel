<style>
        /* Custom New NavBar */

        .corporate-logo,
        .navbar {
            z-index: 3;
            border-radius: 0 0 10px 30px;
        }
        .corporate-logo {
            background: #000;
        }

        .corporate-navbar::after {
            background: #0BB783 !important;
            top: 0;
        }
        .new-nav::after {
            content: "";
            height: 100%;
            width: 135%;
            background: #000000;
            box-shadow: 30px 15px 35px 5px rgba(40, 81, 67, 0.5);
            position: absolute;
            left: 50px;
            z-index: 2;
        }
        .corporate-navbar .nav-item {
            color: #fff !important;
            background: transparent;
            border-radius: 3px 3px 18px 3px;
            padding-left: 15px;
            padding-right: 15px;
        }

        .corporate-navbar .nav-item:hover {
            background: #000000;
            color: #fff !important;
            border-radius: 3px 3px 18px 3px;
        }

        .corporate-navbar .nav-item.active {
            color: #fff !important;
            background: #000;
            border-radius: 3px 3px 18px 3px;
            padding-left: 15px;
            padding-right: 15px;
        }

        .corporate-navbar .nav-item.active a {
            color: #fff !important;
        }

        .new-nav .nav-link {
            padding: 0.3rem 1rem;
        }

        .btn-hover-text-dark.nav-item:hover  {
            background-color: #fff !important;
        }

        .btn-hover-text-dark.nav-item i {
            color: #fff !important;
        }

       .btn-hover-text-dark.nav-item:hover i {
            color: #000 !important;
        }

        .sub-nav a.menu-link {
            background: transparent !important;
            color: #ffffff;
            background-color: transparent !important;
            border-radius: 3px 3px 18px 3px !important;
            padding: 5px 15px !important;
        }

        .sub-nav a.menu-link .menu-text {
            color: #ffffff !important;
        }
        .sub-nav a.menu-link:hover {
            background: #F04E23 !important;
            color: #fff !important;
            border-radius: 3px 3px 18px 3px !important;
            padding: 5px 15px !important;
        }
        .sub-nav a.menu-link.menu-item-active {
            color: #fff !important;
            background: #F04E23 !important;
            border-radius: 3px 3px 18px 3px !important;
            padding: 5px 15px !important;
        }

        .sub-nav .menu-item-active .menu-text {
            color: #fff;
        }

        .mobile-toggle,
        .subnav-mobile {
            display: none;
        }


        /* Responsive Design CSS */

        @media (max-width: 991.98px) {
            .corporate-logo {
                display: none;
            }
            .navbar-nav {
                margin: 15px 0;
            }
            .navbar-dark .navbar-toggler  {
                border: 2px solid #fff;
            }
            .corporate-navbar::before,
            .new-nav::after {
             display: none
            }
            .subnav-mobile {
                display: block;
            }

            .mobile-toggle {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .lg-nav-only {
                display: none;
            }
        }

        /*Custom Card with Bottom Left Rounded Border */

        .corporate-card {
            border-radius: 10px 10px 10px 40px;
            background: #FFF;
            box-shadow: 4px 4px 10px 0 rgba(0, 0, 0, 0.10);
        }

        .card-right-bottom-border {
            border-radius: 10px 10px 40px 10px;
        }

        .card-left-bottom-border {
            border-radius: 10px 10px 10px 40px;
        }

        .bg-txb-light-blue {
            background: #BCFFEB;
        }
        .bg-txb-dark {
            background: #000000 !important;
            background-color: #000000 !important;
        }

        .border-bottom-left-round {
            border-radius: 4px 4px 4px 24px;
        }

        .border-bottom-right-round {
            border-radius: 4px 4px 24px 4px;
        }

        .corporate-card .card-stretch {
            display: flex;
            align-items: stretch !important;
            flex-direction: column;
            height: 100%;
        }

</style>

<div class="position-fixed top-0 w-100 zindex-5">
    <div class="container">
        <div class="row">
            <div class="col-12 d-lg-flex new-nav">
                <div class="corporate-logo p-5 d-none d-lg-block" style="box-shadow: 5px 15px 35px 5px rgba(0, 0, 0, 0.25);border-radius: 0 0 10px 30px;">
                    <a href="{{ route('corporate.home-page')}}">
                        <img alt="Logo" src="{{getStorageUrl('images/logos/corporate-logo-light.svg')}}" />
                    </a>
                </div>
                <nav class="navbar navbar-expand-lg navbar-dark h-lg-75px w-100 corporate-navbar bg-txb-green d-lg-block " style="">
                    <div class="d-inline d-lg-none bg-white p-2" style="border-radius: 0px 0px 10px 30px;">
                        <a href="{{ route('corporate.home-page')}}"><img alt="Logo" src="{{getStorageUrl('images/logos/corporate-logo.svg')}}" class="navbar-brand max-h-55px"/></a>
                    </div>
                    <div class="mobile-toggle">
                        <form class="form-inline my-2 my-lg-0">
                            <a id="help" href="{{ route('corporate.help-center.help-topics.index')}}"
                                class="btn btn-icon btn-sm text-white mr-4 btn-hover-text-dark nav-item {{ setActiveNavItem('corporate.help-center.help-topics*', 'active')  }}"
                                style="border-radius: 3px 3px 18px 3px;background-color: #000;">
                                <i class="far fa-user-circle"></i>
                            </a>
                            <div class="dropdown">
                                <a id="help" data-toggle="dropdown"
                                    class="btn btn-icon btn-sm text-white mr-4 btn-hover-text-dark nav-item {{ setActiveNavItem('corporate.help-center.help-topics*', 'active')  }}"
                                    style="border-radius: 3px 3px 18px 3px;background-color: #000;">
                                    <i class="far fas fa-th"></i>
                                </a>
                                {{-- Dropdown --}}
                                <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg top-bar-dropdown">
                                    @include('corporate::partials.quick-action')
                                </div>
                            </div>
                        </form>
                        <button class="navbar-toggler border border-1 border-white btn btn-icon btn-sm" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fa fa-bars text-white"></i>
                        </button>
                    </div>
                    <div class="collapse navbar-collapse my-auto h-100 ml-10" id="navbarSupportedContent">
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item py-1 mr-2 {{ setActiveNavItem('corporate.home-page', 'active')  }}">
                                <a href="{{ route('corporate.home-page')}}" class="nav-link text-white ">Home</a>
                            </li>
                            <li class="nav-item py-1 mr-2 {{ setActiveNavItem('corporate.about-us', 'active')  }}">
                                <a href="{{ route('corporate.about-us')}}" class="nav-link text-white">About Us</a>
                            </li>
                             <li class="nav-item py-1 mr-2 {{ setActiveNavItem('corporate.services', 'active')  }}">
                                <a href="{{ route('corporate.services')}}" class="nav-link text-white">Services</a>
                            </li>
                            <li class="nav-item py-1 mr-2 {{ setActiveNavItem('corporate.choose-us', 'active')  }}">
                                <a href="{{ route('corporate.choose-us')}}" class="nav-link text-white">Why Choose Us</a>
                            </li>
                             <li class="nav-item py-1 mr-2 {{ setActiveNavItem('corporate.credentials', 'active')  }}">
                                <a href="{{ route('corporate.credentials')}}" class="nav-link text-white">Credibility</a>
                            </li>
                            <li class="nav-item py-1 mr-2 d-none {{ setActiveNavItem('corporate.the-future', 'active')  }}">
                                <a href="{{ route('corporate.the-future')}}" class="nav-link text-white">The Future</a>
                            </li>
                            <li class="nav-item subnav-mobile py-1 mr-2 {{ setActiveNavItem('corporate.news*', 'active')  }}">
                                <a href="{{ route('corporate.news.index')}}" class="nav-link text-white">In the News</a>
                            </li>
                             <li class="nav-item subnav-mobile py-1 mr-2 {{ setActiveNavItem('corporate.help-center.contact-us*', 'active')  }}">
                                <a href="{{ route('corporate.help-center.contact-us.index')}}" class="nav-link text-white">Contact Us</a>
                            </li>
                            <li class="nav-item subnav-mobile py-1 mr-2 {{ setActiveNavItem('corporate.help-center.help-topics*', 'active')  }}">
                                <a href="{{ route('corporate.help-center.help-topics.index')}}" class="nav-link text-white">Help Center</a>
                            </li>
                            <li class="nav-item subnav-mobile py-1 mr-2 {{ setActiveNavItem('corporate.search', 'active')  }}">
                                <a href="{{ route('corporate.search')}}" class="nav-link text-white">Search</a>
                            </li>

                        </ul>
                        <form class="form-inline my-2 my-lg-0 lg-nav-only">
                            <a id="help" href="{{ route('corporate.help-center.help-topics.index')}}">
                                <div class="btn btn-icon btn-sm text-white mr-6 btn-hover-text-dark nav-item"
                                    style="border-radius: 3px 3px 18px 3px;background-color: #000;">
                                    <i class="far fa-user-circle"></i>
                                </div>
                                <div class="text-white">
                                    Login
                                </div>
                            </a>
                            <div class="dropdown text-center">
                                <a id="help" data-toggle="dropdown" >
                                    <div class="btn btn-icon btn-sm text-white btn-hover-text-dark nav-item"
                                        style="border-radius: 3px 3px 18px 3px;background-color: #000;">
                                        <i class="far fas fa-th"></i>
                                    </div>
                                    <div class="text-white">
                                        Websites
                                    </div>
                                </a>
                                {{-- Dropdown --}}
                                <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg top-bar-dropdown">
                                    @include('corporate::partials.quick-action')
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="d-none d-lg-flex sub-nav h-100 py-5 p-lg-0 ml-10">
                            <!--begin::Menu-->
                            <div class="header-menu header-menu-layout-default">
                                <!--begin::Nav-->
                                <ul class="menu-nav">
                                    <li class="menu-item" aria-haspopup="true" id="dashboard-item">
                                        <a href="{{ route('corporate.news.index')}}" class="menu-link  {{ setActiveNavItem('corporate.news*', 'menu-item-active')  }} ">
                                            <span class="menu-text">In the News</span>
                                        </a>
                                    </li>
                                    <li class="menu-item " aria-haspopup="true" id="customer-item">
                                        <a href="{{ route('corporate.help-center.contact-us.index')}}" class="menu-link {{ setActiveNavItem('corporate.help-center.contact-us*', 'menu-item-active')  }} ">
                                            <span class="menu-text">Contact Us</span>
                                        </a>
                                    </li>

                                    <li class="menu-item" aria-haspopup="true" id="chciken-item">
                                        <a href="{{ route('corporate.help-center.help-topics.index')}}" class="menu-link {{ setActiveNavItem('corporate.help-center.help-topics*', 'menu-item-active')  }} ">
                                            <span class="menu-text">Help Center</span>
                                        </a>
                                    </li>
                                    <li class="menu-item" aria-haspopup="true" id="loki-item">
                                        <a href="{{ route('corporate.search')}}" class="menu-link {{ setActiveNavItem('corporate.search*', 'menu-item-active')  }} ">
                                            <span class="menu-text">Search</span>
                                        </a>
                                    </li>
                                </ul>
                                <!--end::Nav-->
                            <!--end::Menu-->
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>
