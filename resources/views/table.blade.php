<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Table - Brand</title>
    <link rel="stylesheet" href="{{asset('bootstrap/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{url('https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap')}}">
    <link rel="stylesheet" href="{{asset('fonts/fontawesome-all.min.css')}}">
    <link rel="stylesheet" href="{{asset('fonts/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('fonts/line-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('fonts/fontawesome5-overrides.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/bs-theme-overrides.css')}}">
    <link rel="stylesheet" href="{{asset('css/untitled.css')}}">
    <style>
        .dropdown-menu {
            min-width: 8rem;
        }
        .ellipsis-menu {
            cursor: pointer;
        }
        .edit-input {
            width: 60px;
            text-align: right;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            padding: 0.375rem 0.75rem;
        }
        .edit-actions {
            display: inline-block;
            margin-left: 5px;
        }
        .edit-mode {
            display: none;
        }
        .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 5px;
        }
        .confirm-btn {
            background-color: #1cc88a;
            border-color: #1cc88a;
            color: white;
        }
        .cancel-btn {
            background-color: #e74a3b;
            border-color: #e74a3b;
            color: white;
        }
        .config-value {
            text-align: right;
            font-weight: bold;
            min-width: 50px;
        }
        .config-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid rgba(0,0,0,.125);
        }
        .config-info {
            flex-grow: 1;
        }
        .config-title {
            font-weight: bold;
            margin-bottom: 0.25rem;
        }
        .config-description {
            font-size: 0.875rem;
            color: #6c757d;
        }
        .config-controls {
            display: flex;
            align-items: center;
        }
    </style>
</head>

