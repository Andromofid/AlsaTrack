<x-admin-app>

    <section class="relative min-h-screen overflow-hidden
                    bg-sand pt-28 pb-16">

        {{-- ================= BACKGROUND ================= --}}

        <svg class="pointer-events-none absolute inset-x-0 top-0
                    h-[350px] w-full"
            aria-hidden="true">

            <defs>
                <pattern id="admin-zellige"
                    width="72" height="72"
                    patternUnits="userSpaceOnUse">

                    <g fill="none" stroke="#D9A441"
                        stroke-width="1.4" opacity=".25">

                        <rect x="14" y="14" width="44" height="44" />

                        <rect x="14" y="14" width="44" height="44"
                            transform="rotate(45 36 36)" />

                        <circle cx="36" cy="36" r="6" />

                    </g>

                </pattern>
            </defs>

            <rect width="100%" height="100%"
                fill="url(#admin-zellige)" />

        </svg>

        <div class="pointer-events-none absolute inset-x-0 top-0
                    h-[350px] bg-linear-to-b from-sand/20 to-sand">
        </div>


        <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-12">

            {{-- ================= DASHBOARD HEADER ================= --}}

            <div class="mb-10 flex flex-col justify-between gap-6
                        sm:flex-row sm:items-end">

                <div>

                    <span class="inline-flex items-center gap-2
                                 rounded-full bg-cream px-4 py-2
                                 text-xs font-extrabold text-bronze">

                        <svg class="size-4" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                            <rect x="14" y="14" width="7" height="7" rx="1" />

                        </svg>

                        Espace administration

                    </span>

                    <h1 class="mt-4 text-3xl font-extrabold
                               tracking-tight text-ink
                               sm:text-4xl lg:text-5xl">

                        Tableau de <span class="text-clay">bord</span>

                    </h1>

                    <p class="mt-3 max-w-xl text-base
                              leading-relaxed text-ink-soft">

                        Surveillez et gérez votre réseau de transport
                        depuis un seul espace.

                    </p>

                </div>


                {{-- Date --}}

                <div class="inline-flex w-fit shrink-0 items-center
                            gap-3 rounded-2xl border border-line
                            bg-white px-4 py-3 text-sm
                            font-bold text-ink-soft">

                    <svg class="size-5 text-clay" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">

                        <rect x="3" y="5" width="18" height="16" rx="3" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M16 3v4M8 3v4M3 10h18" />

                    </svg>

                    <time datetime="{{ now()->toDateString() }}">
                        {{ now()->locale('fr')->translatedFormat('d F Y') }}
                    </time>

                </div>

            </div>


            {{-- ================= OVERVIEW ================= --}}

            <div class="mb-12 grid gap-5
                        md:grid-cols-2 lg:gap-6">


                {{-- ================= BUS COUNT ================= --}}

                <div class="relative overflow-hidden rounded-3xl
                            border border-line/60 bg-white p-6
                            shadow-[0_8px_24px_rgba(59,36,24,.06)]
                            sm:p-8">

                    {{-- Decorative icon --}}

                    <div class="pointer-events-none absolute
                                -bottom-6 -right-6 rotate-[-12deg]
                                text-clay/5">

                        @include('partials.icon-bus', ['size' => 180])

                    </div>


                    <div class="relative">

                        <div class="mb-6 flex items-center
                                    justify-between">

                            <div class="flex size-14 items-center
                                        justify-center rounded-2xl
                                        bg-cream text-clay">

                                @include('partials.icon-bus', ['size' => 30])

                            </div>

                            <a href="{{ route('buses.index') }}"
                                aria-label="Consulter la liste des bus"
                                class="flex size-10 items-center
                                       justify-center rounded-xl
                                       border border-line text-ink-soft
                                       transition hover:border-clay
                                       hover:bg-cream hover:text-clay">

                                <svg class="size-5" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M7 17 17 7M7 7h10v10" />

                                </svg>

                            </a>

                        </div>


                        <h2 class="text-base font-bold text-ink-soft
                                   sm:text-lg">

                            Nombre de bus

                        </h2>

                        <p class="mt-2 text-5xl font-extrabold
                                  tracking-tight text-ink sm:text-6xl">

                            {{ $busCount }}

                        </p>

                        <div class="mt-5 flex items-center gap-2
                                    text-sm font-medium text-ink-soft">

                            <span class="size-2 rounded-full bg-clay"></span>

                            Bus enregistrés dans le réseau

                        </div>

                    </div>

                </div>


                {{-- ================= QUICK ACTION CARD ================= --}}

                <div class="relative isolate overflow-hidden
                            rounded-3xl bg-night p-6 sm:p-8
                            shadow-[0_12px_32px_rgba(43,26,16,.15)]">

                    {{-- Decorative effects --}}

                    <div class="pointer-events-none absolute
                                -right-16 -top-20 size-72
                                rounded-full border border-ochre/15">
                    </div>

                    <div class="pointer-events-none absolute
                                -right-24 -top-28 size-96
                                rounded-full border border-ochre/10">
                    </div>

                    <div class="pointer-events-none absolute
                                -bottom-24 -right-20 size-64
                                rounded-full bg-clay/20 blur-3xl">
                    </div>


                    <div class="relative">

                        <div class="mb-5 flex size-14 items-center
                                    justify-center rounded-2xl
                                    bg-white/10 text-ochre">

                            <svg class="size-7" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <rect x="3" y="3" width="18" height="18" rx="5" />

                                <path stroke-linecap="round"
                                    d="M12 8v8M8 12h8" />

                            </svg>

                        </div>

                        <span class="text-xs font-extrabold
                                     uppercase tracking-widest text-ochre">

                            Action rapide

                        </span>

                        <h2 class="mt-2 text-2xl font-extrabold
                                   leading-tight text-white sm:text-3xl">

                            Développez votre réseau

                        </h2>

                        <p class="mt-3 max-w-md text-sm
                                  leading-relaxed text-night-text
                                  sm:text-base">

                            Ajoutez de nouvelles lignes de bus et
                            enrichissez votre réseau de transport.

                        </p>

                        <a href="{{ route('buses.create') }}"
                            class="group mt-6 inline-flex w-full
                                   items-center justify-center gap-2
                                   rounded-2xl bg-clay px-6 py-3.5
                                   font-extrabold text-white
                                   transition hover:bg-clay-dark
                                   sm:w-auto">

                            <svg class="size-5" fill="none"
                                stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 5v14M5 12h14" />

                            </svg>

                            Ajouter un bus

                            <svg class="ml-2 size-4 transition-transform
                                        group-hover:translate-x-1"
                                fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 12h14m-7-7 7 7-7 7" />

                            </svg>

                        </a>

                    </div>

                </div>

            </div>


            {{-- ================= MANAGEMENT SECTION ================= --}}

            <div class="mb-6">

                <h2 class="text-2xl font-extrabold
                           tracking-tight text-ink sm:text-3xl">

                    Gestion du réseau

                </h2>

                <p class="mt-2 text-ink-soft">

                    Accédez rapidement aux différentes
                    fonctionnalités d'administration.

                </p>

            </div>


            <div class="grid gap-5 sm:grid-cols-2
                        lg:grid-cols-3 lg:gap-6">


                {{-- ================= MANAGE BUSES ================= --}}

                <a href="{{ route('buses.index') }}"
                    class="group flex flex-col rounded-3xl
                           border border-line/60 bg-white p-6
                           shadow-[0_8px_24px_rgba(59,36,24,.06)]
                           transition-all duration-300
                           hover:-translate-y-1
                           hover:border-clay/30
                           hover:shadow-[0_16px_32px_rgba(59,36,24,.10)]">

                    <div class="mb-6 flex size-16 items-center
                                justify-center rounded-[20px]
                                bg-cream text-clay transition-colors
                                group-hover:bg-clay
                                group-hover:text-white">

                        @include('partials.icon-bus', ['size' => 30])

                    </div>

                    <h3 class="text-xl font-extrabold text-ink
                               sm:text-2xl">

                        Liste des bus

                    </h3>

                    <p class="mt-3 flex-1 text-sm leading-relaxed
                              text-ink-soft sm:text-base">

                        Consultez, ajoutez, modifiez ou supprimez
                        les bus enregistrés dans votre réseau.

                    </p>

                    <div class="mt-6 flex items-center justify-between
                                border-t border-line/70 pt-5">

                        <span class="text-sm font-extrabold text-clay">

                            Gérer les bus

                        </span>

                        <span class="flex size-9 items-center
                                     justify-center rounded-xl
                                     bg-sand text-clay transition-colors
                                     group-hover:bg-clay
                                     group-hover:text-white">

                            <svg class="size-4" fill="none"
                                stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 12h14m-7-7 7 7-7 7" />

                            </svg>

                        </span>

                    </div>

                </a>


                {{-- ================= MANAGE STOPS ================= --}}

                <a href="{{ route('stops.index') }}"
                    class="group flex flex-col rounded-3xl
                           border border-line/60 bg-white p-6
                           shadow-[0_8px_24px_rgba(59,36,24,.06)]
                           transition-all duration-300
                           hover:-translate-y-1
                           hover:border-palm/30
                           hover:shadow-[0_16px_32px_rgba(59,36,24,.10)]">

                    <div class="mb-6 flex size-16 items-center
                                justify-center rounded-[20px]
                                bg-palm/10 text-palm transition-colors
                                group-hover:bg-palm
                                group-hover:text-white">

                        <svg class="size-8" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20 10c0 6-8 12-8 12
                                   S4 16 4 10a8 8 0 1 1 16 0Z" />

                            <circle cx="12" cy="10" r="3" />

                        </svg>

                    </div>

                    <h3 class="text-xl font-extrabold text-ink
                               sm:text-2xl">

                        Liste des arrêts

                    </h3>

                    <p class="mt-3 flex-1 text-sm leading-relaxed
                              text-ink-soft sm:text-base">

                        Gérez les arrêts associés à chaque bus,
                        leurs positions et les différents itinéraires.

                    </p>

                    <div class="mt-6 flex items-center justify-between
                                border-t border-line/70 pt-5">

                        <span class="text-sm font-extrabold text-palm">

                            Gérer les arrêts

                        </span>

                        <span class="flex size-9 items-center
                                     justify-center rounded-xl
                                     bg-palm/10 text-palm
                                     transition-colors
                                     group-hover:bg-palm
                                     group-hover:text-white">

                            <svg class="size-4" fill="none"
                                stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 12h14m-7-7 7 7-7 7" />

                            </svg>

                        </span>

                    </div>

                </a>


                {{-- ================= STATISTICS ================= --}}

                <div class="relative flex flex-col rounded-3xl
                            border border-line/60 bg-white p-6
                            shadow-[0_8px_24px_rgba(59,36,24,.06)]">

                    <span class="absolute right-5 top-5
                                 rounded-full bg-sand px-3 py-1.5
                                 text-xs font-bold text-bronze">

                        À venir

                    </span>

                    <div class="mb-6 flex size-16 items-center
                                justify-center rounded-[20px]
                                bg-sand text-bronze">

                        <svg class="size-8" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 3v18h18M8 16v-3
                                   M13 16V8M18 16V5" />

                        </svg>

                    </div>

                    <h3 class="text-xl font-extrabold text-ink
                               sm:text-2xl">

                        Statistiques

                    </h3>

                    <p class="mt-3 flex-1 text-sm leading-relaxed
                              text-ink-soft sm:text-base">

                        Visualisez les performances,
                        les données et l'utilisation de votre
                        réseau de transport.

                    </p>

                    <div class="mt-6 flex items-center justify-between
                                border-t border-line/70 pt-5">

                        <span class="text-sm font-bold text-ink-soft">

                            Bientôt disponible

                        </span>

                        <span class="flex size-9 items-center
                                     justify-center rounded-xl
                                     bg-sand text-ink-soft">

                            <svg class="size-4" fill="none"
                                stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">

                                <rect x="3" y="11" width="18"
                                    height="11" rx="3" />

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M7 11V7a5 5 0 0 1 10 0v4" />

                            </svg>

                        </span>

                    </div>

                </div>

            </div>


            {{-- ================= STOPS QUICK ACTION ================= --}}

            <div class="mt-10 flex flex-col items-start
                        justify-between gap-6 rounded-3xl
                        border border-line bg-cream/70 p-6
                        sm:flex-row sm:items-center sm:p-8">

                <div class="flex items-start gap-4
                            sm:items-center">

                    <div class="flex size-14 shrink-0 items-center
                                justify-center rounded-2xl
                                bg-white text-clay sm:size-16">

                        <svg class="size-7" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m3 6 6-3 6 3 6-3v15
                                   l-6 3-6-3-6 3V6ZM9 3v15M15 6v15" />

                        </svg>

                    </div>

                    <div>

                        <h3 class="text-xl font-extrabold text-ink
                                   sm:text-2xl">

                            Complétez vos itinéraires

                        </h3>

                        <p class="mt-2 max-w-xl text-sm leading-relaxed
                                  text-ink-soft sm:text-base">

                            Ajoutez de nouveaux arrêts pour améliorer
                            la précision des itinéraires et faciliter
                            le suivi des bus.

                        </p>

                    </div>

                </div>

                <a href="{{ route('stops.index') }}"
                    class="group inline-flex w-full shrink-0
                           items-center justify-center gap-2
                           rounded-2xl border border-line
                           bg-white px-6 py-3.5
                           text-sm font-extrabold text-clay
                           transition hover:border-clay
                           hover:bg-clay hover:text-white
                           sm:w-auto">

                    <svg class="size-5" fill="none"
                        stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 5v14M5 12h14" />

                    </svg>

                    Ajouter des arrêts

                </a>

            </div>


        </div>

    </section>

</x-admin-app>