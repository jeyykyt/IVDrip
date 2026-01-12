<!DOCTYPE html>
<html data-bs-theme="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no"/>
    <title>IV Dashboard – Bed 2</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}"/>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap"/>
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome-all.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('fonts/font-awesome.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('fonts/line-awesome.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome5-overrides.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/bs-theme-overrides.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/untitled.css') }}"/>

    <style>
        .dropdown-menu { min-width: 8rem; }
        .dropdown-toggle::after { display: none; }
        .ellipsis-menu { cursor: pointer; text-decoration: none; }
        .edit-input { width: 60px; text-align: right; border: 1px solid #ced4da; border-radius: .25rem; padding: .375rem .75rem; }
        .edit-actions { display: inline-block; margin-left: 5px; }
        .edit-mode { display: none; }
        .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 5px;
        }
        .confirm-btn { background-color: #1cc88a; border-color: #1cc88a; color: white; }
        .cancel-btn  { background-color: #e74a3b; border-color: #e74a3b; color: white; }
        .config-value { text-align: right; font-weight: bold; min-width: 50px; }
        .config-row   { display: flex; justify-content: space-between; align-items: center; padding: 1rem; border-bottom: 1px solid rgba(0,0,0,.125); }
        .config-info  { flex-grow: 1; }
        .config-title { font-weight: bold; margin-bottom: .25rem; }
        .config-description { font-size: .875rem; color: #6c757d; }
        .config-controls    { display: flex; align-items: center; }
        #notifications .list-group-item { cursor: default; }

        /* Notifications scroll instead of "Show more" */
        #notifications {
            max-height: 260px;   /* adjust height as you like */
            overflow-y: auto;
        }
    </style>

    <!-- bed2 TOP SCRIPT -->
    <script>
        // --- Per-bed constants ---
        const BED_ID = 2;

        // Prefer mDNS so you don't chase IPs:
        window.ESP32_BASE = "http://bed2.local";
        // or fixed IP if you want:
        // window.ESP32_BASE = "http://192.168.x.y";

        const ESP32_BASE = window.ESP32_BASE;
        window.ESP32_API = {
            readings:       `${ESP32_BASE}/readings`,
            dripRate:       `${ESP32_BASE}/config/dripRate`,
            toggleBlockage: `${ESP32_BASE}/config/toggleBlockage`
        };
        // Laravel API endpoint for SMS alerts is handled by the global footer monitor
    </script>

</head>

<body id="page-top">
<div id="wrapper">
    @include('layouts.side_navi')
    <div class="d-flex flex-column" id="content-wrapper">
        <div id="content">
            @include('layouts.top_navi')
            <div class="container-fluid">

                <!-- Heading & Cards -->
                <div class="d-sm-flex justify-content-between align-items-center mb-4">
                    <h3 class="text-dark mb-0">BED 2</h3>
                    <h3 class="text-dark mb-0" style="font-size:18px;font-style:italic;">CURRENT READINGS</h3>
                </div>
                <h4 style="font-size:18px">Patient's name</h4>

                <div class="row">
                    <!-- Fluid Level (mL) -->
                    <div class="col-md-6 col-xl-3 mb-4">
                        <div class="card shadow border-left-primary py-2">
                            <div class="card-body">
                                <div class="text-uppercase text-info fw-bold text-xs mb-1">Fluid Level</div>
                                <div class="row g-0 align-items-center">
                                    <div class="col-auto">
                                        <div class="text-dark fw-bold h5 mb-0 me-3">
                                            <span id="reading-fluid">0</span>
                                        </div>
                                    </div>
                                    <div class="col"><span>mL</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Flow Rate -->
                    <div class="col-md-6 col-xl-3 mb-4">
                        <div class="card shadow border-left-success py-2">
                            <div class="card-body">
                                <div class="text-uppercase text-info fw-bold text-xs mb-1">Flow rate</div>
                                <div class="row g-0 align-items-center">
                                    <div class="col-auto">
                                        <div class="text-dark fw-bold h5 mb-0 me-3">
                                            <span id="reading-flow">0.0</span>
                                        </div>
                                    </div>
                                    <div class="col"><span>mL/hr</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Drip Rate -->
                    <div class="col-md-6 col-xl-3 mb-4">
                        <div class="card shadow border-left-info py-2">
                            <div class="card-body">
                                <div class="text-uppercase text-info fw-bold text-xs mb-1">Drip rate</div>
                                <div class="row g-0 align-items-center">
                                    <div class="col-auto">
                                        <div class="text-dark fw-bold h5 mb-0 me-3">
                                            <span id="reading-dpm">0</span>
                                        </div>
                                    </div>
                                    <div class="col"><span>DPM</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tube Blockage -->
                    <div class="col-md-6 col-xl-3 mb-4">
                        <div class="card shadow border-left-warning py-2">
                            <div class="card-body">
                                <div class="text-uppercase text-warning fw-bold text-xs mb-1">Tube Blockage</div>
                                <div class="text-dark fw-bold h5 mb-0">
                                    <span id="reading-blocked">OFF</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Config & Notifications -->
                <div class="row">
                    <!-- Config Panel -->
                    <div class="col-lg-7 col-xl-8">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="fw-bold m-0">IV SYSTEM CONFIGURATION</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="config-row">
                                    <div class="config-info">
                                        <div class="config-title">Flow Rate (mL/hr)</div>
                                        <div class="config-description">Read-only (from Expected DPM)</div>
                                    </div>
                                    <div class="config-controls">
                                        <div id="flowRate-view" class="config-value me-3">0.0</div>
                                    </div>
                                </div>

                                <div class="config-row">
                                    <div class="config-info">
                                        <div class="config-title">Drip Rate (DPM)</div>
                                        <div class="config-description">Enter desired drops per minute.</div>
                                    </div>
                                    <div class="config-controls">
                                        <div id="dripRate-view" class="config-value me-3">0</div>
                                        <div id="dripRate-edit" class="edit-mode">
                                            <input type="number" class="edit-input" id="dripRate-input" min="0"/>
                                            <div class="edit-actions">
                                                <button class="btn action-btn confirm-btn save-btn" data-field="dripRate">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button class="btn action-btn cancel-btn" data-field="dripRate">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="dropdown">
                                            <a href="#" class="dropdown-toggle ellipsis-menu" data-bs-toggle="dropdown">
                                                <i class="la la-ellipsis-v"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item edit-btn" href="#" data-field="dripRate">
                                                    <i class="fas fa-edit me-2"></i> Edit
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="config-row">
                                    <div class="config-info">
                                        <div class="config-title">Tube Blockage</div>
                                        <div class="config-description">Toggle to block/unblock flow</div>
                                    </div>
                                    <div class="config-controls">
                                        <div id="tubeBlockage-view" class="config-value me-3">OFF</div>
                                        <div class="dropdown">
                                            <a href="#" class="dropdown-toggle ellipsis-menu" data-bs-toggle="dropdown">
                                                <i class="la la-ellipsis-v"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item toggle-btn" href="#" data-field="tubeBlockage">
                                                    <i class="fas fa-power-off me-2"></i> Toggle
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Notifications Panel -->
                    <div class="col-lg-5 col-xl-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="fw-bold m-0">Notifications</h6>
                            </div>
                            <ul id="notifications" class="list-group list-group-flush">
                                {{-- JS will populate here --}}
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
            @include('layouts.footer')
        </div>
    </div>
</div>

<script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/bs-init.js') }}"></script>
<script src="{{ asset('js/theme.js') }}"></script>

<!-- bed2 BOTTOM SCRIPT -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const STORAGE_KEY = 'iv_notifications_bed2';   // Bed 2 notifications key

        let isEditing = false;
        let notifications = [];

        const boolToOnOff = b => b ? 'ON' : 'OFF';

        const elFluidRead = document.getElementById('reading-fluid');
        const elFlowRead  = document.getElementById('reading-flow');
        const elDpmRead   = document.getElementById('reading-dpm');
        const elBlkRead   = document.getElementById('reading-blocked');

        const elFlowCfg   = document.getElementById('flowRate-view');
        const elDpmView   = document.getElementById('dripRate-view');
        const elDpmIn     = document.getElementById('dripRate-input');
        const elBlkView   = document.getElementById('tubeBlockage-view');
        const notifUl     = document.getElementById('notifications');

        // ====== NOTIFICATION RENDERING (scrollable) ======
        function loadNotifications() {
            notifications = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
            renderNotifications();
        }

        function renderNotifications() {
            notifUl.innerHTML = '';

            notifications.forEach(n => {
                let icon, msg, color;
                switch (n.type) {
                    case 'dead':      icon='🚨'; msg='No water detected!';        color='#e74a3b'; break;
                    case 'crit':      icon='❗'; msg='Critical: very low level!'; color='#f6c23e'; break;
                    case 'warn':      icon='⚠️'; msg='Warning: low water level!'; color='#36b9cc'; break;
                    case 'blocked':   icon='🔒'; msg='Tube blocked';              color='#856404'; break;
                    case 'unblocked': icon='🔓'; msg='Tube unblocked';            color='#1cc88a'; break;
                    case 'reset':     icon='🔄'; msg='System reset';              color='#4e73df'; break;
                    case 'expected':  icon='⚙️'; msg=`Expected DPM set to ${n.value}`; color='#4e73df'; break;
                    default:          icon='ℹ️'; msg='Event';                     color='#4e73df'; break;
                }

                const dt = new Date(n.time);
                const dateStr = dt.toLocaleDateString([], {
                    year: 'numeric',
                    month: 'short',
                    day: '2-digit'
                });
                const timeStr = dt.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                notifUl.insertAdjacentHTML('beforeend', `
<li class="list-group-item">
  <div>
    <h6 class="mb-0" style="font-size:15px;color:${color}">
      <strong>${icon} ${msg}</strong>
    </h6>
    <span class="text-xs">${dateStr} • ${timeStr}</span>
  </div>
</li>`);
            });
        }

        // ====== READINGS – update cards & config ======
        async function refreshReadings() {
            try {
                const res = await fetch(window.ESP32_API.readings, { cache: 'no-store' });
                if (!res.ok) return;

                const j = await res.json();

                if (elFluidRead) elFluidRead.textContent = j.fluid_ml;
                elFlowRead.textContent = j.flow.toFixed(1);
                elDpmRead.textContent  = j.dpm;
                elBlkRead.textContent  = boolToOnOff(j.blocked);

                if (!isEditing) {
                    const flowExpected = (j.flow_expected ?? j.flow);
                    elFlowCfg.textContent = flowExpected.toFixed(1);
                    elDpmView.textContent = j.expected;
                    elDpmIn.value         = j.expected;
                    elBlkView.textContent = boolToOnOff(j.blocked);
                }
            } catch (e) {
                console.error('Bed 2 refresh error:', e);
            }
        }

        // ====== INIT + POLLING ======
        loadNotifications();
        refreshReadings();
        setInterval(refreshReadings,   1500);  // keep cards live
        setInterval(loadNotifications, 1500);  // keep notifs in sync

        // ====== DRIP-RATE EDIT (web → ESP32 only) ======
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();
                isEditing = true;
                const f = btn.dataset.field;
                document.getElementById(f + '-view').style.display = 'none';
                document.getElementById(f + '-edit').style.display = 'flex';
                document.getElementById(f + '-input').focus();
            });
        });

        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                isEditing = false;
                const f = btn.dataset.field;
                document.getElementById(f + '-edit').style.display = 'none';
                document.getElementById(f + '-view').style.display = 'block';
                refreshReadings();
            });
        });

        document.querySelector('.save-btn[data-field="dripRate"]').addEventListener('click', async () => {
            isEditing = false;
            const val = parseInt(elDpmIn.value, 10);
            if (!isNaN(val)) {
                elDpmView.textContent = val;
                document.getElementById('dripRate-edit').style.display = 'none';
                document.getElementById('dripRate-view').style.display = 'block';
                try {
                    await fetch(window.ESP32_API.dripRate, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ dpm: val })
                    });
                    // Footer/global monitor will see expected change and SMS if needed.
                } catch (e) {
                    console.error(e);
                }
            }
        });

        // ====== TOGGLE BLOCKAGE (web → ESP32 only, mark origin=WEB) ======
        document
            .querySelector('.toggle-btn[data-field="tubeBlockage"]')
            .addEventListener('click', async e => {
                e.preventDefault();
                try {
                    const res = await fetch(window.ESP32_API.toggleBlockage, { method: 'POST' });
                    if (res.ok) {
                        const j = await res.json();
                        const onoff = boolToOnOff(!!j.blocked);
                        elBlkView.textContent = onoff;
                        elBlkRead.textContent = onoff;

                        // Mark that this toggle came from the WEB for bed-2
                        localStorage.setItem('iv_last_toggle_origin_bed-2', 'WEB');
                    }
                } catch (err) {
                    console.error(err);
                }
            });
    });
</script>
</body>
</html>
