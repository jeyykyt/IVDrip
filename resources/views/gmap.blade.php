<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>PH Alerts + Bulb Markers (Blade, classic markers)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        :root { --red-ext:#b91c1c; --red-sev:#dc2626; --orange:#f97316; }
        html,body { height:100%; }
        body{margin:0;font:14px system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#0b0b0b}
        .wrap{padding:14px;background:#fff}
        #map{height:80vh;width:100%;border-radius:12px;overflow:hidden}
        .toolbar{display:flex;gap:12px;align-items:center;margin:10px 0}
        .toolbar label{display:inline-flex;gap:6px;align-items:center}
        .legend{margin-left:auto}
        .legend > span{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:6px;vertical-align:middle}
        .banner{display:none;padding:8px 12px;border-radius:10px;background:#fee2e2;border:1px solid #fecaca;margin-bottom:8px}
    </style>
</head>
<body>
<div class="wrap">
    <!-- Banner: lights up when map center is inside any visible alert polygon -->
    <div class="banner" id="insideMsg">⚠️ You’re inside a bad-weather area</div>

    <div class="toolbar">
        <label><input type="checkbox" id="showExtreme" checked> Extreme</label>
        <label><input type="checkbox" id="showSevere"  checked> Severe</label>
        <label><input type="checkbox" id="showModerate" checked> Moderate</label>

        <div class="legend">
            <span style="background:var(--red-ext)"></span>Extreme&nbsp;&nbsp;
            <span style="background:var(--red-sev)"></span>Severe&nbsp;&nbsp;
            <span style="background:var(--orange)"></span>Moderate
        </div>
    </div>

    <div id="map"></div>
</div>

<script>
    // === Bulb markers (edit/expand freely) ===
    const PLACES = [
        {name:'Iligan City',       lat: 8.2280,  lng:124.2452,  note:'Advisory: Heavy rain likely near coastal/river areas.'},
        {name:'Cagayan de Oro',    lat: 8.4542,  lng:124.6319,  note:'Gusty winds expected; watch riverbanks.'},
        {name:'Davao City',        lat: 7.1907,  lng:125.4553,  note:'Severe thunderstorms possible this afternoon.'},
        {name:'Cebu City',         lat:10.3157,  lng:123.8854,  note:'Steady showers; slippery upland roads.'},
        {name:'Manila',            lat:14.5995,  lng:120.9842,  note:'Urban flooding in low-lying streets during downpours.'},
        {name:'Baguio City',       lat:16.4023,  lng:120.5960,  note:'Fog + light rain; reduced visibility.'},
        {name:'Iloilo City',       lat:10.7202,  lng:122.5621,  note:'Intermittent rain, localized flooding possible.'},
        {name:'Zamboanga City',    lat: 6.9214,  lng:122.0790,  note:'Showers with isolated thunderstorms.'},
        {name:'General Santos',    lat: 6.1164,  lng:125.1716,  note:'Windy with scattered clouds; brief heavy rain.'},
        {name:'Tacloban City',     lat:11.2445,  lng:125.0010,  note:'Coastal areas should watch for strong squalls.'},
        {name:'Naga City (CamSur)',lat:13.6218,  lng:123.1948,  note:'Light to moderate rain in the afternoon.'},
        {name:'Tagbilaran (Bohol)',lat: 9.6477,  lng:123.8556,  note:'Overcast with passing showers.'}
    ];

    // Visibility state for polygon severities
    const visible = { extreme: true, severe: true, moderate: true };

    // Globals
    let map, info;
    let polyIndex = [];   // [{poly: google.maps.Polygon, severity:'extreme'|'severe'|'moderate'}]
    let bulbMarkers = [];

    function initMap(){
        map = new google.maps.Map(document.getElementById('map'), {
            center: {lat: 9.9, lng: 124.2}, // PH view
            zoom: 6,
            mapTypeId: 'hybrid',  // satellite + labels
            mapTypeControl: true
        });
        info = new google.maps.InfoWindow();

        // 1) Load alert polygons from public/alerts.geojson
        map.data.loadGeoJson('/alerts.geojson', {}, () => {
            const bounds = new google.maps.LatLngBounds();
            map.data.forEach(f => expandBounds(bounds, f));
            if (!bounds.isEmpty()) map.fitBounds(bounds);

            buildPolyIndexFromData();
            checkInsideAny();
        });

        // 2) Style polygons by severity + toggles
        map.data.setStyle(f => {
            const sev = (f.getProperty('severity')||'').toLowerCase();
            const col = sev==='extreme' ? '#b91c1c' : sev==='severe' ? '#dc2626' : '#f97316';
            const on  = visible[sev] ?? true;
            return {
                fillColor: col,
                fillOpacity: on ? 0.20 : 0.0,
                strokeColor: col,
                strokeOpacity: on ? 0.90 : 0.0,
                strokeWeight: 2
            };
        });

        // 3) Polygon click → info
        map.data.addListener('click', (e) => {
            const p   = e.feature.getProperty('place') || 'Area';
            const sev = (e.feature.getProperty('severity')||'').toUpperCase();
            const head= e.feature.getProperty('headline') || '';
            const desc= e.feature.getProperty('description') || '';
            const eff = e.feature.getProperty('effective') || '';
            const exp = e.feature.getProperty('expires') || '';
            info.setContent(`
          <div style="min-width:220px">
            <b>${p}</b><br>
            <span>${head}</span><br>
            <small>Severity: <b>${sev}</b></small><br>
            <small>Effective: ${eff}</small><br>
            <small>Expires: ${exp}</small>
            <div style="margin-top:6px">${desc}</div>
          </div>
        `);
            info.setPosition(e.latLng);
            info.open(map);
        });

        // 4) 💡 markers using classic google.maps.Marker (no extra library)
        addBulbMarkers(PLACES);

        // Re-check banner after map movement
        map.addListener('idle', checkInsideAny);

        // Toggle handlers
        document.getElementById('showExtreme').onchange = (e) => { visible.extreme  = e.target.checked; restyle(); };
        document.getElementById('showSevere').onchange  = (e) => { visible.severe   = e.target.checked; restyle(); };
        document.getElementById('showModerate').onchange= (e) => { visible.moderate = e.target.checked; restyle(); };
    }

    // === Helpers ===
    function addBulbMarkers(list){
        list.forEach(place => {
            const m = new google.maps.Marker({
                map,
                position: {lat: place.lat, lng: place.lng},
                title: place.name,
                // Emoji label (keeps us on classic markers)
                label: { text: '💡', color: '#111', fontSize: '16px', fontWeight: '700' },
                zIndex: google.maps.Marker.MAX_ZINDEX + 1
            });
            m.addListener('click', () => openPlaceInfo(place, m));
            bulbMarkers.push(m);
        });
    }

    function openPlaceInfo(place, anchor){
        info.setContent(`
        <div style="min-width:200px">
          <b>${place.name}</b><br>
          <div style="margin-top:6px">${place.note || ''}</div>
          <small>Lat: ${place.lat.toFixed(4)}, Lng: ${place.lng.toFixed(4)}</small>
        </div>
      `);
        info.open({ anchor, map });
    }

    function buildPolyIndexFromData(){
        polyIndex = [];
        map.data.toGeoJson(fc => {
            (fc.features || []).forEach(feat => {
                const sev = (feat.properties?.severity || '').toLowerCase();
                const g = feat.geometry; if (!g) return;

                const addPoly = (rings) => {
                    const outer = (rings && rings[0]) ? rings[0] : null;
                    if (!outer) return;
                    const path = outer.map(([lng,lat]) => ({lat, lng}));
                    const poly = new google.maps.Polygon({ paths: path });
                    polyIndex.push({ poly, severity: sev || 'moderate' });
                };

                if (g.type === 'Polygon') addPoly(g.coordinates);
                else if (g.type === 'MultiPolygon') g.coordinates.forEach(r => addPoly(r));
            });
        });
    }

    function checkInsideAny(){
        const banner = document.getElementById('insideMsg');
        if (!banner || !polyIndex.length) { if (banner) banner.style.display='none'; return; }
        const pt = map.getCenter();
        let inside = false;
        for (const {poly, severity} of polyIndex) {
            if (visible[severity] && google.maps.geometry.poly.containsLocation(pt, poly)) { inside = true; break; }
        }
        banner.style.display = inside ? 'inline-flex' : 'none';
    }

    function expandBounds(bounds, feature){
        const g = feature.getGeometry();
        g && g.forEachLatLng && g.forEachLatLng(latlng => bounds.extend(latlng));
    }

    function restyle(){ map.data.setStyle(map.data.getStyle()); checkInsideAny(); }
</script>

<!-- Keep only the geometry library (matches your working page) -->
<script async
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBoZXZN1fRd6SyAeTWOLR4PdPS9hXRQRGA&libraries=geometry&callback=initMap">
</script>
</body>
</html>
