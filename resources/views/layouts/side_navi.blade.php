<nav class="navbar align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0 navbar-dark" style="background:#000f3a;">
    <div class="container-fluid d-flex flex-column p-0">
        <a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0" href="#">
            <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-stethoscope"></i></div>
            <div class="sidebar-brand-text mx-3"><span>STATION 1</span></div>
        </a>
        <hr class="sidebar-divider my-0">
        <ul class="navbar-nav text-light" id="accordionSidebar">
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a id="nav-prototype" class="nav-link" href="{{ route('prototype') }}">
                    <i class="fa fa-bed"></i><span>Prototype</span>
                </a>

                <a id="nav-bed1" class="nav-link" href="{{ route('bed1') }}">
                    <i class="fa fa-bed"></i><span>Bed 1</span>
                </a>

                <a id="nav-bed2" class="nav-link" href="{{ route('bed2') }}">
                    <i class="fa fa-bed"></i><span>Bed 2</span>
                </a>

                <a id="nav-bed3" class="nav-link" href="{{ route('bed3') }}">
                    <i class="fa fa-bed"></i><span>Bed 3</span>
                </a>

                <a id="nav-bed4" class="nav-link" href="{{ route('bed4') }}">
                    <i class="fa fa-bed"></i><span>Bed 4</span>
                </a>

                <a id="nav-bed5" class="nav-link" href="{{ route('bed5') }}">
                    <i class="fa fa-bed"></i><span>Bed 5</span>
                </a>
            </li>
        </ul>

        <div class="text-center d-none d-md-inline">
            <button class="btn rounded-circle border-0" id="sidebarToggle" type="button"></button>
        </div>
    </div>
</nav>

<style>
    /* status colors (background) */
    .status-normal  { background: transparent !important; }
    .status-warn    { background: rgba(246,194,62,0.35) !important; } /* warning */
    .status-crit    { background: rgba(231,74,59,0.40) !important; }  /* critical */
    .status-dead    { background: rgba(139,0,0,0.60) !important; }    /* darker red */

    /* bed is BLOCKED (e.g., clamp closed) */
    .status-blocked { background: rgb(12, 0, 0) !important; } /* dark */
</style>

<script>
    // Map each menu item to its device base URL.
    const BED_ENDPOINTS = {
        prototype: "http://prototype.local",
        bed1:      "http://bed1.local",
        bed2:      "http://bed2.local",
        bed3:      "http://bed3.local",
        bed4:      "http://bed4.local",
        bed5:      "http://bed5.local"
    };

    const cls = ["status-normal","status-warn","status-crit","status-dead","status-blocked"];

    function setStatusClass(el, state) {
        if (!el) return;
        el.classList.remove(...cls);

        if (state === "blocked")       el.classList.add("status-blocked");
        else if (state === "dead")     el.classList.add("status-dead");
        else if (state === "crit")     el.classList.add("status-crit");
        else if (state === "warn")     el.classList.add("status-warn");
        else                           el.classList.add("status-normal");
    }

    async function pollAndColor() {
        for (const [key, base] of Object.entries(BED_ENDPOINTS)) {
            const el = document.getElementById(`nav-${key}`);
            if (!el || !base) continue;

            try {
                const res = await fetch(`${base}/readings`, { cache: 'no-store' });
                if (!res.ok) throw new Error("bad status");
                const j = await res.json();

                const isBlocked =
                    j.blocked === true ||
                    j.blockage === true ||
                    j.blockageActive === true;

                // ===== PROTOTYPE: live, non-latching logic =====
                if (key === "prototype") {
                    let state = "normal";

                    // Priority: BLOCKED > DEAD > CRIT > WARN > NORMAL
                    if (isBlocked)      state = "blocked";
                    else if (j.dead)    state = "dead";
                    else if (j.crit)    state = "crit";
                    else if (j.warn)    state = "warn";

                    setStatusClass(el, state);
                }
                // ===== BEDS 1–5: original simple priority (unchanged) =====
                else {
                    let state = "normal";
                    if (isBlocked)      state = "blocked";
                    else if (j.dead)    state = "dead";
                    else if (j.crit)    state = "crit";
                    else if (j.warn)    state = "warn";
                    setStatusClass(el, state);
                }

            } catch (e) {
                // If a bed is offline/unreachable, keep it neutral
                setStatusClass(el, "normal");
            }
        }
    }

    // Initial paint + poll every 2s
    pollAndColor();
    setInterval(pollAndColor, 2000);
</script>
