<x-admin-app>

    <section class="relative overflow-hidden bg-sand pt-8 pb-12 sm:pt-12">

        {{-- ================= BACKGROUND ================= --}}

        <svg class="pointer-events-none absolute inset-x-0 top-0 h-[280px] w-full"
            aria-hidden="true">

            <defs>
                <pattern id="buses-zellige"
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
                fill="url(#buses-zellige)" />

        </svg>

        <div class="pointer-events-none absolute inset-x-0 top-0
                    h-[280px] bg-linear-to-b from-sand/20 to-sand">
        </div>


        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- ================= BREADCRUMB ================= --}}

            <div class="mb-6 flex items-center gap-2
                        text-sm font-semibold text-ink-soft">

                <a href="{{ route('admin.dashboard') }}"
                    class="transition hover:text-clay">

                    Administration

                </a>

                <svg class="size-4" fill="none" stroke="currentColor"
                    stroke-width="1.8" viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m9 18 6-6-6-6" />

                </svg>

                <span class="font-bold text-clay">
                    Liste des bus
                </span>

            </div>


            {{-- ================= PAGE HEADER ================= --}}

            <div class="mb-8 flex flex-col justify-between gap-5
                        sm:flex-row sm:items-end">

                <div>

                    <h1 class="text-3xl font-extrabold tracking-tight
                               text-ink sm:text-4xl lg:text-5xl">

                        Liste des <span class="text-clay">bus</span>

                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed
                              text-ink-soft sm:text-base">

                        Consultez et gérez les bus enregistrés
                        dans votre réseau de transport.

                    </p>

                </div>


                {{-- Add bus button --}}

                <a href="{{ route('buses.create') }}"
                    class="group inline-flex w-full shrink-0
                           items-center justify-center gap-2
                           rounded-2xl bg-clay px-6 py-3.5
                           font-extrabold text-white
                           shadow-lg shadow-clay/15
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

                </a>

            </div>


            {{-- ================= TABLE CARD ================= --}}

            <div class="overflow-hidden rounded-3xl border
                        border-line/70 bg-white
                        shadow-[0_8px_30px_rgba(59,36,24,.07)]">


                {{-- ================= TABLE TOOLBAR ================= --}}

                <div class="flex flex-col justify-between gap-5
                            border-b border-line/60 p-5
                            sm:flex-row sm:items-center sm:p-6">

                    <div class="flex items-center gap-4">

                        <div class="flex size-14 shrink-0
                                    items-center justify-center
                                    rounded-2xl bg-cream text-clay">

                            @include('partials.icon-bus', ['size' => 28])

                        </div>

                        <div>

                            <h2 class="text-xl font-extrabold text-ink">

                                Bus enregistrés

                            </h2>

                            <p class="mt-1 text-sm font-medium text-ink-soft">

                                <span id="busCount" class="font-bold text-clay">
                                    {{ $buses->count() }}
                                </span>

                                bus disponibles

                            </p>

                        </div>

                    </div>


                    {{-- Search input --}}

                    <div class="relative w-full sm:max-w-[300px]">

                        <svg class="pointer-events-none absolute left-4
                                    top-1/2 size-5 -translate-y-1/2
                                    text-ink-soft/60"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8" viewBox="0 0 24 24">

                            <circle cx="11" cy="11" r="7" />

                            <path stroke-linecap="round"
                                d="m20 20-4-4" />

                        </svg>

                        <input type="search"
                            id="busSearch"
                            aria-label="Rechercher un bus"
                            placeholder="Rechercher un bus..."
                            autocomplete="off"
                            class="w-full rounded-xl border border-line
                                   bg-sand/30 py-3 pl-12 pr-4
                                   text-sm font-semibold text-ink
                                   outline-none transition
                                   placeholder:font-medium
                                   placeholder:text-ink-soft/60
                                   focus:border-clay focus:bg-white
                                   focus:ring-4 focus:ring-clay/10">

                    </div>

                </div>


                {{-- ================= TABLE ================= --}}

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[650px]
                                  text-left text-sm">

                        <thead class="border-b border-line/70 bg-sand/50">

                            <tr>

                                <th scope="col"
                                    class="px-6 py-4 text-xs font-extrabold
                                           uppercase tracking-wider text-ink-soft">

                                    ID

                                </th>

                                <th scope="col"
                                    class="px-6 py-4 text-xs font-extrabold
                                           uppercase tracking-wider text-ink-soft">

                                    Numéro du bus

                                </th>

                                <th scope="col"
                                    class="px-6 py-4 text-xs font-extrabold
                                           uppercase tracking-wider text-ink-soft">

                                    Date de création

                                </th>

                                <th scope="col"
                                    class="px-6 py-4 text-center text-xs
                                           font-extrabold uppercase
                                           tracking-wider text-ink-soft">

                                    Actions

                                </th>

                            </tr>

                        </thead>


                        <tbody id="busTableBody"
                            class="divide-y divide-line/50">

                            @forelse($buses as $bus)

                            <tr class="bus-row transition-colors
                                           hover:bg-sand/30"
                                data-number="{{ $bus->n_bus }}"
                                data-id="{{ $bus->id }}">


                                {{-- ID --}}

                                <td class="whitespace-nowrap px-6 py-5">

                                    <span class="font-semibold text-ink-soft">

                                        #{{ $bus->id }}

                                    </span>

                                </td>


                                {{-- Bus number --}}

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

                                            <p class="font-extrabold
                                                          text-ink">

                                                Ligne {{ $bus->n_bus }}

                                            </p>

                                            <p class="mt-0.5 text-xs
                                                          font-medium text-ink-soft">

                                                Bus urbain

                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- Creation date --}}

                                <td class="whitespace-nowrap px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="hidden size-9
                                                        items-center justify-center
                                                        rounded-xl bg-sand
                                                        text-ink-soft sm:flex">

                                            <svg class="size-4" fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                viewBox="0 0 24 24">

                                                <rect x="3" y="5" width="18"
                                                    height="16" rx="3" />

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


                                {{-- Actions --}}

                                <td class="px-6 py-4">

                                    <div class="flex items-center
                                                    justify-center gap-2">


                                        {{-- View bus tracking --}}

                                        <a href="{{ route('bus.track', $bus->id) }}"
                                            title="Suivre le bus"
                                            aria-label="Suivre le bus {{ $bus->n_bus }}"
                                            class="flex size-10 items-center
                                                       justify-center rounded-xl
                                                       bg-palm/10 text-palm
                                                       transition hover:bg-palm
                                                       hover:text-white">

                                            <svg class="size-5" fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M2 12s3.5-7 10-7
                                                           10 7 10 7-3.5 7-10 7
                                                           S2 12 2 12Z" />

                                                <circle cx="12" cy="12" r="3" />

                                            </svg>

                                        </a>


                                        {{-- Delete bus --}}

                                        <button type="button"
                                            data-delete-bus
                                            data-bus-number="{{ $bus->n_bus }}"
                                            data-delete-url="{{ route('buses.destroy', $bus->id) }}"
                                            title="Supprimer le bus"
                                            aria-label="Supprimer le bus {{ $bus->n_bus }}"
                                            class="flex size-10 items-center
                                                       justify-center rounded-xl
                                                       bg-red-50 text-red-600
                                                       transition hover:bg-red-600
                                                       hover:text-white">

                                            <svg class="size-5" fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M3 6h18M8 6V4h8v2
                                                           M5 6l1 14h12l1-14
                                                           M10 10v6M14 10v6" />

                                            </svg>

                                        </button>

                                    </div>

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

                                        <h3 class="text-xl font-extrabold text-ink">

                                            Aucun bus disponible

                                        </h3>

                                        <p class="mt-2 max-w-sm text-sm
                                                      leading-relaxed text-ink-soft">

                                            Commencez par ajouter un bus
                                            à votre réseau de transport.

                                        </p>

                                        <a href="{{ route('buses.create') }}"
                                            class="mt-6 inline-flex items-center
                                                       gap-2 rounded-xl bg-clay
                                                       px-5 py-3 text-sm font-bold
                                                       text-white transition
                                                       hover:bg-clay-dark">

                                            <svg class="size-4" fill="none"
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

                                        <svg class="size-7" fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            viewBox="0 0 24 24">

                                            <circle cx="11" cy="11" r="7" />

                                            <path stroke-linecap="round"
                                                d="m20 20-4-4" />

                                        </svg>

                                    </div>

                                    <h3 class="text-lg font-extrabold text-ink">

                                        Aucun résultat trouvé

                                    </h3>

                                    <p class="mt-2 text-sm text-ink-soft">

                                        Essayez un autre numéro de bus.

                                    </p>

                                    <button type="button" id="clearSearch"
                                        class="mt-4 text-sm font-bold
                                               text-clay hover:text-clay-dark">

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

                    <span class="text-xs font-semibold text-ink-soft">

                        Gestion du réseau BusTrack

                    </span>

                </div>

            </div>

        </div>

    </section>


    {{-- ================= DELETE CONFIRMATION MODAL ================= --}}

    <dialog id="deleteBusModal"
        aria-labelledby="deleteModalTitle"
        aria-describedby="deleteModalDescription"
        class="fixed inset-0 m-auto w-[90%] max-w-md
               rounded-3xl bg-white p-6 text-ink
               shadow-2xl backdrop:bg-night/60
               backdrop:backdrop-blur-sm sm:p-8">


        {{-- Warning icon --}}

        <div class="mx-auto mb-5 flex size-20 items-center
                    justify-center rounded-3xl bg-red-50
                    text-red-600">

            <svg class="size-9" fill="none"
                stroke="currentColor" stroke-width="1.8"
                viewBox="0 0 24 24">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3 6h18M8 6V4h8v2
                       M5 6l1 14h12l1-14
                       M10 10v6M14 10v6" />

            </svg>

        </div>


        <div class="text-center">

            <h2 id="deleteModalTitle"
                class="text-2xl font-extrabold text-ink">

                Supprimer le bus ?

            </h2>

            <p id="deleteModalDescription"
                class="mt-3 text-sm leading-relaxed
                       text-ink-soft sm:text-base">

                Vous êtes sur le point de supprimer le bus

                <span id="deleteBusNumber"
                    class="font-extrabold text-ink">
                </span>.

                Cette action est irréversible.

            </p>

        </div>


        <form id="deleteBusForm" method="POST" class="mt-7">

            @csrf
            @method('DELETE')

            <div class="grid grid-cols-2 gap-3">

                <button type="button" id="cancelDeleteBtn"
                    autofocus
                    class="rounded-2xl border border-line
                           bg-sand px-4 py-3.5 font-bold
                           text-ink transition hover:bg-cream">

                    Annuler

                </button>

                <button type="submit"
                    class="rounded-2xl bg-red-600 px-4 py-3.5
                           font-extrabold text-white transition
                           hover:bg-red-700">

                    Supprimer

                </button>

            </div>

        </form>

    </dialog>


    {{-- ================= PAGE SCRIPTS ================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ================= BUS SEARCH =================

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


            // ================= DELETE MODAL =================

            const deleteModal = document.getElementById('deleteBusModal');

            const deleteForm = document.getElementById('deleteBusForm');

            const deleteNumber = document.getElementById('deleteBusNumber');

            const cancelButton = document.getElementById('cancelDeleteBtn');


            document.querySelectorAll('[data-delete-bus]')
                .forEach(function(button) {

                    button.addEventListener('click', function() {

                        deleteNumber.textContent = button.dataset.busNumber;

                        deleteForm.action = button.dataset.deleteUrl;

                        deleteModal.showModal();

                    });

                });


            cancelButton.addEventListener('click', function() {

                deleteModal.close();

            });


            // Close when clicking outside the dialog.

            deleteModal.addEventListener('click', function(event) {

                if (event.target !== deleteModal) return;

                const rect = deleteModal.getBoundingClientRect();

                const outside =
                    event.clientX < rect.left ||
                    event.clientX > rect.right ||
                    event.clientY < rect.top ||
                    event.clientY > rect.bottom;

                if (outside) {

                    deleteModal.close();

                }

            });


            // Prevent submission without a selected bus.

            deleteForm.addEventListener('submit', function(event) {

                if (!deleteForm.getAttribute('action')) {

                    event.preventDefault();

                }

            });


            deleteModal.addEventListener('close', function() {

                deleteForm.removeAttribute('action');

                deleteNumber.textContent = '';

            });

        });
    </script>

</x-admin-app>