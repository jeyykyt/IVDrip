<nav class="navbar navbar-expand bg-white shadow mb-4 topbar">
    <div class="container-fluid"><button class="btn btn-link d-md-none rounded-circle me-3" id="sidebarToggleTop" type="button" data-bs-target="navbar"><i class="fas fa-bars"></i></button>
{{--        <form class="d-none d-sm-inline-block me-auto ms-md-3 my-2 my-md-0 mw-100 navbar-search">--}}
{{--            <div class="input-group"><input class="bg-light form-control border-0 small" type="text" placeholder="Search for ..."><button class="btn btn-primary py-0" type="button" style="background: #000f3a;border-color: #000f3a;border-left-color: #000f3a;"><i class="fas fa-search" style="font-size: 18px;"></i></button></div>--}}
{{--        </form>--}}
        <ul class="navbar-nav flex-nowrap ms-auto">
            <li class="nav-item dropdown d-sm-none no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><i class="fas fa-search"></i></a>
                <div class="dropdown-menu dropdown-menu-end p-3 animated--grow-in" aria-labelledby="searchDropdown">
                    <form class="me-auto navbar-search w-100">
                        <div class="input-group"><input class="bg-light border-0 form-control small" type="text" placeholder="Search for ..."><button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button></div>
                    </form>
                </div>
            </li>
            <li class="nav-item dropdown no-arrow mx-1">
                <div class="nav-item dropdown no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><span class="badge bg-danger badge-counter">3+</span><i class="fas fa-bell fa-fw"></i></a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-list animated--grow-in">
                        <h6 class="dropdown-header">Notifications</h6><a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="me-3" style="color: #e7453b;">
                                <div class="bg-warning icon-circle" style="background: #e7453b;--bs-danger: #e7453b;--bs-danger-rgb: 231,69,59;border-color: #e7453b;width: 40px;--bs-body-bg: #e7453b;--bs-body-color: #e7453b;"><i class="fas fa-exclamation-triangle text-white"></i></div>
                            </div>
                            <div><span class="small text-gray-500">21:57 - December 7, 2024</span>
                                <p><strong>BED 1: Empty IV Bag - Urgent Action Required&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </strong>The IV bag is empty, and therapy has been interrupted. The system has...</p>
                            </div>
                        </a><a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="me-3">
                                <div class="bg-warning icon-circle"><i class="fas fa-exclamation-triangle text-white"></i></div>
                            </div>
                            <div><span class="small text-gray-500">21:32- December 7, 2024</span>
                                <p><strong>BED 1: Low Fluid Alert!&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </strong>Fluid levels in the IV bag have dropped below the safe...</p>
                            </div>
                        </a><a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="me-3">
                                <div class="bg-warning icon-circle"><i class="fas fa-exclamation-triangle text-white"></i></div>
                            </div>
                            <div><span class="small text-gray-500">19:50 - December 7, 2024</span>
                                <p><strong>BED 1: Action Required Soon &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </strong>Fluid levels in the IV bag are approaching the minimum...</p>
                            </div>
                        </a><a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                    </div>
                </div>
            </li>
            <div class="d-none d-sm-block topbar-divider"></div>
            <li class="nav-item dropdown no-arrow">
                <div class="nav-item dropdown no-arrow">

                    <!-- Navbar Dropdown (visible only when authenticated) -->
                    @auth
                        <div class="nav-item dropdown no-arrow">
                            <a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#">
                                <span class="d-none d-lg-inline me-2 small" style="color: #000f3a;font-weight: bold;">{{ Auth::user()->name }}</span>
                                <img class="border rounded-circle img-profile" src="{{ asset('img/avatars/avatar1.jpeg') }}">
                            </a>

                            <div class="dropdown-menu shadow dropdown-menu-end animated--grow-in">
                                <!-- PROFILE LINK -->
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i> Profile
                                </a>

                                <div class="dropdown-divider"></div>

                                <!-- LOGOUT FORM -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                </div>

            </li>
        </ul>
    </div>
</nav>

