<x-admin-app>

    <section class="relative overflow-hidden bg-sand pt-8 pb-12 sm:pt-12">

        {{-- ================= BACKGROUND ================= --}}

        <svg class="pointer-events-none absolute inset-x-0 top-0 h-[280px] w-full"
            aria-hidden="true">

            <defs>
                <pattern id="stops-zellige"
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
                fill="url(#stops-zellige)" />

        </svg>

        <div class="pointer-events-none absolute inset-x-0 top-0
                    h-[280px] bg-linear-to-b from-sand/20 to-sand">
        </div>


        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- ================= BREADCRUMB ================= --}}

            <nav aria-label="Fil d'Ariane"
                class="mb-6 flex flex-wrap items-center gap-2
                       text-sm font-semibold text-ink-soft">

                <a href="{{ route('admin.dashboard') }}"
                    class="transition hover:text-clay">

                    Administration

                </a>

                <svg class="size-4" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m9 18 6-6-6-6" />

                </svg>

                <span aria-current="page"
                    class="font-bold text-clay">

                    Gestion des arrêts

                </span>

            </nav>


            {{-- ================= PAGE HEADER ================= --}}

            <div class="mb-8 flex flex-col justify-between gap-5
                        sm:flex-row sm:items-end">

                <div>

                    <h1 class="text-3xl font-extrabold tracking-tight
                               text-ink sm:text-4xl lg:text-5xl">

                        Gestion des
                        <span class="text-clay">arrêts</span>

                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-relaxed
                              text-ink-soft sm:text-base">

                        Sélectionnez une ligne de bus pour ajouter
                        ses arrêts et configurer ses itinéraires
                        aller et retour.

                    </p>

                </div>


                {{-- Back to bus list --}}

                <a href="{{ route('buses.index') }}"
                    class="inline-flex w-fit shrink-0 items-center
                           justify-center gap-2 rounded-xl
                           border border-line bg-white px-5 py-3
                           text-sm font-bold text-clay
                           transition hover:bg-cream">

                    @include('partials.icon-bus', ['size' => 20])

                    Liste des bus

                </a>

            </div>


            {{-- ================= TABLE CARD ================= --}}

            <div class="overflow-hidden rounded-3xl
                        border border-line/70 bg-white
                        shadow-[0_8px_30px_rgba(59,36,24,.07)]">


                {{-- ================= TABLE TOOLBAR ================= --}}

                <div class="flex flex-col justify-between gap-5
                            border-b border-line/60 p-5
                            sm:flex-row sm:items-center sm:p-6">

                    <div class="flex items-center gap-4">

                        <div class="flex size-14 shrink-0
                                    items-center justify-center
                                    rounded-2xl bg-palm/10 text-palm">

                            <svg class="size-7" fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M20 10c0 6-8 12-8 12
                                       S4 16 4 10a8 8 0 1 1 16 0Z" />

                                <circle cx="12" cy="10" r="3" />

                            </svg>

                        </div>

                        <div>

                            <h2 class="text-xl font-extrabold text-ink">

                                Lignes disponibles

                            </h2>

                            <p class="mt-1 text-sm font-medium
                                      text-ink-soft">

                                <span class="font-extrabold text-clay">

                                    {{ $buses->count() }}

                                </span>

                                bus enregistrés

                            </p>

                        </div>

                    </div>


                    {{-- ================= SEARCH ================= --}}

                    <div class="relative w-full sm:max-w-[300px]">

                        <svg class="pointer-events-none absolute
                                    left-4 top-1/2 size-5
                                    -translate-y-1/2 text-ink-soft/60"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <circle cx="11" cy="11" r="7" />

                            <path stroke-linecap="round"
                                d="m20 20-4-4" />

                        </svg>

                        <input type="search"
                            id="busSearch"
                            placeholder="Rechercher un bus..."
                            aria-label="Rechercher un bus"
                            autocomplete="off"
                            class="w-full rounded-xl border
                                   border-line bg-sand/30
                                   py-3 pl-12 pr-4 text-sm
                                   font-semibold text-ink
                                   outline-none transition
                                   placeholder:font-medium
                                   placeholder:text-ink-soft/60
                                   focus:border-clay focus:bg-white
                                   focus:ring-4 focus:ring-clay/10">

                    </div>

                </div>


                {{-- ================= TABLE ================= --}}

                <div id="start"
                    class="scroll-mt-28 overflow-x-auto">

                    <table class="w-full min-w-[680px]
                                  text-left text-sm">

                        <thead class="border-b border-line/70
                                      bg-sand/50">

                            <tr>

                                <th scope="col"
                                    class="px-6 py-4 text-xs
                                           font-extrabold uppercase
                                           tracking-wider text-ink-soft">

                                    ID

                                </th>

                                <th scope="col"
                                    class="px-6 py-4 text-xs
                                           font-extrabold uppercase
                                           tracking-wider text-ink-soft">

                                    Numéro du bus

                                </th>

                                <th scope="col"
                                    class="px-6 py-4 text-xs
                                           font-extrabold uppercase
                                           tracking-wider text-ink-soft">

                                    Date de création

                                </th>

                                <th scope="col"
                                    class="px-6 py-4 text-center
                                           text-xs font-extrabold uppercase
                                           tracking-wider text-ink-soft">

                                    Actions

                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-line/50">

                            @forelse($buses as $bus)

                            <tr class="bus-row transition-colors
                                           hover:bg-sand/30"
                                data-id="{{ $bus->id }}"
                                data-number="{{ $bus->n_bus }}">


                                {{-- ================= ID ================= --}}

                                <td class="whitespace-nowrap px-6 py-4">

                                    <span class="font-semibold text-ink-soft">

                                        #{{ $bus->id }}

                                    </span>

                                </td>


                                {{-- ================= BUS NUMBER ================= --}}

                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex size-12 shrink-0
                                                        items-center justify-center
                                                        rounded-2xl bg-cream
                                                        text-xl font-extrabold
                                                        text-clay">

                                            {{ $bus->n_bus }}

                                        </div>

                                        <div>

                                            <p class="font-extrabold text-ink">

                                                Ligne {{ $bus->n_bus }}

                                            </p>

                                            <p class="mt-0.5 text-xs
                                                          font-medium text-ink-soft">

                                                Réseau BusTrack

                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- ================= CREATION DATE ================= --}}

                                <td class="whitespace-nowrap px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="hidden size-9
                                                        items-center justify-center
                                                        rounded-xl bg-sand
                                                        text-ink-soft sm:flex">

                                            <svg class="size-4"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                viewBox="0 0 24 24">

                                                <rect x="3" y="5"
                                                    width="18" height="16"
                                                    rx="3" />

                                                <path stroke-linecap="round"
                                                    d="M16 3v4M8 3v4M3 10h18" />

                                            </svg>

                                        </div>

                                        <div>

                                            <p class="font-bold text-ink">

                                                {{ $bus->created_at->format('d/m/Y') }}

                                            </p>

                                            <p class="mt-1 text-xs
                                                          font-medium text-ink-soft">

                                                {{ $bus->created_at->format('H:i') }}

                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- ================= ACTION ================= --}}

                                <td class="px-6 py-4 text-center">

                                    <a href="{{ route('stops.create', ['bus_id' => $bus->id]) }}"
                                        class="group inline-flex items-center
                                                   justify-center gap-2
                                                   whitespace-nowrap rounded-xl
                                                   bg-palm/10 px-4 py-3
                                                   text-sm font-extrabold
                                                   text-palm transition-all
                                                   hover:bg-palm
                                                   hover:text-white">

                                        <svg class="size-5"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M20 10c0 6-8 12-8 12
                                                       S4 16 4 10a8 8 0 1 1 16 0Z" />

                                            <path stroke-linecap="round"
                                                d="M12 7v6M9 10h6" />

                                        </svg>

                                        Ajouter des arrêts

                                        <svg class="size-4 transition-transform
                                                        group-hover:translate-x-1"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M5 12h14m-7-7 7 7-7 7" />

                                        </svg>

                                    </a>

                                </td>

                            </tr>

                            @empty


                            {{-- ================= EMPTY STATE ================= --}}

                            <tr>

                                <td colspan="4" class="px-6 py-16">

                                    <div class="flex flex-col
                                                    items-center text-center">

                                        <div class="mb-5 flex size-20
                                                        items-center justify-center
                                                        rounded-3xl bg-cream
                                                        text-clay">

                                            @include('partials.icon-bus', ['size' => 36])

                                        </div>

                                        <h3 class="text-xl
                                                       font-extrabold text-ink">

                                            Aucun bus disponible

                                        </h3>

                                        <p class="mt-2 max-w-sm text-sm
                                                      leading-relaxed text-ink-soft">

                                            Vous devez d'abord ajouter
                                            un bus avant de pouvoir
                                            configurer ses arrêts.

                                        </p>

                                        <a href="{{ route('buses.create') }}"
                                            class="mt-6 inline-flex items-center
                                                       justify-center gap-2
                                                       rounded-xl bg-clay
                                                       px-5 py-3 text-sm
                                                       font-extrabold text-white
                                                       transition hover:bg-clay-dark">

                                            <svg class="size-5"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    d="M12 5v14M5 12h14" />

                                            </svg>

                                            Ajouter un bus

                                        </a>

                                    </div>

                                </td>

                            </tr>

                            @endforelse


                            {{-- ================= NO SEARCH RESULTS ================= --}}

                            <tr id="noSearchResults" class="hidden">

                                <td colspan="4" class="px-6 py-14 text-center">

                                    <div class="mx-auto mb-4 flex size-16
                                                items-center justify-center
                                                rounded-2xl bg-sand text-clay">

                                        <svg class="size-7"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            viewBox="0 0 24 24">

                                            <circle cx="11" cy="11" r="7" />

                                            <path stroke-linecap="round"
                                                d="m20 20-4-4" />

                                        </svg>

                                    </div>

                                    <h3 class="text-lg
                                               font-extrabold text-ink">

                                        Aucun résultat trouvé

                                    </h3>

                                    <p class="mt-2 text-sm text-ink-soft">

                                        Essayez un autre numéro de bus.

                                    </p>

                                    <button type="button"
                                        id="clearSearch"
                                        class="mt-4 text-sm font-bold
                                               text-clay transition
                                               hover:text-clay-dark">

                                        Réinitialiser la recherche

                                    </button>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                {{-- ================= TABLE FOOTER ================= --}}

                <div class="flex flex-wrap items-center
                            justify-between gap-3 border-t
                            border-line/60 bg-sand/20 px-6 py-4">

                    <p class="text-sm font-medium text-ink-soft"
                        role="status" aria-live="polite">

                        Affichage de

                        <span id="visibleBusCount"
                            class="font-extrabold text-ink">

                            {{ $buses->count() }}

                        </span>

                        bus sur

                        <span class="font-extrabold text-ink">

                            {{ $buses->count() }}

                        </span>

                    </p>

                    <div class="flex items-center gap-2
                                text-xs font-semibold text-ink-soft">

                        <svg class="size-4 text-palm"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20 10c0 6-8 12-8 12
                                   S4 16 4 10a8 8 0 1 1 16 0Z" />

                            <circle cx="12" cy="10" r="3" />

                        </svg>

                        Gestion des itinéraires

                    </div>

                </div>

            </div>


            {{-- ================= INFORMATION ================= --}}

            <div class="mt-6 flex items-start gap-4
                        rounded-2xl border border-line
                        bg-cream/60 p-5 sm:p-6">

                <div class="flex size-11 shrink-0
                            items-center justify-center
                            rounded-xl bg-white text-bronze">

                    <svg class="size-6"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        viewBox="0 0 24 24">

                        <circle cx="12" cy="12" r="9" />

                        <path stroke-linecap="round"
                            d="M12 11v5m0-8h.01" />

                    </svg>

                </div>

                <div>

                    <h3 class="font-extrabold text-bronze">

                        Configuration des itinéraires

                    </h3>

                    <p class="mt-1.5 max-w-3xl text-sm
                              leading-relaxed text-ink-soft">

                        Sélectionnez une ligne de bus pour ajouter
                        ses arrêts, définir leurs positions
                        géographiques et organiser leur ordre
                        dans les directions aller et retour.

                    </p>

                    <div class="mt-3 flex flex-wrap items-center
                                gap-5 text-xs font-bold text-ink-soft">

                        <div class="flex items-center gap-2">

                            <span class="h-1 w-5 rounded-full
                                         bg-blue-600">
                            </span>

                            Itinéraire aller

                        </div>

                        <div class="flex items-center gap-2">

                            <span class="h-1 w-5 rounded-full
                                         bg-red-600">
                            </span>

                            Itinéraire retour

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- ================= SEARCH SCRIPT ================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchInput = document.getElementById('busSearch');

            const rows = document.querySelectorAll('.bus-row');

            const noResults = document.getElementById('noSearchResults');

            const visibleCount = document.getElementById('visibleBusCount');

            const clearSearch = document.getElementById('clearSearch');


            function filterBuses() {

                const query = searchInput.value.trim().toLowerCase();

                let count = 0;

                rows.forEach(function(row) {

                    const number = row.dataset.number.toLowerCase();

                    const id = row.dataset.id.toLowerCase();

                    const matches =
                        number.includes(query) ||
                        id.includes(query) ||
                        `ligne ${number}`.includes(query);

                    row.classList.toggle('hidden', !matches);

                    if (matches) {
                        count++;
                    }

                });

                visibleCount.textContent = count;

                noResults.classList.toggle(
                    'hidden',
                    count !== 0 || rows.length === 0
                );

            }


            searchInput.addEventListener('input', filterBuses);


            clearSearch.addEventListener('click', function() {

                searchInput.value = '';

                filterBuses();

                searchInput.focus();

            });

        });
    </script>

</x-admin-app>