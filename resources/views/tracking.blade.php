<x-app>

    <style>
        #map {
            z-index: 1;
            font-family: inherit;
        }

        #map .leaflet-popup-content-wrapper {
            border-radius: 16px;
            color: var(--color-ink);
            font-family: inherit;
            font-weight: 700;
        }

        #map .leaflet-control-zoom {
            border: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(59, 36, 24, .12);
        }

        #map .leaflet-control-zoom a {
            color: var(--color-ink);
        }

        .stop-list {
            scrollbar-width: thin;
            scrollbar-color: var(--color-line) transparent;
        }
    </style>

    <section class="relative min-h-screen overflow-hidden pt-28 pb-16">

        {{-- Background pattern --}}
        <svg class="pointer-events-none absolute inset-x-0 top-0 h-80 w-full opacity-40"
            aria-hidden="true">
            <defs>
                <pattern id="tracking-zellige" width="72" height="72"
                    patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="#D9A441" stroke-width="1.2"
                        opacity=".35">
                        <rect x="14" y="14" width="44" height="44" />
                        <rect x="14" y="14" width="44" height="44"
                            transform="rotate(45 36 36)" />
                        <circle cx="36" cy="36" r="6" />
                    </g>
                </pattern>
            </defs>

            <rect width="100%" height="100%"
                fill="url(#tracking-zellige)" />
        </svg>

        <div class="pointer-events-none absolute inset-x-0 top-0 h-80
                    bg-linear-to-b from-transparent to-sand">
        </div>

        <div class="relative mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-12">

            {{-- Back link --}}
            <a href="{{ route('home') }}#start"
                class="mb-6 inline-flex items-center gap-2 text-sm
                       font-bold text-clay transition hover:text-clay-dark">

                <svg class="size-4" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m12 19-7-7 7-7M5 12h14" />
                </svg>

                Toutes les lignes
            </a>

            {{-- ================= PAGE HEADER ================= --}}

            <div class="mb-8 flex flex-wrap items-center
                        justify-between gap-5">

                <div class="flex items-center gap-4 sm:gap-5">

                    {{-- Bus number --}}
                    <div class="flex size-20 shrink-0 flex-col
                                items-center justify-center rounded-3xl
                                bg-clay text-white shadow-lg
                                shadow-clay/20 sm:size-24">

                        <span class="text-xs font-bold tracking-widest
                                     text-white/80">
                            LIGNE
                        </span>

                        <span class="text-4xl font-extrabold leading-none
                                     sm:text-5xl">
                            {{ $bus->n_bus }}
                        </span>

                    </div>

                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight
                                   text-ink sm:text-4xl">
                            Suivi du bus
                            <span class="text-clay">{{ $bus->n_bus }}</span>
                        </h1>

                        <p class="mt-2 text-sm text-ink-soft sm:text-base">
                            Suivez la position de votre bus en temps réel.
                        </p>
                    </div>

                </div>

                {{-- Connection status --}}
                <div id="connection-status"
                    class="inline-flex items-center gap-2 rounded-full
                           bg-cream px-4 py-2.5 text-sm font-bold text-bronze"
                    role="status" aria-live="polite">

                    <span id="connection-dot"
                        class="size-2 rounded-full bg-ochre">
                    </span>

                    <span id="connection-text">
                        Connexion en cours...
                    </span>

                </div>

            </div>

            {{-- ================= MAIN GRID ================= --}}

            <div class="grid items-start gap-6
                        lg:grid-cols-[minmax(0,1fr)_320px]">

                {{-- ================= MAP CARD ================= --}}

                <div class="min-w-0 overflow-hidden rounded-3xl
                            border border-line/60 bg-white
                            shadow-[0_8px_24px_rgba(59,36,24,.08)]">

                    {{-- Map header --}}
                    <div class="flex flex-wrap items-center
                                justify-between gap-4 p-5 sm:px-6">

                        <div class="flex items-center gap-3">

                            <div class="flex size-11 items-center
                                        justify-center rounded-2xl
                                        bg-cream text-clay">

                                <svg class="size-6" fill="none"
                                    stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>

                            </div>

                            <div>
                                <h2 class="text-lg font-extrabold text-ink">
                                    Carte du trajet
                                </h2>

                                <p class="text-xs text-ink-soft">
                                    Marrakech, Maroc
                                </p>
                            </div>

                        </div>

                        {{-- Map legend --}}
                        <div class="flex items-center gap-4
                                    text-sm font-bold text-ink-soft">

                            <div class="flex items-center gap-2">
                                <span class="h-1 w-5 rounded-full bg-blue-600"></span>
                                Aller
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="h-1 w-5 rounded-full bg-red-600"></span>
                                Retour
                            </div>

                        </div>

                    </div>

                    {{-- Map --}}
                    <div class="relative mx-2 sm:mx-3">

                        <div id="map"
                            class="h-[420px] w-full rounded-2xl
                                   bg-cream sm:h-[500px] lg:h-[540px]">
                        </div>

                        {{-- Floating map controls --}}
                        <div class="absolute bottom-10 right-3 z-[500]
                                    flex flex-col gap-2">

                            {{-- Fit route --}}
                            <button type="button" id="fitRouteBtn"
                                title="Afficher tout le trajet"
                                aria-label="Afficher tout le trajet"
                                class="flex size-11 items-center justify-center
                                       rounded-xl bg-white text-ink
                                       shadow-lg transition hover:bg-cream
                                       hover:text-clay">

                                <svg class="size-5" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8 3H5a2 2 0 0 0-2 2v3
                                           m13-5h3a2 2 0 0 1 2 2v3
                                           M3 16v3a2 2 0 0 0 2 2h3
                                           m13-5v3a2 2 0 0 1-2 2h-3" />

                                </svg>
                            </button>

                            {{-- User location --}}
                            <button type="button" id="locateBtn"
                                title="Ma position"
                                aria-label="Afficher ma position"
                                class="flex size-11 items-center justify-center
                                       rounded-xl bg-clay text-white
                                       shadow-lg shadow-clay/20
                                       transition hover:bg-clay-dark">

                                <svg class="size-5" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">

                                    <circle cx="12" cy="12" r="8" />
                                    <circle cx="12" cy="12" r="3" />

                                    <path stroke-linecap="round"
                                        d="M12 2v2m0 16v2M2 12h2m16 0h2" />

                                </svg>
                            </button>

                        </div>

                    </div>

                    {{-- Map footer --}}
                    <div class="flex flex-wrap items-center justify-between
                                gap-3 px-5 py-4 text-xs sm:text-sm">

                        <div class="flex items-center gap-2 text-ink-soft">

                            <svg class="size-4 text-palm" fill="none"
                                stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 12h4l3-8 4 16 3-8h4" />

                            </svg>

                            <span id="tracking-message">
                                En attente de la position du bus...
                            </span>

                        </div>

                        <div class="font-semibold text-ink-soft">
                            <span id="last-update">Aucune mise à jour</span>
                        </div>

                    </div>

                </div>

                {{-- ================= SIDEBAR ================= --}}

                <aside class="min-w-0 space-y-5">

                    {{-- Bus stops --}}
                    <div class="overflow-hidden rounded-3xl border
                                border-line/60 bg-white
                                shadow-[0_8px_24px_rgba(59,36,24,.08)]">

                        <div class="p-5">

                            <div class="mb-5 flex items-center
                                        justify-between">

                                <div>
                                    <h2 class="text-xl font-extrabold text-ink">
                                        Les arrêts
                                    </h2>

                                    <p class="mt-1 text-sm text-ink-soft">
                                        Itinéraire de la ligne
                                        {{ $bus->n_bus }}
                                    </p>
                                </div>

                                <div class="flex size-11 items-center
                                            justify-center rounded-2xl
                                            bg-cream text-clay">

                                    @include('partials.icon-bus', ['size' => 24])

                                </div>

                            </div>

                            {{-- Direction tabs --}}
                            <div class="flex gap-1.5 rounded-2xl
                                        bg-sand p-1.5"
                                role="group"
                                aria-label="Direction du trajet">

                                <button type="button"
                                    id="allerTab"
                                    aria-pressed="true"
                                    class="direction-tab flex flex-1
                                           items-center justify-center gap-2
                                           rounded-xl bg-white px-3 py-3
                                           text-sm font-extrabold
                                           text-blue-600 shadow-sm">

                                    <svg class="size-4" fill="none"
                                        stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5 12h14m-7-7 7 7-7 7" />
                                    </svg>

                                    Aller
                                </button>

                                <button type="button"
                                    id="retourTab"
                                    aria-pressed="false"
                                    class="direction-tab flex flex-1
                                           items-center justify-center gap-2
                                           rounded-xl px-3 py-3 text-sm
                                           font-extrabold text-ink-soft">

                                    <svg class="size-4" fill="none"
                                        stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M19 12H5m7-7-7 7 7 7" />
                                    </svg>

                                    Retour
                                </button>

                            </div>

                        </div>

                        {{-- Dynamic stops list --}}
                        <div id="stops-list"
                            class="stop-list max-h-[390px]
                                   overflow-y-auto px-5 pb-5">

                            <p class="py-5 text-center text-sm text-ink-soft">
                                Chargement des arrêts...
                            </p>

                        </div>

                        <div class="border-t border-line/60
                                    bg-sand/40 px-5 py-4">

                            <div class="flex items-center justify-between">

                                <span class="text-sm font-semibold text-ink-soft">
                                    Nombre d'arrêts
                                </span>

                                <span id="stops-count"
                                    class="rounded-lg bg-cream px-3 py-1
                                           text-sm font-extrabold text-bronze">
                                    0
                                </span>

                            </div>

                        </div>

                    </div>

                    {{-- Tracking information --}}
                    <div class="flex items-start gap-3 rounded-3xl
                                border border-line bg-cream/70 p-5">

                        <svg class="mt-0.5 size-5 shrink-0 text-bronze"
                            fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round"
                                d="M12 11v5m0-8h.01" />
                        </svg>

                        <div>
                            <h3 class="font-extrabold text-bronze">
                                Bon à savoir
                            </h3>

                            <p class="mt-1 text-sm leading-relaxed text-ink-soft">
                                Sélectionnez un arrêt pour le localiser
                                sur la carte. La position du bus est
                                actualisée lorsque de nouvelles données
                                sont disponibles.
                            </p>
                        </div>

                    </div>

                </aside>

            </div>

        </div>

    </section>

    {{-- ================= GEOLOCATION MODAL ================= --}}

    <dialog id="geoModal"
        class="fixed inset-0 m-auto w-[90%] max-w-md rounded-3xl
               bg-white p-7 text-center text-ink
               shadow-2xl backdrop:bg-night/60
               backdrop:backdrop-blur-sm">

        <div class="mx-auto mb-5 flex size-20 items-center
                    justify-center rounded-3xl bg-cream text-clay">

            <svg class="size-10" fill="none" stroke="currentColor"
                stroke-width="1.7" viewBox="0 0 24 24">

                <circle cx="12" cy="12" r="8" />
                <circle cx="12" cy="12" r="3" />

                <path stroke-linecap="round"
                    d="M12 2v2m0 16v2M2 12h2m16 0h2" />

            </svg>

        </div>

        <h2 class="mb-3 text-2xl font-extrabold">
            Activez votre localisation
        </h2>

        <p class="mb-7 leading-relaxed text-ink-soft">
            Autorisez l'accès à votre position pour vous
            localiser sur la carte et repérer les arrêts à proximité.
        </p>

        <button type="button" id="retryGeoBtn"
            class="w-full rounded-2xl bg-clay px-6 py-3.5
                   font-extrabold text-white transition
                   hover:bg-clay-dark">

            Réessayer

        </button>

        <button type="button" id="closeGeoBtn"
            class="mt-3 w-full rounded-2xl bg-sand px-6 py-3.5
                   font-bold text-ink-soft transition hover:bg-cream">

            Continuer sans localisation

        </button>

    </dialog>

    {{-- ================= LEAFLET ================= --}}

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        let map;
        let userMarker;
        let routeBounds;
        let pusher;
        let lastUpdateAt = null;

        const busMarkers = {};
        const stopMarkers = new Map();

        const busId = @json($bus->id);

        const stopCoordinates = @json(
            $bus->stops->sortBy('stop_order')->values()
        );

        const routes = {
            aller: [],
            retour: []
        };

        const busIcon = L.icon({
            iconUrl: @json(asset('bus.png')),
            iconSize: [36, 36],
            iconAnchor: [18, 18],
            popupAnchor: [0, -18]
        });

        const stopIcon = L.icon({
            iconUrl: @json(asset('bus-stop.png')),
            iconSize: [14, 14],
            iconAnchor: [7, 7],
            popupAnchor: [0, -8]
        });

        // Validate coordinates before adding markers.
        function getCoordinates(latitude, longitude) {

            if (
                latitude === null || longitude === null ||
                latitude === undefined || longitude === undefined ||
                String(latitude).trim() === '' ||
                String(longitude).trim() === ''
            ) {
                return null;
            }

            const lat = Number(latitude);
            const lng = Number(longitude);

            if (
                !Number.isFinite(lat) ||
                !Number.isFinite(lng) ||
                Math.abs(lat) > 90 ||
                Math.abs(lng) > 180
            ) {
                return null;
            }

            return [lat, lng];
        }

        // Safe popup content.
        function popupContent(text) {
            const element = document.createElement('span');
            element.textContent = text;
            return element;
        }

        // ================= INITIALIZE MAP =================

        function initializeMap() {

            if (map) return;

            // Marrakech default center.
            map = L.map('map').setView([31.6295, -7.9811], 13);

            L.tileLayer(
                'https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }
            ).addTo(map);

            drawStops();

            renderStops('aller');

            fitRoute();

            // Refresh Leaflet when its container changes size.
            if (typeof ResizeObserver !== 'undefined') {
                new ResizeObserver(() => {
                    map.invalidateSize();
                }).observe(document.getElementById('map'));
            }
        }

        // ================= BUS STOPS =================

        function drawStops() {

            routeBounds = L.latLngBounds([]);

            stopCoordinates.forEach((stop) => {

                const coordinates = getCoordinates(
                    stop.latitude,
                    stop.longitude
                );

                if (!coordinates) return;

                if (!['aller', 'retour'].includes(stop.direction)) {
                    return;
                }

                routes[stop.direction].push(coordinates);

                const marker = L.marker(coordinates, {
                        icon: stopIcon
                    })
                    .addTo(map)
                    .bindPopup(popupContent(stop.name || 'Arrêt'));

                stopMarkers.set(stop, marker);

                routeBounds.extend(coordinates);
            });

            L.polyline(routes.aller, {
                color: '#2563EB',
                weight: 5,
                opacity: 0.85,
                lineJoin: 'round'
            }).addTo(map);

            L.polyline(routes.retour, {
                color: '#DC2626',
                weight: 5,
                opacity: 0.85,
                lineJoin: 'round'
            }).addTo(map);
        }

        // ================= FIT ROUTE =================

        function fitRoute() {

            if (routeBounds && routeBounds.isValid()) {

                map.fitBounds(routeBounds, {
                    padding: [35, 35],
                    maxZoom: 16
                });

            }
        }

        // ================= STOPS SIDEBAR =================

        function renderStops(direction) {

            const container = document.getElementById('stops-list');

            const filteredStops = stopCoordinates.filter(
                stop => stop.direction === direction
            );

            const color = direction === 'aller' ?
                '#2563EB' :
                '#DC2626';

            container.replaceChildren();

            container.scrollTop = 0;

            document.getElementById('stops-count').textContent =
                filteredStops.length;

            if (!filteredStops.length) {

                const empty = document.createElement('p');

                empty.className =
                    'py-8 text-center text-sm text-ink-soft';

                empty.textContent =
                    'Aucun arrêt disponible pour cet itinéraire.';

                container.appendChild(empty);

                return;
            }

            filteredStops.forEach((stop, index) => {

                const isFirst = index === 0;

                const isLast = index === filteredStops.length - 1;

                const marker = stopMarkers.get(stop);

                const button = document.createElement('button');

                button.type = 'button';

                button.className = `
                    group relative flex w-full items-center gap-3
                    rounded-xl px-2 text-left
                    transition hover:bg-sand
                    disabled:cursor-default disabled:hover:bg-transparent
                `;

                button.disabled = !marker;

                const timeline = document.createElement('span');

                timeline.className = `
                    relative flex w-6 shrink-0
                    items-center justify-center self-stretch
                `;

                const line = document.createElement('span');

                line.className =
                    'absolute left-1/2 w-0.5 -translate-x-1/2';

                line.style.backgroundColor = color;

                line.style.opacity = '0.25';

                line.style.top = isFirst ? '50%' : '0';

                line.style.bottom = isLast ? '50%' : '0';

                const dot = document.createElement('span');

                dot.className =
                    'relative z-10 size-3.5 rounded-full border-2';

                dot.style.borderColor = color;

                dot.style.backgroundColor =
                    isFirst || isLast ? color : '#FFFFFF';

                timeline.append(line, dot);

                const content = document.createElement('span');

                content.className = 'min-w-0 flex-1 py-3.5';

                const name = document.createElement('span');

                name.className =
                    'block text-sm font-bold text-ink';

                name.textContent = stop.name || 'Arrêt';

                content.appendChild(name);

                if (isFirst || isLast) {

                    const label = document.createElement('span');

                    label.className =
                        'mt-0.5 block text-xs font-medium text-ink-soft';

                    label.textContent = isFirst ?
                        'Départ' :
                        'Terminus';

                    content.appendChild(label);
                }

                button.append(timeline, content);

                button.addEventListener('click', () => {

                    if (!marker) return;

                    map.flyTo(marker.getLatLng(), 17);

                    marker.openPopup();

                    // On mobile, return to the map.
                    if (window.innerWidth < 1024) {

                        const mapElement =
                            document.getElementById('map');

                        window.scrollTo({
                            top: window.scrollY +
                                mapElement.getBoundingClientRect().top - 100,
                            behavior: window.matchMedia(
                                '(prefers-reduced-motion: reduce)'
                            ).matches ? 'auto' : 'smooth'
                        });

                    }

                });

                container.appendChild(button);

            });

        }

        // ================= DIRECTION TABS =================

        function changeDirection(direction) {

            const allerTab = document.getElementById('allerTab');

            const retourTab = document.getElementById('retourTab');

            [allerTab, retourTab].forEach(tab => {

                tab.classList.remove(
                    'bg-white',
                    'shadow-sm',
                    'text-blue-600',
                    'text-red-600'
                );

                tab.classList.add('text-ink-soft');

                tab.setAttribute('aria-pressed', 'false');

            });

            const activeTab = direction === 'aller' ?
                allerTab :
                retourTab;

            activeTab.classList.remove('text-ink-soft');

            activeTab.classList.add(
                'bg-white',
                'shadow-sm',
                direction === 'aller' ?
                'text-blue-600' :
                'text-red-600'
            );

            activeTab.setAttribute('aria-pressed', 'true');

            renderStops(direction);
        }

        // ================= GEOLOCATION =================

        function locateUser(showError = true, centerMap = true) {

            const modal = document.getElementById('geoModal');

            if (!navigator.geolocation) {

                if (showError && !modal.open) {
                    modal.showModal();
                }

                return;
            }

            navigator.geolocation.getCurrentPosition(

                function(position) {

                    const coordinates = [
                        position.coords.latitude,
                        position.coords.longitude
                    ];

                    if (userMarker) {

                        userMarker.setLatLng(coordinates);

                    } else {

                        userMarker = L.circleMarker(coordinates, {
                                radius: 9,
                                color: '#FFFFFF',
                                weight: 3,
                                fillColor: '#0A7F55',
                                fillOpacity: 1
                            })
                            .addTo(map)
                            .bindPopup('Ma position');

                    }

                    if (centerMap) {

                        map.flyTo(coordinates, 15);

                        userMarker.openPopup();

                    }

                    if (modal.open) {
                        modal.close();
                    }

                },

                function(error) {

                    console.error('Geolocation:', error);

                    if (showError && !modal.open) {
                        modal.showModal();
                    }

                },

                {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 30000
                }

            );

        }

        // ================= CONNECTION STATUS =================

        function updateConnectionStatus(state) {

            const badge = document.getElementById('connection-status');

            const dot = document.getElementById('connection-dot');

            const text = document.getElementById('connection-text');

            badge.classList.remove(
                'bg-cream',
                'text-bronze',
                'bg-palm/10',
                'text-palm',
                'bg-clay/10',
                'text-clay'
            );

            dot.classList.remove(
                'bg-ochre',
                'bg-palm',
                'bg-clay',
                'animate-pulse'
            );

            if (state === 'connected') {

                badge.classList.add('bg-palm/10', 'text-palm');

                dot.classList.add('bg-palm');

                text.textContent = 'Connecté';

            } else if (state === 'connecting') {

                badge.classList.add('bg-cream', 'text-bronze');

                dot.classList.add('bg-ochre', 'animate-pulse');

                text.textContent = 'Connexion en cours...';

            } else {

                badge.classList.add('bg-clay/10', 'text-clay');

                dot.classList.add('bg-clay');

                text.textContent = 'Hors connexion';

            }

        }

        // ================= PUSHER LIVE TRACKING =================

        function getbuslocation() {

            if (pusher) return;

            Pusher.logToConsole = false;

            const options = {
                cluster: @json(env('PUSHER_APP_CLUSTER')),
                forceTLS: window.location.protocol === 'https:',
                disableStats: true
            };

            const customHost = @json(env('PUSHER_HOST'));
            const customPort = @json(env('PUSHER_PORT'));

            if (customHost) {
                options.wsHost = customHost;
            }

            if (customPort) {
                options.wsPort = Number(customPort);
                options.wssPort = Number(customPort);
            }

            pusher = new Pusher(
                @json(env('PUSHER_APP_KEY')),
                options
            );

            pusher.connection.bind('state_change', function(states) {

                updateConnectionStatus(states.current);

                if (
                    states.current === 'unavailable' ||
                    states.current === 'disconnected' ||
                    states.current === 'failed'
                ) {

                    document.getElementById('tracking-message')
                        .textContent = 'Connexion interrompue.';

                } else if (states.current === 'connected') {

                    document.getElementById('tracking-message')
                        .textContent =
                        'En attente de la position du bus...';

                }

            });

            updateConnectionStatus(pusher.connection.state);

            const channel = pusher.subscribe(`channel${busId}`);

            channel.bind('pusher:subscription_error', function() {

                updateConnectionStatus('failed');

                document.getElementById('tracking-message')
                    .textContent = 'Suivi actuellement indisponible.';

            });

            channel.bind('event', function(data) {

                const coordinates = getCoordinates(
                    data.latitude,
                    data.longitude
                );

                if (!coordinates || data.bus_id == null) return;

                const id = String(data.bus_id);

                const number = data.num_bus;

                if (busMarkers[id]) {

                    busMarkers[id].setLatLng(coordinates);

                } else {

                    busMarkers[id] = L.marker(coordinates, {
                            icon: busIcon,
                            zIndexOffset: 1000
                        })
                        .addTo(map)
                        .bindPopup(popupContent(`Bus ${number}`));

                }

                lastUpdateAt = new Date();

                document.getElementById('tracking-message')
                    .textContent = 'Position du bus reçue';

                document.getElementById('last-update')
                    .textContent = 'Mis à jour à ' +
                    lastUpdateAt.toLocaleTimeString('fr-FR', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    });

            });

        }

        // ================= INITIALIZATION =================

        document.addEventListener('DOMContentLoaded', function() {

            initializeMap();

            try {

                getbuslocation();

            } catch (error) {

                console.error('Pusher:', error);

                updateConnectionStatus('failed');

                document.getElementById('tracking-message')
                    .textContent = 'Suivi actuellement indisponible.';

            }

            document.getElementById('allerTab')
                .addEventListener('click', () => {
                    changeDirection('aller');
                });

            document.getElementById('retourTab')
                .addEventListener('click', () => {
                    changeDirection('retour');
                });

            document.getElementById('fitRouteBtn')
                .addEventListener('click', fitRoute);

            document.getElementById('locateBtn')
                .addEventListener('click', () => {
                    locateUser();
                });

            document.getElementById('retryGeoBtn')
                .addEventListener('click', () => {

                    document.getElementById('geoModal').close();

                    locateUser();

                });

            document.getElementById('closeGeoBtn')
                .addEventListener('click', () => {

                    document.getElementById('geoModal').close();

                });

        });
    </script>

</x-app>