<script>
    document.addEventListener('DOMContentLoaded', () => {
        // ========= Lock: only ONE global monitor tab =========
        const LOCK_KEY = 'iv_global_monitor_lock';

        if (localStorage.getItem(LOCK_KEY) === '1') {
            console.log('[IV Monitor] Another tab is already the master. Skipping monitor here.');
            return;
        }

        localStorage.setItem(LOCK_KEY, '1');
        window.addEventListener('beforeunload', () => {
            if (localStorage.getItem(LOCK_KEY) === '1') {
                localStorage.removeItem(LOCK_KEY);
            }
        });

        // ========= Bed config =========
        // Includes prototype as bed-0 (prototype.local)
        const BEDS = [0, 1, 2, 3, 4, 5];

        const BED_HOST = {
            0: 'http://prototype.local',  // PROTOTYPE hardware
            1: 'http://bed1.local',
            2: 'http://bed2.local',
            3: 'http://bed3.local',
            4: 'http://bed4.local',
            5: 'http://bed5.local',
        };

        // Notification queues (for each bed page's <ul id="notifications">)
        const NOTIF_KEY = {
            0: 'iv_notifications_prototype', // prototype page key (bed-0)
            1: 'iv_notifications',
            2: 'iv_notifications_bed2',
            3: 'iv_notifications_bed3',
            4: 'iv_notifications_bed4',
            5: 'iv_notifications_bed5',
        };

        // Per-bed state storage (last known hardware state)
        const STATE_KEY = {
            0: 'iv_state_prototype',
            1: 'iv_state_bed1',
            2: 'iv_state_bed2',
            3: 'iv_state_bed3',
            4: 'iv_state_bed4',
            5: 'iv_state_bed5',
        };

        // Laravel endpoint → IvAlertController@store
        const IV_ALERT_URL = '/api/iv-alert';

        // ========= State helpers =========
        function defaultState() {
            return {
                initialized: false,   // have we seen a valid reading yet?
                warn:       false,
                crit:       false,
                dead:       false,
                blocked:    false,
                expected:   null,
                reset:      false,
            };
        }

        function loadState(bed) {
            const raw = localStorage.getItem(STATE_KEY[bed]);
            if (!raw) return defaultState();
            try {
                const parsed = JSON.parse(raw);
                return Object.assign(defaultState(), parsed);
            } catch (e) {
                console.warn('Bad state JSON for bed', bed, e);
                return defaultState();
            }
        }

        function saveState(bed, st) {
            localStorage.setItem(STATE_KEY[bed], JSON.stringify(st));
        }

        function markOffline(bed) {
            const st = defaultState();
            saveState(bed, st);
            state[bed] = st;
        }

        const state = {};
        BEDS.forEach(bed => {
            state[bed] = loadState(bed);
        });

        // ========= Notifications helper (with de-dupe) =========
        function pushNotif(bed, type, extra = {}) {
            const key = NOTIF_KEY[bed];
            if (!key) return;

            let list = JSON.parse(localStorage.getItem(key) || '[]');
            const now = Date.now();

            const last = list[0];
            // If last notif has same type within last 3 seconds → skip
            if (last && last.type === type && (now - last.time) < 3000) {
                return;
            }

            list.unshift({
                type,
                time: now,
                ...extra,
            });

            if (list.length > 100) list.pop();
            localStorage.setItem(key, JSON.stringify(list));
        }

        // ========= Send SMS to Laravel → Semaphore =========
        async function sendAlert(payload) {
            try {
                const res = await fetch(IV_ALERT_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });
                await res.json().catch(() => null);
            } catch (err) {
                console.error('IV alert error', err);
            }
        }

        // ========= Poll one bed =========
        async function pollBed(bed) {
            const base = BED_HOST[bed];
            if (!base) return;

            try {
                const res = await fetch(`${base}/readings`, { cache: 'no-store' });

                if (!res.ok) {
                    markOffline(bed);
                    return;
                }

                const j = await res.json();

                const prev = state[bed];
                const cur = {
                    initialized: true,
                    warn:    !!j.warn,
                    crit:    !!j.crit,
                    dead:    !!j.dead,
                    blocked: !!j.blocked,
                    expected: (typeof j.expected === 'number') ? j.expected : prev.expected,
                    reset:   !!j.reset,
                };

                const deviceId = `bed-${bed}`;  // includes "bed-0" for prototype
                const tubeStr  = cur.blocked ? 'BLOCKED' : 'UNBLOCKED';

                // ---- First valid reading EVER or after being offline → baseline only ----
                if (!prev.initialized) {
                    state[bed] = cur;
                    saveState(bed, cur);
                    return;
                }

                // ---- Level transitions ----
                if (cur.dead && !prev.dead) {
                    pushNotif(bed, 'dead');
                    await sendAlert({
                        device_id:    deviceId,
                        status:       'LEVEL_DEAD',
                        dpm:          j.dpm,
                        fluid_ml:     j.fluid_ml,
                        expected_dpm: cur.expected,
                        tube:         tubeStr,
                    });
                }

                if (cur.crit && !prev.crit) {
                    pushNotif(bed, 'crit');
                    await sendAlert({
                        device_id:    deviceId,
                        status:       'LEVEL_CRITICAL',
                        dpm:          j.dpm,
                        fluid_ml:     j.fluid_ml,
                        expected_dpm: cur.expected,
                        tube:         tubeStr,
                    });
                }

                if (cur.warn && !prev.warn) {
                    pushNotif(bed, 'warn');
                    await sendAlert({
                        device_id:    deviceId,
                        status:       'LEVEL_WARNING',
                        dpm:          j.dpm,
                        fluid_ml:     j.fluid_ml,
                        expected_dpm: cur.expected,
                        tube:         tubeStr,
                    });
                }

                // ---- Tube blocked / unblocked ----
                if (cur.blocked !== prev.blocked) {
                    pushNotif(bed, cur.blocked ? 'blocked' : 'unblocked');

                    // Decide origin: WEB if a bed/prototype page set the flag, else HW
                    const originKey = `iv_last_toggle_origin_bed-${bed}`;
                    let origin = localStorage.getItem(originKey) || 'HW';
                    // once used, clear it so it doesn't affect future hardware toggles
                    localStorage.removeItem(originKey);

                    let status;
                    if (origin === 'WEB') {
                        status = cur.blocked ? 'BLOCKED_WEB' : 'UNBLOCKED_WEB';
                    } else {
                        status = cur.blocked ? 'BLOCKED_HW' : 'UNBLOCKED_HW';
                    }

                    await sendAlert({
                        device_id:    deviceId,
                        status:       status,
                        dpm:          j.dpm,
                        fluid_ml:     j.fluid_ml,
                        expected_dpm: cur.expected,
                        tube:         tubeStr,
                    });
                }

                // ---- Expected DPM changed (keypad or web) ----
                if (cur.expected != null && cur.expected !== prev.expected) {
                    pushNotif(bed, 'expected', { value: cur.expected });
                    await sendAlert({
                        device_id:    deviceId,
                        status:       'EXPECTED_CHANGED',
                        dpm:          j.dpm,
                        fluid_ml:     j.fluid_ml,
                        expected_dpm: cur.expected,
                        tube:         tubeStr,
                    });
                }

                // ---- Reset flag (THIS INCLUDES bed-0 / prototype) ----
                if (cur.reset && !prev.reset) {
                    pushNotif(bed, 'reset');
                    await sendAlert({
                        device_id:    deviceId,
                        status:       'SYSTEM_RESET',
                        dpm:          j.dpm,
                        fluid_ml:     j.fluid_ml,
                        expected_dpm: cur.expected,
                        tube:         tubeStr,
                    });
                }

                // Save new state
                state[bed] = cur;
                saveState(bed, cur);

            } catch (err) {
                console.warn(`pollBed(${bed}) failed`, err);
                markOffline(bed);
            }
        }

        // ========= Global polling loop =========
        setInterval(() => {
            BEDS.forEach(pollBed);
        }, 1500);
    });
</script>
