<x-app>
    <style>
        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: rotate(3deg) translateY(0);
            }

            50% {
                transform: rotate(3deg) translateY(-12px);
            }
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(1);
                opacity: .35;
            }

            100% {
                transform: scale(2);
                opacity: 0;
            }
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .35;
            }
        }

        .rise {
            opacity: 0;
            animation: rise .8s cubic-bezier(.2, .7, .2, 1) forwards;
        }

        .rise-1 {
            animation-delay: .05s;
        }

        .rise-2 {
            animation-delay: .15s;
        }

        .rise-3 {
            animation-delay: .25s;
        }

        .rise-4 {
            animation-delay: .35s;
        }

        .phone {
            animation: float 6s ease-in-out infinite;
        }

        .pulse-ring {
            transform-box: fill-box;
            transform-origin: center;
            animation: pulse-ring 2s ease-out infinite;
        }

        .blink {
            animation: blink 1.6s ease-in-out infinite;
        }

        /* Search tabs (active state toggled by the page script) */
        .search-tab {
            flex: 1;
            border: 0;
            font: inherit;
            font-weight: 700;
            font-size: 15px;
            padding: 12px;
            border-radius: 12px;
            background: transparent;
            color: #6B4F3F;
            cursor: pointer;
            transition: background .2s, color .2s, box-shadow .2s;
        }

        .search-tab:hover {
            color: #B8481F;
        }

        .search-tab.is-active {
            background: #fff;
            color: #B8481F;
            box-shadow: 0 2px 8px rgba(59, 36, 24, .1);
        }

        @media (prefers-reduced-motion: reduce) {
            .rise {
                opacity: 1;
                animation: none;
            }

            .phone,
            .pulse-ring,
            .blink {
                animation: none;
            }
        }
    </style>

    {{-- ============================ HERO ============================ --}}
    <section class="relative overflow-hidden">
        {{-- zellige pattern --}}
        <svg class="absolute inset-0 w-full h-full" aria-hidden="true">
            <defs>
                <pattern id="zl" width="72" height="72" patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="#D9A441" stroke-width="1.4" opacity=".35">
                        <rect x="14" y="14" width="44" height="44" />
                        <rect x="14" y="14" width="44" height="44" transform="rotate(45 36 36)" />
                        <circle cx="36" cy="36" r="6" />
                    </g>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#zl)" />
        </svg>
        <div class="absolute inset-0 bg-gradient-to-b from-sand/20 to-sand"></div>

        <div class="relative max-w-[1200px] mx-auto px-5 md:px-12 pt-32 pb-16 lg:pb-20 grid lg:grid-cols-[1.1fr_.9fr] gap-12 lg:gap-12 items-center">

            <div>
                <span class="rise rise-1 inline-flex items-center gap-2 bg-cream text-bronze font-bold text-sm px-4 py-2 rounded-full">
                    <span class="blink w-2 h-2 rounded-full bg-palm"></span>
                    Suivi en direct à Marrakech
                </span>

                <h1 class="rise rise-2 mt-6 mb-5 text-[40px] sm:text-5xl lg:text-[60px] leading-[1.05] font-extrabold tracking-tight">
                    Suivez votre bus <span class="text-clay">en temps réel</span>
                </h1>

                <p class="rise rise-3 mb-9 text-lg sm:text-[19px] leading-relaxed text-ink-soft max-w-[480px]">
                    Consultez la position exacte de votre bus, l’heure d’arrivée à votre arrêt et gagnez du temps sur chaque trajet dans la ville ocre.
                </p>

                {{-- ===== Search card (logic unchanged) ===== --}}
                <div class="rise rise-4 bg-white rounded-3xl p-3 shadow-[0_24px_48px_rgba(59,36,24,.12)] max-w-[520px]">

                    <div class="flex gap-1.5 bg-sand rounded-2xl p-1.5 mb-3.5">
                        <button type="button" id="search-by-number-btn"
                            class="search-tab {{ (!request('debut') && !request('jusqua')) ? 'is-active' : '' }}">
                            Par numéro
                        </button>
                        <button type="button" id="search-by-route-btn"
                            class="search-tab {{ (request('debut') || request('jusqua')) ? 'is-active' : '' }}">
                            Par itinéraire
                        </button>
                    </div>

                    <!-- Search by Number Form -->
                    <form action="{{route('home')}}" method="GET" id="bus-search-form" style="display: {{ (request('debut') || request('jusqua')) ? 'none' : 'block' }};">
                        <div class="flex flex-col sm:flex-row items-stretch gap-2.5 px-1 pb-1">
                            <label for="bus-input" class="flex-1 flex flex-col justify-center border-[1.5px] border-line rounded-2xl px-4 py-2 focus-within:border-clay transition-colors cursor-text">
                                <span class="text-xs font-bold text-ink-soft">Numéro du bus</span>
                                <input type="number" value="{{$bus??''}}" name="bus" id="bus-input" placeholder="Ex. 16"
                                    class="w-full border-0 outline-none bg-transparent text-lg font-bold text-ink placeholder:text-ink-soft/40 py-0.5 rounded-lg" />
                            </label>
                            <button type="submit"
                                class="bg-clay hover:bg-clay-dark active:scale-[.98] text-white font-extrabold text-[17px] rounded-2xl px-8 py-4 transition-all">
                                Rechercher
                            </button>
                        </div>
                    </form>

                    <!-- Search by Route Form -->
                    <form action="{{route('home')}}" method="GET" id="route-search-form-select" style="display: {{ (request('debut') || request('jusqua')) ? 'block' : 'none' }};">
                        <div class="flex flex-col sm:flex-row items-stretch gap-2.5 px-1 pb-1">
                            <label for="jusqua-select" class="flex-1 flex flex-col justify-center border-[1.5px] border-line rounded-2xl px-4 py-2 focus-within:border-clay transition-colors">
                                <span class="text-xs font-bold text-ink-soft">Jusqu'à</span>
                                <select name="jusqua" id="jusqua-select" required
                                    class="w-full border-0 outline-none bg-transparent text-lg font-bold text-ink py-0.5 cursor-pointer">
                                    <option value="">Sélectionnez l'arrivée</option>
                                    @isset($stops)
                                    @foreach($stops as $stopName)
                                    <option value="{{ $stopName }}" {{ (isset($end) && $end === $stopName) ? 'selected' : '' }}>{{ $stopName }}</option>
                                    @endforeach
                                    @endisset
                                </select>
                            </label>
                            <button type="submit"
                                class="bg-clay hover:bg-clay-dark active:scale-[.98] text-white font-extrabold text-[17px] rounded-2xl px-8 py-4 transition-all">
                                Rechercher
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Phone preview (decorative illustration) --}}
            <div class="hidden lg:flex justify-center" aria-hidden="true">
                <div class="phone w-[292px] h-[580px] rounded-[44px] bg-night p-3 shadow-[0_36px_64px_rgba(59,36,24,.35)]">
                    <div class="relative w-full h-full rounded-[34px] overflow-hidden bg-[#EFE3CF]">
                        <svg viewBox="0 0 268 556" width="100%" height="100%">
                            <rect width="268" height="556" fill="#EFE3CF" />
                            <path d="M-10 90 Q80 70 150 120 T280 100" stroke="#fff" stroke-width="14" fill="none" />
                            <path d="M40 -10 L60 200 L30 400 L50 570" stroke="#fff" stroke-width="12" fill="none" />
                            <path d="M-10 300 Q120 280 280 330" stroke="#fff" stroke-width="12" fill="none" />
                            <path d="M200 -10 L180 250 L230 570" stroke="#fff" stroke-width="10" fill="none" />
                            <ellipse cx="215" cy="70" rx="40" ry="26" fill="#CFE0BC" />
                            <ellipse cx="70" cy="430" rx="46" ry="30" fill="#CFE0BC" />
                            <path d="M40 60 L60 200 Q70 270 130 290 T200 250 L190 120" stroke="#1F6FEB" stroke-width="6" fill="none" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M30 400 Q110 330 130 290 T230 180 L225 40" stroke="#D6322B" stroke-width="6" fill="none" stroke-linecap="round" stroke-linejoin="round" />
                            <g fill="#fff" stroke="#3B2418" stroke-width="2.5">
                                <circle cx="40" cy="60" r="6" />
                                <circle cx="60" cy="200" r="6" />
                                <circle cx="130" cy="290" r="6" />
                                <circle cx="200" cy="250" r="6" />
                                <circle cx="190" cy="120" r="6" />
                                <circle cx="30" cy="400" r="6" />
                                <circle cx="230" cy="180" r="6" />
                                <circle cx="225" cy="40" r="6" />
                            </g>
                            <circle class="pulse-ring" cx="130" cy="290" r="26" fill="#B8481F" />
                            <circle cx="130" cy="290" r="17" fill="#B8481F" stroke="#fff" stroke-width="3" />
                            <g transform="translate(120 280) scale(.8)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 6v6M15 6v6M2 12h19.6M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3M9 18h5" />
                            </g>
                            <rect x="14" y="14" width="140" height="34" rx="17" fill="#fff" />
                            <circle cx="32" cy="31" r="5" fill="#0A7F55" />
                            <text x="46" y="36" font-family="Urbanist,sans-serif" font-size="13" font-weight="700" fill="#3B2418">En direct · Ligne 16</text>
                            <rect x="14" y="456" width="240" height="86" rx="20" fill="#fff" />
                            <rect x="28" y="472" width="46" height="46" rx="14" fill="#B8481F" />
                            <text x="51" y="503" text-anchor="middle" font-family="Urbanist,sans-serif" font-size="22" font-weight="800" fill="#fff">16</text>
                            <text x="86" y="488" font-family="Urbanist,sans-serif" font-size="14" font-weight="800" fill="#3B2418">Jemaa el-Fna</text>
                            <text x="86" y="508" font-family="Urbanist,sans-serif" font-size="13" font-weight="600" fill="#6B4F3F">Arrive dans 4 min</text>
                            <rect x="198" y="478" width="44" height="26" rx="13" fill="#0A7F55" />
                            <text x="220" y="496" text-anchor="middle" font-family="Urbanist,sans-serif" font-size="12" font-weight="800" fill="#fff">À l’heure</text>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ======================= BUS SELECTION ======================== --}}
    <section class="max-w-[1200px] mx-auto px-5 md:px-12 pt-6 pb-20">
        <div id="start" class="scroll-mt-28 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8">
            <div>
                <h2 class="mb-2 text-3xl sm:text-[38px] font-extrabold">Choisissez votre bus</h2>
                <p class="text-[17px] text-ink-soft">Sélectionnez une ligne pour voir sa position en direct.</p>
            </div>
            @if(request('bus') || request('jusqua'))
            <a href="{{ route('home') }}#start" class="font-bold text-clay hover:text-clay-dark transition-colors">Voir toutes les lignes →</a>
            @endif
        </div>

        <div id="bus-grid" class="scroll-mt-28 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-5">
            @foreach($buses->sortBy('n_bus') as $index => $bu)
            <a
                href="{{ route('bus.track', $bu->id) }}"
                class="bus-card group opacity-0 translate-y-6 transition-all duration-700 ease-in-out hover:duration-200 hover:-translate-y-1.5 aspect-square flex flex-col justify-between p-5 sm:p-[22px] bg-white text-ink rounded-3xl shadow-[0_8px_24px_rgba(59,36,24,.08)] hover:bg-clay hover:text-white hover:shadow-[0_18px_36px_rgba(184,72,31,.35)]"
                style="transition-delay: {{ $bu->id * 10 }}ms;">
                <span class="w-[52px] h-[52px] sm:w-[58px] sm:h-[58px] rounded-[18px] bg-cream text-clay group-hover:bg-white/20 group-hover:text-white flex items-center justify-center transition-colors">
                    @include('partials.icon-bus', ['size' => 30])
                </span>
                <span>
                    <span class="block text-[13px] font-semibold text-ink-soft group-hover:text-[#FBE3D6] transition-colors">Ligne</span>
                    <span class="block text-4xl sm:text-[40px] font-extrabold leading-none">{{ $bu->n_bus }}</span>
                </span>
            </a>
            @endforeach
        </div>

        @if($buses->isEmpty())
        <p class="text-center text-ink-soft py-10">Aucune ligne disponible pour le moment.</p>
        @endif
    </section>


    {{-- ========================= HOW IT WORKS ======================= --}}
    <section class="max-w-[1200px] mx-auto px-5 md:px-12 pb-24">
        <div class="text-center mb-12">
            <h2 class="mb-2 text-3xl sm:text-[38px] font-extrabold">Comment ça marche&nbsp;?</h2>
            <p class="text-[17px] text-ink-soft">Trois étapes simples pour ne plus jamais rater votre bus.</p>
        </div>

        <div class="grid gap-7 md:grid-cols-3">
            @foreach([
            ['ÉTAPE 1', 'Cherchez votre ligne', 'Saisissez le numéro du bus ou votre trajet de départ et d’arrivée.', '
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />'],
            ['ÉTAPE 2', 'Suivez-le sur la carte', 'Visualisez la position du bus en direct, ses arrêts et son itinéraire.', '
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
            <circle cx="12" cy="10" r="3" />'],
            ['ÉTAPE 3', 'Arrivez à l’heure', 'Découvrez l’heure d’arrivée estimée et partez au bon moment.', '
            <circle cx="12" cy="13" r="8" />
            <path d="M12 9v4l2.5 2M9 2h6" />'],
            ] as [$step, $title, $text, $iconPaths])
            <div class="bg-white rounded-3xl px-8 py-9 shadow-[0_8px_24px_rgba(59,36,24,.08)] hover:-translate-y-1 hover:shadow-[0_16px_32px_rgba(59,36,24,.12)] transition-all duration-300">
                <div class="w-16 h-16 rounded-[20px] bg-cream text-clay flex items-center justify-center mb-5">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $iconPaths !!}</svg>
                </div>
                <div class="text-sm font-extrabold text-bronze mb-1.5">{{ $step }}</div>
                <h3 class="mb-2.5 text-[22px] font-extrabold">{{ $title }}</h3>
                <p class="text-base leading-relaxed text-ink-soft">{{ $text }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <script>
        (function() {
            // Scroll down to buses if searching by number or by 'jusqua'
            var shouldScroll = {
                {
                    (request('bus') || request('jusqua')) ? 'true' : 'false'
                }
            };
            window.addEventListener('load', function() {
                if (shouldScroll) {
                    var bus_grid = document.getElementById('bus-grid');
                    if (bus_grid) {
                        bus_grid.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });

            // Validate bus number form if present
            var busForm = document.getElementById('bus-search-form');
            if (busForm) {
                busForm.addEventListener('submit', function(e) {
                    var busInput = document.getElementById('bus-input');
                    if (busInput && !busInput.value.trim()) {
                        e.preventDefault();
                        busInput.classList.add('border', 'border-red-500', 'bg-red-100');
                        busInput.focus();
                    } else if (busInput) {
                        busInput.classList.remove('border', 'border-red-500', 'bg-red-100');
                    }
                });
            }

            // Toggle between number and route (jusqua) forms
            var numBtn = document.getElementById('search-by-number-btn');
            var routeBtn = document.getElementById('search-by-route-btn');
            var routeForm = document.getElementById('route-search-form-select');
            if (numBtn && routeBtn) {
                numBtn.onclick = function() {
                    if (busForm) busForm.style.display = 'block';
                    if (routeForm) routeForm.style.display = 'none';
                    numBtn.classList.add('is-active');
                    routeBtn.classList.remove('is-active');
                };
                routeBtn.onclick = function() {
                    if (busForm) busForm.style.display = 'none';
                    if (routeForm) routeForm.style.display = 'block';
                    routeBtn.classList.add('is-active');
                    numBtn.classList.remove('is-active');
                };
            }
        })();
    </script>
</x-app>