<body id="page-top">
<div id="wrapper">
    @include('layouts.side_navi')
    <div class="d-flex flex-column" id="content-wrapper">
        <div id="content">
            @include('layouts.top_navi')
            <div class="container-fluid">
                <div class="d-sm-flex justify-content-between align-items-center mb-4" style="margin: 0px;padding-bottom: 0px;padding-top: 0px;margin-top: 0px;margin-bottom: 170px;"></div>
                <div class="d-sm-flex justify-content-between align-items-center mb-4" style="margin-bottom: -10px;padding-bottom: 0px;">
                    <h3 class="text-dark mb-0">BED 1</h3>

                    <h3 class="text-dark mb-0" style="font-size: 18px;font-style: italic;padding-top: 0px;margin-bottom: 44px;padding-bottom: 0px;">CURRENT READINGS</h3>
                </div>
                <div> <h4 style="font-size: 18px">Patient's name</h4></div>
                <div class="row">
                    <div class="col-md-6 col-xl-3 mb-4">
                        <div class="card shadow border-left-primary py-2" style="--bs-primary: #4e73df;--bs-primary-rgb: 78,115,223;">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-info fw-bold text-xs mb-1"><span style="border-color: #4e73df;color: #4e73df;">fluid level</span></div>
                                        <div class="row g-0 align-items-center">
                                            <div class="col-auto">
                                                <div class="text-dark fw-bold h5 mb-0 me-3"><span>250</span></div>
                                            </div>
                                            <div class="col"><span>mL</span></div>
                                        </div>
                                    </div>
                                    <div class="col-auto"><img src="{{('img/sea-level-icon-line-art-260nw-2208246431.png')}}" width="52" height="39" style="width: 50px;height: 50px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3 mb-4">
                        <div class="card shadow border-left-success py-2" style="--bs-success: #1cc88a;--bs-success-rgb: 28,200,138;">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-info fw-bold text-xs mb-1"><span style="border-color: rgb(138,204,54);--bs-body-color: #1ac454;color: #1cc88a;">Flow rate</span></div>
                                        <div class="row g-0 align-items-center">
                                            <div class="col-auto">
                                                <div class="text-dark fw-bold h5 mb-0 me-3"><span>51</span></div>
                                            </div>
                                            <div class="col"><span>mL/hr</span></div>
                                        </div>
                                    </div>
                                    <div class="col-auto"><img src="{{('img/istockphoto-1464493829-612x612.jpg')}}" style="width: 50px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3 mb-4">
                        <div class="card shadow border-left-info py-2">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-info fw-bold text-xs mb-1"><span>drip rate</span></div>
                                        <div class="row g-0 align-items-center">
                                            <div class="col-auto">
                                                <div class="text-dark fw-bold h5 mb-0 me-3"><span>17</span></div>
                                            </div>
                                            <div class="col"><span>DPM</span></div>
                                        </div>
                                    </div>
                                    <div class="col-auto"><img src="{{('img/istockphoto-1308927394-612x612.jpg')}}" style="width: 50px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3 mb-4">
                        <div class="card shadow border-left-warning py-2">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-warning fw-bold text-xs mb-1"><span>Tube Blockage</span></div>
                                        <div class="text-dark fw-bold h5 mb-0"><span>OFF</span></div>
                                    </div>
                                    <div class="col-auto"><img src="{{('img/images.png')}}" style="width: 40px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-7 col-xl-8">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="fw-bold m-0" style="border-color: #000f3a;--bs-body-color: #000f3a;color: var(--bs-body-color);">IV SYSTEM CONFIGURATION</h6>
                            </div>
                            <div class="card-body p-0">
                                <!-- Flow Rate -->
                                <div class="config-row">
                                    <div class="config-info">
                                        <div class="config-title">Flow Rate (mL/hr)</div>
                                        <div class="config-description">Enter the desired flow rate in milliliters per hour.</div>
                                    </div>
                                    <div class="config-controls">
                                        <!-- View Mode -->
                                        <div id="flowRate-view" class="config-value me-3">51</div>

                                        <!-- Edit Mode -->
                                        <div id="flowRate-edit" class="edit-mode">
                                            <input type="number" class="edit-input" id="flowRate-input" value="51">
                                            <div class="edit-actions">
                                                <button class="btn action-btn confirm-btn save-btn" data-field="flowRate">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn action-btn cancel-btn" data-field="flowRate">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Dropdown Menu -->
                                        <div class="dropdown">
                                            <i class="la la-ellipsis-v ellipsis-menu" style="font-size: 24px;" data-bs-toggle="dropdown"></i>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item edit-btn" href="#" data-field="flowRate">
                                                    <i class="fas fa-edit me-2"></i> Edit
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Drip Rate -->
                                <div class="config-row">
                                    <div class="config-info">
                                        <div class="config-title">Drip Rate (dpm)</div>
                                        <div class="config-description">Enter the desired drip rate in drops per minute.</div>
                                    </div>
                                    <div class="config-controls">
                                        <!-- View Mode -->
                                        <div id="dripRate-view" class="config-value me-3">17</div>

                                        <!-- Edit Mode -->
                                        <div id="dripRate-edit" class="edit-mode">
                                            <input type="number" class="edit-input" id="dripRate-input" value="17">
                                            <div class="edit-actions">
                                                <button class="btn action-btn confirm-btn save-btn" data-field="dripRate">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn action-btn cancel-btn" data-field="dripRate">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Dropdown Menu -->
                                        <div class="dropdown">
                                            <i class="la la-ellipsis-v ellipsis-menu" style="font-size: 24px;" data-bs-toggle="dropdown"></i>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item edit-btn" href="#" data-field="dripRate">
                                                    <i class="fas fa-edit me-2"></i> Edit
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tube Blockage -->
                                <div class="config-row">
                                    <div class="config-info">
                                        <div class="config-title">Tube Blockage</div>
                                        <div class="config-description">Toggle Tube Blockage</div>
                                    </div>
                                    <div class="config-controls">
                                        <div id="tubeBlockage-value" class="config-value me-3">OFF</div>

                                        <!-- Dropdown Menu -->
                                        <div class="dropdown">
                                            <i class="la la-ellipsis-v ellipsis-menu" style="font-size: 24px;" data-bs-toggle="dropdown"></i>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item toggle-btn" href="#" data-field="tubeBlockage">
                                                    <i class="fas fa-power-off me-2"></i> Toggle ON/OFF
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-xl-4" style="padding-top: 0px;">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="fw-bold m-0" style="color: #000f3a;">Notifications</h6>
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <h6 class="mb-0" style="font-size: 15px;--bs-danger: #e74a3b;--bs-danger-rgb: 231,74,59;"><strong><span style="color: rgb(231, 74, 59);">Empty IV Bag - Urgent Action Required</span></strong></h6><span class="text-xs">21:57</span>
                                        </div>
                                        <div class="col-auto">
                                            <div class="form-check"><input class="form-check-input" type="checkbox" id="formCheck-4"><label class="form-check-label" for="formCheck-4"></label></div>
                                        </div>
                                    </div>
                                </li>
                                <li class="list-group-item">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <h6 class="mb-0" style="font-size: 15px;color: #f6c23e;"><strong>Low Fluid Alert!</strong></h6><span class="text-xs">21:32</span>
                                        </div>
                                        <div class="col-auto">
                                            <div class="form-check"><input class="form-check-input" type="checkbox" id="formCheck-5"><label class="form-check-label" for="formCheck-5"></label></div>
                                        </div>
                                    </div>
                                </li>
                                <li class="list-group-item">
                                    <div class="row g-0 align-items-center">
                                        <div class="col me-2">
                                            <h6 class="mb-0" style="height: 15px;color: #f6c23e;"><strong>Action Required Soon</strong></h6><span class="text-xs">19:50</span>
                                        </div>
                                        <div class="col-auto">
                                            <div class="form-check"><input class="form-check-input" type="checkbox" id="formCheck-6"><label class="form-check-label" for="formCheck-6"></label></div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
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
<script src="{{ asset('js/bs-init.js') }}"></script>
<script src="{{ asset('js/theme.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Edit buttons
        const editButtons = document.querySelectorAll('.edit-btn');
        editButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const field = this.getAttribute('data-field');

                // Hide view mode, show edit mode
                document.getElementById(`${field}-view`).style.display = 'none';
                document.getElementById(`${field}-edit`).style.display = 'block';

                // Focus on the input
                document.getElementById(`${field}-input`).focus();
            });
        });

        // Save buttons
        const saveButtons = document.querySelectorAll('.save-btn');
        saveButtons.forEach(button => {
            button.addEventListener('click', function() {
                const field = this.getAttribute('data-field');
                const inputValue = document.getElementById(`${field}-input`).value;

                // Update the view value
                document.getElementById(`${field}-view`).textContent = inputValue;

                // Hide edit mode, show view mode
                document.getElementById(`${field}-edit`).style.display = 'none';
                document.getElementById(`${field}-view`).style.display = 'block';

                // Here you would typically send an AJAX request to update the value in the database
                // For example:
                /*
                fetch('/api/update-config', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        field: field,
                        value: inputValue
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Success:', data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                });
                */
            });
        });

        // Cancel buttons
        const cancelButtons = document.querySelectorAll('.cancel-btn');
        cancelButtons.forEach(button => {
            button.addEventListener('click', function() {
                const field = this.getAttribute('data-field');

                // Hide edit mode, show view mode without changing the value
                document.getElementById(`${field}-edit`).style.display = 'none';
                document.getElementById(`${field}-view`).style.display = 'block';
            });
        });

        // Toggle buttons for tube blockage
        const toggleButtons = document.querySelectorAll('.toggle-btn');
        toggleButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const field = this.getAttribute('data-field');
                const valueElement = document.getElementById(`${field}-value`);
                const currentValue = valueElement.textContent.trim();

                // Toggle between ON and OFF
                const newValue = currentValue === 'OFF' ? 'ON' : 'OFF';
                valueElement.textContent = newValue;

                // Here you would typically send an AJAX request to update the value in the database
            });
        });
    });
</script>

</body>

</html>
