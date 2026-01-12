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

    <style>
        /* Bed status card border colors */
        .bed-status-card {
            border-top-color: #85879600;
            border-left-width: 4px;
            border-left-style: solid;
            border-left-color: transparent;
        }

        .bed-normal { border-left-color: #1cc88a !important; }  /* green  */
        .bed-warn   { border-left-color: #f6c23e !important; }  /* yellow */
        .bed-crit   { border-left-color: #e74a3b !important; }  /* red    */
        .bed-dead   { border-left-color: #6c757d !important; }  /* gray   */
    </style>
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
                    <!-- ===== System Status Overview (dynamic counts) ===== -->
                    <div class="col-lg-5 col-xl-4">
                        <div class="card shadow mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold m-0" style="color: #000f3a;">System Status Overview</h6>
                                <!-- dropdown removed -->
                            </div>
                            <div class="card-body">
                                <div class="chart-area" style="--bs-success: #1cc88a;--bs-success-rgb: 28,200,138;">
                                    <canvas id="statusChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== Time Tracker (bed 1–5 only, width based on 0–12 hrs remaining) ===== -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="fw-bold m-0" style="color: #000f3a;">&nbsp;Time Tracker</h6>
                            </div>
                            <div class="card-body">
                                <h4 class="small fw-bold">Bed 1
                                    <span class="float-end" id="tt-bed1-text">--</span>
                                </h4>
                                <div class="progress mb-4">
                                    <div id="tt-bed1-bar"
                                         class="progress-bar"
                                         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                         style="width: 0%;">
                                        <span class="visually-hidden">0%</span>
                                    </div>
                                </div>

                                <h4 class="small fw-bold">Bed 2
                                    <span class="float-end" id="tt-bed2-text">--</span>
                                </h4>
                                <div class="progress mb-4">
                                    <div id="tt-bed2-bar"
                                         class="progress-bar"
                                         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                         style="width: 0%;">
                                        <span class="visually-hidden">0%</span>
                                    </div>
                                </div>

                                <h4 class="small fw-bold">Bed 3
                                    <span class="float-end" id="tt-bed3-text">--</span>
                                </h4>
                                <div class="progress mb-4">
                                    <div id="tt-bed3-bar"
                                         class="progress-bar"
                                         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                         style="width: 0%;">
                                        <span class="visually-hidden">0%</span>
                                    </div>
                                </div>

                                <h4 class="small fw-bold">Bed 4
                                    <span class="float-end" id="tt-bed4-text">--</span>
                                </h4>
                                <div class="progress mb-4">
                                    <div id="tt-bed4-bar"
                                         class="progress-bar"
                                         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                         style="width: 0%;">
                                        <span class="visually-hidden">0%</span>
                                    </div>
                                </div>

                                <h4 class="small fw-bold">Bed 5
                                    <span class="float-end" id="tt-bed5-text">--</span>
                                </h4>
                                <div class="progress mb-4">
                                    <div id="tt-bed5-bar"
                                         class="progress-bar"
                                         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                         style="width: 0%;">
                                        <span class="visually-hidden">0%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== Bed cards 1–5 (status + left border from live status) ===== -->
                <div class="row">
                    <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                        <div id="card-bed1" class="card shadow bed-status-card py-2">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-primary fw-bold text-xs mb-1">
                                            <span style="color: rgb(0,15,58);">Bed 1</span>
                                        </div>
                                        <div class="text-dark fw-bold h5 mb-0">
                                            <span id="label-bed1" class="bed-status-text">Normal</span>
                                        </div>
                                    </div>
                                    <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                        <div id="card-bed2" class="card shadow bed-status-card py-2">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-primary fw-bold text-xs mb-1">
                                            <span style="color: rgb(0,15,58);">Bed 2</span>
                                        </div>
                                        <div class="text-dark fw-bold h5 mb-0">
                                            <span id="label-bed2" class="bed-status-text">Normal</span>
                                        </div>
                                    </div>
                                    <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                        <div id="card-bed3" class="card shadow bed-status-card py-2">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-primary fw-bold text-xs mb-1">
                                            <span style="color: rgb(0,15,58);">Bed 3</span>
                                        </div>
                                        <div class="text-dark fw-bold h5 mb-0">
                                            <span id="label-bed3" class="bed-status-text">Normal</span>
                                        </div>
                                    </div>
                                    <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                        <div id="card-bed4" class="card shadow bed-status-card py-2">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-primary fw-bold text-xs mb-1">
                                            <span style="color: rgb(0,15,58);">Bed 4</span>
                                        </div>
                                        <div class="text-dark fw-bold h5 mb-0">
                                            <span id="label-bed4" class="bed-status-text">Normal</span>
                                        </div>
                                    </div>
                                    <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3 col-xxl-2 mb-4" style="width: 225px;">
                        <div id="card-bed5" class="card shadow bed-status-card py-2">
                            <div class="card-body">
                                <div class="row g-0 align-items-center">
                                    <div class="col me-2">
                                        <div class="text-uppercase text-primary fw-bold text-xs mb-1">
                                            <span style="color: rgb(0,15,58);">Bed 5</span>
                                        </div>
                                        <div class="text-dark fw-bold h5 mb-0">
                                            <span id="label-bed5" class="bed-status-text">Normal</span>
                                        </div>
                                    </div>
                                    <div class="col-auto"><i class="fa fa-bed fa-2x text-gray-300"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        @include('layouts.footer')

    </div>

    <a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>
</div>

<!-- ===== Scripts ===== -->
<script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/chart.min.js') }}"></script>
<script src="{{ asset('js/bs-init.js') }}"></script>
<script src="{{ asset('js/theme.js') }}"></script>

<script>
    // Only beds 1–5 (NO prototype here)
    const BED_ENDPOINTS_DASH = {
        bed1: (window.BED_ENDPOINTS && window.BED_ENDPOINTS.bed1) || "http://bed1.local",
        bed2: (window.BED_ENDPOINTS && window.BED_ENDPOINTS.bed2) || "http://bed2.local",
        bed3: (window.BED_ENDPOINTS && window.BED_ENDPOINTS.bed3) || "http://bed3.local",
        bed4: (window.BED_ENDPOINTS && window.BED_ENDPOINTS.bed4) || "http://bed4.local",
        bed5: (window.BED_ENDPOINTS && window.BED_ENDPOINTS.bed5) || "http://bed5.local"
    };

    // ===== System Status Overview (Chart.js) =====
    const statusLabels = ["Normal", "Warning", "Critical", "Dead"];
    const statusColors = ["#1cc88a", "#f6c23e", "#e74a3b", "#6c757d"];

    const ctxStatus = document.getElementById("statusChart").getContext("2d");
    const statusData = {
        labels: statusLabels,
        datasets: [{
            label: "Number of beds",
            data: [0, 0, 0, 0], // [normal, warn, crit, dead]
            backgroundColor: statusColors,
            borderWidth: 1
        }]
    };

    const statusChart = new Chart(ctxStatus, {
        type: "horizontalBar",
        data: statusData,
        options: {
            maintainAspectRatio: true,
            responsive: true,
            legend: { display: false },
            scales: {
                xAxes: [{
                    ticks: { beginAtZero: true, stepSize: 1 },
                    gridLines: {
                        color: "rgba(0,0,0,0.05)",
                        zeroLineColor: "rgba(0,0,0,0.1)"
                    }
                }],
                yAxes: [{
                    gridLines: {
                        color: "rgba(0,0,0,0.05)",
                        zeroLineColor: "rgba(0,0,0,0.1)"
                    }
                }]
            }
        }
    });

    // Decide state from /readings JSON (priority)
    function getStateFromReading(j) {
        if (j.dead) return "dead";
        if (j.crit) return "crit";
        if (j.warn) return "warn";
        return "normal";
    }

    // ===== Time Tracker mapping =====
    const TIME_TRACKER_BEDS = {
        bed1: { barId: "tt-bed1-bar", textId: "tt-bed1-text" },
        bed2: { barId: "tt-bed2-bar", textId: "tt-bed2-text" },
        bed3: { barId: "tt-bed3-bar", textId: "tt-bed3-text" },
        bed4: { barId: "tt-bed4-bar", textId: "tt-bed4-text" },
        bed5: { barId: "tt-bed5-bar", textId: "tt-bed5-text" }
    };

    const PROGRESS_COLOR_CLASSES = ["bg-success", "bg-warning", "bg-danger", "bg-secondary"];

    function setTimeTrackerColorFromState(bedKey, state) {
        const info = TIME_TRACKER_BEDS[bedKey];
        if (!info) return;

        const bar = document.getElementById(info.barId);
        if (!bar) return;

        bar.classList.remove(...PROGRESS_COLOR_CLASSES);

        let cls;
        if (state === "dead")      cls = "bg-secondary"; // gray
        else if (state === "crit") cls = "bg-danger";    // red
        else if (state === "warn") cls = "bg-warning";   // yellow
        else                       cls = "bg-success";   // green

        bar.classList.add(cls);
    }

    // === Time computation (20 gtt/mL macroset) and 0–12h bar scale ===
    const DROP_FACTOR   = 20; // gtt/mL
    const MAX_HOURS_BAR = 12; // 12 hours = full bar

    function updateTimeTrackerMetrics(bedKey, dpm, remainingMl) {
        const info = TIME_TRACKER_BEDS[bedKey];
        if (!info) return;

        const textEl = document.getElementById(info.textId);
        const barEl  = document.getElementById(info.barId);
        if (!textEl || !barEl) return;

        // No data → dash + empty bar
        if (!dpm || dpm <= 0 || !remainingMl || remainingMl <= 0) {
            textEl.textContent = "—";
            barEl.style.width = "0%";
            barEl.setAttribute("aria-valuenow", "0");
            return;
        }

        // mL/hr = (DPM / DROP_FACTOR) * 60  → with 20 gtt/mL this is DPM * 3
        const mlPerHour  = (dpm / DROP_FACTOR) * 60;
        const hoursFloat = remainingMl / mlPerHour;

        // ----- TEXT LABEL -----
        const totalMinutes = Math.round(hoursFloat * 60);
        const hrs  = Math.floor(totalMinutes / 60);
        const mins = totalMinutes % 60;

        let label;
        if (hrs > 0) {
            if (mins > 0) {
                label = `${hrs} hr${hrs > 1 ? "s" : ""} and ${mins} min${mins > 1 ? "s" : ""} left`;
            } else {
                label = `${hrs} hr${hrs > 1 ? "s" : ""} left`;
            }
        } else {
            label = `${mins} min${mins > 1 ? "s" : ""} left`;
        }
        textEl.textContent = label;

        // ----- BAR WIDTH (0–12 hours scale) -----
        const clampedHours = Math.max(0, Math.min(hoursFloat, MAX_HOURS_BAR));
        const percent      = (clampedHours / MAX_HOURS_BAR) * 100;

        barEl.style.width = `${percent}%`;
        barEl.setAttribute("aria-valuenow", String(Math.round(percent)));
    }

    // ===== Bed card mapping =====
    const CARD_STATE_CLASSES = ["bed-normal", "bed-warn", "bed-crit", "bed-dead"];
    const TEXT_STATE_CLASSES = ["text-success", "text-warning", "text-danger", "text-secondary"];

    function setCardFromState(bedKey, state) {
        const card  = document.getElementById(`card-${bedKey}`);
        const label = document.getElementById(`label-${bedKey}`);
        if (!card || !label) return;

        card.classList.remove(...CARD_STATE_CLASSES);
        label.classList.remove(...TEXT_STATE_CLASSES);

        let cardCls, textCls, textLabel;
        if (state === "dead") {
            cardCls = "bed-dead";
            textCls = "text-secondary";
            textLabel = "Dead";
        } else if (state === "crit") {
            cardCls = "bed-crit";
            textCls = "text-danger";
            textLabel = "Critical";
        } else if (state === "warn") {
            cardCls = "bed-warn";
            textCls = "text-warning";
            textLabel = "Warning";
        } else {
            cardCls = "bed-normal";
            textCls = "text-success";
            textLabel = "Normal";
        }

        card.classList.add(cardCls);
        label.classList.add(textCls);
        label.textContent = textLabel;
    }

    async function refreshSystemStatusOverview() {
        let counts = { normal: 0, warn: 0, crit: 0, dead: 0 };

        for (const [key, base] of Object.entries(BED_ENDPOINTS_DASH)) {
            if (!base) continue;

            try {
                const res = await fetch(`${base}/readings`, { cache: "no-store" });
                if (!res.ok) throw new Error("bad status");
                const j = await res.json();

                const state = getStateFromReading(j);

                // Update chart counts
                if (state === "dead")      counts.dead++;
                else if (state === "crit") counts.crit++;
                else if (state === "warn") counts.warn++;
                else                       counts.normal++;

                // Colors
                setTimeTrackerColorFromState(key, state);
                setCardFromState(key, state);

                // Extract DPM & fluid remaining from your JSON
                const dpm =
                    j.dpm ??
                    j.currentDpm ??
                    j.current_dpm ??
                    j.dropsPerMinute ??
                    0;

                const remainingMl =
                    j.fluidRemainingMl ??
                    j.fluid_ml ??
                    j.remaining_ml ??
                    j.volumeRemainingMl ??
                    0;

                updateTimeTrackerMetrics(key, dpm, remainingMl);

            } catch (e) {
                // Optional: treat offline as dead
                // counts.dead++;
                // setTimeTrackerColorFromState(key, "dead");
                // setCardFromState(key, "dead");
                // updateTimeTrackerMetrics(key, 0, 0);
            }
        }

        statusChart.data.datasets[0].data = [
            counts.normal,
            counts.warn,
            counts.crit,
            counts.dead
        ];
        statusChart.update();
    }

    // Initial load + refresh every 5 seconds
    refreshSystemStatusOverview();
    setInterval(refreshSystemStatusOverview, 5000);
</script>

</body>
</html>
