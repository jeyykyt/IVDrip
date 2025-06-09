<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Dashboard - Brand</title>
    <link rel="stylesheet" href="{{asset('bootstrap/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{url('https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap')}}">
    <link rel="stylesheet" href="{{asset('fonts/fontawesome-all.min.css')}}">
    <link rel="stylesheet" href="{{asset('fonts/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('fonts/line-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('fonts/fontawesome5-overrides.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/bs-theme-overrides.css')}}">
    <link rel="stylesheet" href="{{asset('css/untitled.css')}}">
</head>

<body id="page-top">
    <div id="wrapper">

        @include('layouts.side_navi')

        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                @include('layouts.top_navi')

                <div class="container-fluid">
                    <div class="d-sm-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-dark mb-0">Dashboard</h3>
                    </div>
                    <div class="row">
                        <div class="col-lg-5 col-xl-4">
                            <div class="card shadow mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold m-0" style="color: #000f3a;">System Status Overview</h6>
                                    <div class="dropdown no-arrow"><button class="btn btn-link btn-sm dropdown-toggle" aria-expanded="false" data-bs-toggle="dropdown" type="button"><i class="fas fa-ellipsis-v text-gray-400"></i></button>
                                        <div class="dropdown-menu shadow dropdown-menu-end animated--fade-in">
                                            <p class="text-center dropdown-header">dropdown header:</p><a class="dropdown-item" href="#">&nbsp;Action</a><a class="dropdown-item" href="#">&nbsp;Another action</a>
                                            <div class="dropdown-divider"></div><a class="dropdown-item" href="#">&nbsp;Something else here</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area" style="--bs-success: #1cc88a;--bs-success-rgb: 28,200,138;"><canvas data-bss-chart="{&quot;type&quot;:&quot;horizontalBar&quot;,&quot;data&quot;:{&quot;labels&quot;:[&quot;Normal&quot;,&quot;Warning&quot;,&quot;Critical&quot;],&quot;datasets&quot;:[{&quot;label&quot;:&quot;&quot;,&quot;borderColor&quot;:&quot;#ffffff&quot;,&quot;data&quot;:[&quot;50&quot;,&quot;30&quot;,&quot;15&quot;]}]},&quot;options&quot;:{&quot;maintainAspectRatio&quot;:true,&quot;legend&quot;:{&quot;display&quot;:true,&quot;labels&quot;:{&quot;fontStyle&quot;:&quot;normal&quot;},&quot;position&quot;:&quot;bottom&quot;},&quot;title&quot;:{&quot;fontStyle&quot;:&quot;normal&quot;,&quot;fontColor&quot;:&quot;#9c1010&quot;},&quot;scales&quot;:{&quot;xAxes&quot;:[{&quot;gridLines&quot;:{&quot;color&quot;:&quot;rgba(94,9,9,0.1)&quot;,&quot;zeroLineColor&quot;:&quot;rgba(94,9,9,0.1)&quot;},&quot;ticks&quot;:{&quot;fontStyle&quot;:&quot;normal&quot;}}],&quot;yAxes&quot;:[{&quot;gridLines&quot;:{&quot;color&quot;:&quot;rgba(94,9,9,0.1)&quot;,&quot;zeroLineColor&quot;:&quot;rgba(94,9,9,0.1)&quot;},&quot;ticks&quot;:{&quot;fontStyle&quot;:&quot;normal&quot;}}]}}}"></canvas></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="fw-bold m-0" style="color: #000f3a;">&nbsp;Time Tracker</h6>
                                </div>
                                <div class="card-body">
                                    <h4 class="small fw-bold">Bed 2<span class="float-end">20 mins Left</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-danger" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%;"><span class="visually-hidden">20%</span></div>
                                    </div>
                                    <h4 class="small fw-bold">Bed 8<span class="float-end">20 mins left</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-danger" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%;"><span class="visually-hidden">20%</span></div>
                                    </div>
                                    <h4 class="small fw-bold">Bed 9<span class="float-end">3 hrs and 10 mins left</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-primary" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;"><span class="visually-hidden">60%</span></div>
                                    </div>
                                    <h4 class="small fw-bold">Bed 10<span class="float-end">4 hrs and 5 mins left</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-info" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width: 80%;"><span class="visually-hidden">80%</span></div>
                                    </div>
                                    <h4 class="small fw-bold">Bed 1<span class="float-end">5 hrs left</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-success" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;"><span class="visually-hidden">100%</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 1</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: #1cc88a;">Normal</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 2</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: var(--bs-danger);">Critical</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 3</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: var(--bs-yellow);">Warning</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 4</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: #1cc88a;">Normal</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-width: 4px;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 5</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: var(--bs-danger);">Critical</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 6</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: #1cc88a;">Normal</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 7</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: #1cc88a;">Normal</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 8</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: var(--bs-danger);">Critical</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 9</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: var(--bs-yellow);">Warning</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                            <div class="card shadow border-left-primary py-2" style="border-top-color: #85879600;border-left-color: rgb(28,200,138);">
                                <div class="card-body">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <div class="text-uppercase text-primary fw-bold text-xs mb-1"><span style="color: rgb(0,15,58);">Bed 10</span></div>
                                            <div class="text-dark fw-bold h5 mb-0"><span style="color: #1cc88a;">Normal</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="bg-white sticky-footer">
                <div class="container my-auto">
                    <div class="text-center my-auto copyright"><span>Copyright © Brand 2024</span></div>
                </div>
            </footer>
        </div><a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>
    </div>


    <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/chart.min.js') }}"></script>
    <script src="{{ asset('js/bs-init.js') }}"></script>
    <script src="{{ asset('js/theme.js') }}"></script>
</body>

</html>
