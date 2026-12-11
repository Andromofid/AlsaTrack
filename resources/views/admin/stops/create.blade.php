<x-admin-app>

    @php
    $stops = $bus->stops->sortByDesc('stop_order')->values();
    $allerCount = $stops->where('direction', 'aller')->count();
    $retourCount = $stops->where('direction', 'retour')->count();

    $inputClass = 'block w-full rounded-xl border border-line
    bg-sand/30 px-4 py-3 text-sm font-semibold text-ink
    outline-none transition
    placeholder:font-medium placeholder:text-ink-soft/50
    focus:border-clay focus:bg-white focus:ring-4
    focus:ring-clay/10';
    @endphp

    <style>
        #stopMap {
            z-index: 1;
            font-family: inherit;
        }

        #stopMap .leaflet-control-zoom {
            border: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(59, 36, 24, .12);
        }

        #stopMap .leaflet-popup-content-wrapper {
            border-radius: 14px;
            color: var(--color-ink);
            font-family: inherit;
            font-weight: 700;
        }
    </style>

    <section class="relative overflow-hidden bg-sand pt-8 pb-12 sm:pt-12">

        {{-- ================= BACKGROUND ================= --}}

        <svg class="pointer-events-none absolute inset-x-0 top-0 h-[300px] w-full"
            aria-hidden="true">

            <defs>
                <pattern id="stop-create-zellige"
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
                fill="url(#stop-create-zellige)" />

        </svg>

        <div class="pointer-events-none absolute inset-x-0 top-0
                    h-[300px] bg-linear-to-b from-sand/20 to-sand">
        </div>


        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- ================= BREADCRUMB ================= --}}

            <nav aria-label="Fil d'Ariane"
                class="mb-6 flex flex-wrap items-center gap-2
                       text-sm font-semibold text-ink-soft">

                <a href="{{ route('admin.dashboard') }}"
                    class="hover:text-clay">

                    Administration

                </a>

                <span class="text-ink-soft/50">/</span>

                <a href="{{ route('stops.index') }}"
                    class="hover:text-clay">

                    Les arrêts

                </a>

                <span class="text-ink-soft/50">/</span>

                <span class="font-bold text-clay"
                    aria-current="page">

                    Ligne {{ $bus->n_bus }}

                </span>

            </nav>


            {{-- ================= PAGE HEADER ================= --}}

            <div class="mb-8 flex flex-col justify-between gap-5
                        sm:flex-row sm:items-center">

                <div class="flex items-center gap-4 sm:gap-5">

                    <div class="flex size-20 shrink-0 flex-col
                                items-center justify-center rounded-3xl
                                bg-clay text-white shadow-lg
                                shadow-clay/20">

                        <span class="text-xs font-bold tracking-widest
                                     text-white/80">

                            LIGNE

                        </span>

                        <span class="text-4xl font-extrabold leading-none">

                            {{ $bus->n_bus }}

                        </span>

                    </div>

                    <div>

                        <h1 class="text-2xl font-extrabold tracking-tight
                                   text-ink sm:text-4xl">

                            Gestion des
                            <span class="text-clay">arrêts</span>

                        </h1>

                        <p class="mt-2 text-sm leading-relaxed
                                  text-ink-soft sm:text-base">

                            Configurez les arrêts et les itinéraires
                            de cette ligne de bus.

                        </p>

                    </div>

                </div>


                <a href="{{ route('stops.index') }}"
                    class="inline-flex w-fit shrink-0 items-center
                           justify-center gap-2 rounded-xl
                           border border-line bg-white px-5 py-3
                           text-sm font-bold text-clay
                           transition hover:bg-cream">

                    <svg class="size-4" fill="none"
                        stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m12 19-7-7 7-7M5 12h14" />

                    </svg>

                    Toutes les lignes

                </a>

            </div>


            {{-- ================= STATISTICS ================= --}}

            <div class="mb-8 grid grid-cols-1 gap-4
                        sm:grid-cols-3">

                {{-- Total stops --}}

                <div class="flex items-center gap-4 rounded-2xl
                            border border-line/60 bg-white p-5
                            shadow-[0_8px_24px_rgba(59,36,24,.05)]">

                    <div class="flex size-14 shrink-0 items-center
                                justify-center rounded-2xl
                                bg-cream text-clay">

                        <svg class="size-7" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20 10c0 6-8 12-8 12
                                   S4 16 4 10a8 8 0 1 1 16 0Z" />

                            <circle cx="12" cy="10" r="3" />

                        </svg>

                    </div>

                    <div>

                        <p class="text-sm font-semibold text-ink-soft">
                            Total des arrêts
                        </p>

                        <p class="mt-1 text-3xl font-extrabold text-ink">

                            {{ $stops->count() }}

                        </p>

                    </div>

                </div>


                {{-- Aller --}}

                <div class="flex items-center gap-4 rounded-2xl
                            border border-line/60 bg-white p-5
                            shadow-[0_8px_24px_rgba(59,36,24,.05)]">

                    <div class="flex size-14 shrink-0 items-center
                                justify-center rounded-2xl
                                bg-blue-50 text-blue-600">

                        <svg class="size-7" fill="none"
                            stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 12h14m-7-7 7 7-7 7" />

                        </svg>

                    </div>

                    <div>

                        <p class="text-sm font-semibold text-ink-soft">
                            Itinéraire aller
                        </p>

                        <p class="mt-1 text-3xl font-extrabold text-ink">

                            {{ $allerCount }}

                        </p>

                    </div>

                </div>


                {{-- Retour --}}

                <div class="flex items-center gap-4 rounded-2xl
                            border border-line/60 bg-white p-5
                            shadow-[0_8px_24px_rgba(59,36,24,.05)]">

                    <div class="flex size-14 shrink-0 items-center
                                justify-center rounded-2xl
                                bg-red-50 text-red-600">

                        <svg class="size-7" fill="none"
                            stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19 12H5m7-7-7 7 7 7" />

                        </svg>

                    </div>

                    <div>

                        <p class="text-sm font-semibold text-ink-soft">
                            Itinéraire retour
                        </p>

                        <p class="mt-1 text-3xl font-extrabold text-ink">

                            {{ $retourCount }}

                        </p>

                    </div>

                </div>

            </div>


            {{-- ================= FORM AND MAP ================= --}}

            <div class="mb-10 grid items-start gap-6
                        lg:grid-cols-2">


                {{-- ================= ADD STOP FORM ================= --}}

                <div class="overflow-hidden rounded-3xl
                            border border-line/70 bg-white
                            shadow-[0_8px_24px_rgba(59,36,24,.07)]">

                    {{-- Form header --}}

                    <div class="flex items-center gap-4
                                border-b border-line/60 p-5 sm:p-6">

                        <div class="flex size-12 shrink-0
                                    items-center justify-center
                                    rounded-2xl bg-cream text-clay">

                            <svg class="size-6" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M20 10c0 6-8 12-8 12
                                       S4 16 4 10a8 8 0 1 1 16 0Z
                                       M12 7v6M9 10h6" />

                            </svg>

                        </div>

                        <div>

                            <h2 class="text-xl font-extrabold text-ink">

                                Ajouter un arrêt

                            </h2>

                            <p class="mt-1 text-sm text-ink-soft">

                                Renseignez les informations du nouvel arrêt.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                        action="{{ route('stops.store') }}">

                        @csrf

                        <input type="hidden"
                            name="bus_id"
                            value="{{ $bus->id }}">


                        <div class="space-y-5 p-5 sm:p-6">


                            {{-- ================= STOP NAME ================= --}}

                            <div>

                                <label for="name"
                                    class="mb-2 block text-sm
                                           font-extrabold text-ink">

                                    Nom de l'arrêt
                                    <span class="text-clay">*</span>

                                </label>

                                <input type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name') }}"
                                    placeholder="Ex. Bab Ghemat 2"
                                    required
                                    class="{{ $inputClass }}
                                           @error('name') border-red-500 @enderror">

                                @error('name')

                                <p class="mt-2 text-xs font-semibold
                                              text-red-600">

                                    {{ $message }}

                                </p>

                                @enderror

                            </div>


                            <div class="grid grid-cols-1 gap-4
                                        sm:grid-cols-2">


                                {{-- ================= STOP ORDER ================= --}}

                                <div>

                                    <label for="stop_order"
                                        class="mb-2 block text-sm
                                               font-extrabold text-ink">

                                        Ordre de l'arrêt
                                        <span class="text-clay">*</span>

                                    </label>

                                    <input type="number"
                                        name="stop_order"
                                        id="stop_order"
                                        value="{{ old('stop_order') }}"
                                        placeholder="Ex. 1"
                                        min="1"
                                        step="1"
                                        required
                                        class="{{ $inputClass }}
                                               @error('stop_order') border-red-500 @enderror">

                                    @error('stop_order')

                                    <p class="mt-2 text-xs font-semibold
                                                  text-red-600">

                                        {{ $message }}

                                    </p>

                                    @enderror

                                </div>


                                {{-- ================= DIRECTION ================= --}}

                                <div>

                                    <label for="direction"
                                        class="mb-2 block text-sm
                                               font-extrabold text-ink">

                                        Direction
                                        <span class="text-clay">*</span>

                                    </label>

                                    <select name="direction"
                                        id="direction"
                                        required
                                        class="{{ $inputClass }}
                                               @error('direction') border-red-500 @enderror">

                                        <option value="retour"
                                            @selected(old('direction', 'retour' )==='retour' )>

                                            Retour

                                        </option>

                                        <option value="aller"
                                            @selected(old('direction')==='aller' )>

                                            Aller

                                        </option>

                                    </select>

                                    @error('direction')

                                    <p class="mt-2 text-xs font-semibold
                                                  text-red-600">

                                        {{ $message }}

                                    </p>

                                    @enderror

                                </div>

                            </div>


                            {{-- ================= COORDINATES ================= --}}

                            <div class="grid grid-cols-1 gap-4
                                        sm:grid-cols-2">


                                {{-- Latitude --}}

                                <div>

                                    <label for="latitude"
                                        class="mb-2 block text-sm
                                               font-extrabold text-ink">

                                        Latitude
                                        <span class="text-clay">*</span>

                                    </label>

                                    <input type="number"
                                        step="any"
                                        min="-90"
                                        max="90"
                                        name="latitude"
                                        id="latitude"
                                        value="{{ old('latitude') }}"
                                        placeholder="31.6325"
                                        required
                                        class="{{ $inputClass }}
                                               @error('latitude') border-red-500 @enderror">

                                    @error('latitude')

                                    <p class="mt-2 text-xs font-semibold
                                                  text-red-600">

                                        {{ $message }}

                                    </p>

                                    @enderror

                                </div>


                                {{-- Longitude --}}

                                <div>

                                    <label for="longitude"
                                        class="mb-2 block text-sm
                                               font-extrabold text-ink">

                                        Longitude
                                        <span class="text-clay">*</span>

                                    </label>

                                    <input type="number"
                                        step="any"
                                        min="-180"
                                        max="180"
                                        name="longitude"
                                        id="longitude"
                                        value="{{ old('longitude') }}"
                                        placeholder="-7.9895"
                                        required
                                        class="{{ $inputClass }}
                                               @error('longitude') border-red-500 @enderror">

                                    @error('longitude')

                                    <p class="mt-2 text-xs font-semibold
                                                  text-red-600">

                                        {{ $message }}

                                    </p>

                                    @enderror

                                </div>

                            </div>


                            {{-- ================= MAP HELP ================= --}}

                            <div class="flex items-start gap-3
                                        rounded-xl border border-line/70
                                        bg-cream/60 p-4">

                                <svg class="mt-0.5 size-5 shrink-0
                                            text-bronze"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24">

                                    <circle cx="12" cy="12" r="9" />

                                    <path stroke-linecap="round"
                                        d="M12 11v5m0-8h.01" />

                                </svg>

                                <p class="text-xs leading-relaxed
                                          text-ink-soft sm:text-sm">

                                    Cliquez directement sur la carte
                                    pour remplir automatiquement
                                    la latitude et la longitude.

                                </p>

                            </div>

                        </div>


                        {{-- ================= FORM ACTION ================= --}}

                        <div class="border-t border-line/60
                                    bg-sand/20 p-5 sm:p-6">

                            <button type="submit"
                                class="flex w-full items-center
                                       justify-center gap-2
                                       rounded-xl bg-clay px-6 py-3.5
                                       text-sm font-extrabold text-white
                                       shadow-lg shadow-clay/15
                                       transition hover:bg-clay-dark
                                       active:scale-[.98]">

                                <svg class="size-5" fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 5v14M5 12h14" />

                                </svg>

                                Enregistrer l'arrêt

                            </button>

                        </div>

                    </form>

                </div>


                {{-- ================= MAP CARD ================= --}}

                <div class="overflow-hidden rounded-3xl
                            border border-line/70 bg-white
                            shadow-[0_8px_24px_rgba(59,36,24,.07)]">

                    <div class="flex items-center gap-4
                                border-b border-line/60 p-5 sm:p-6">

                        <div class="flex size-12 shrink-0
                                    items-center justify-center
                                    rounded-2xl bg-palm/10 text-palm">

                            <svg class="size-6" fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m3 6 6-3 6 3 6-3v15
                                       l-6 3-6-3-6 3V6ZM9 3v15M15 6v15" />

                            </svg>

                        </div>

                        <div>

                            <h2 class="text-xl font-extrabold text-ink">

                                Position sur la carte

                            </h2>

                            <p class="mt-1 text-sm text-ink-soft">

                                Sélectionnez l'emplacement du nouvel arrêt.

                            </p>

                        </div>

                    </div>


                    <div class="p-3">

                        <div id="stopMap"
                            class="h-[360px] w-full rounded-2xl
                                   bg-cream sm:h-[400px]">
                        </div>

                    </div>


                    {{-- Map legend --}}

                    <div class="flex flex-wrap items-center
                                justify-between gap-3 px-5 pb-5">

                        <div class="flex flex-wrap items-center
                                    gap-4 text-xs font-bold text-ink-soft">

                            <div class="flex items-center gap-2">

                                <span class="h-1 w-5 rounded-full bg-blue-600"></span>

                                Aller

                            </div>

                            <div class="flex items-center gap-2">

                                <span class="h-1 w-5 rounded-full bg-red-600"></span>

                                Retour

                            </div>

                            <div class="flex items-center gap-2">

                                <span class="size-2.5 rounded-full bg-clay"></span>

                                Nouvel arrêt

                            </div>

                        </div>


                        <button type="button"
                            id="fitStopsBtn"
                            class="flex items-center gap-2
                                   rounded-xl bg-sand px-3 py-2
                                   text-xs font-bold text-clay
                                   transition hover:bg-cream">

                            <svg class="size-4" fill="none"
                                stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 3H3v5m13-5h5v5
                                       M3 16v5h5m13-5v5h-5" />

                            </svg>

                            Recentrer

                        </button>

                    </div>

                </div>

            </div>


            {{-- ================= STOPS TABLE ================= --}}

            <div class="overflow-hidden rounded-3xl
                        border border-line/70 bg-white
                        shadow-[0_8px_24px_rgba(59,36,24,.07)]">


                {{-- ================= TABLE TOOLBAR ================= --}}

                <div class="flex flex-col justify-between gap-5
                            border-b border-line/60 p-5
                            lg:flex-row lg:items-center sm:p-6">

                    <div class="flex items-center gap-4">

                        <div class="flex size-14 shrink-0
                                    items-center justify-center
                                    rounded-2xl bg-cream text-clay">

                            <svg class="size-7" fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 6h11M9 12h11M9 18h11
                                       M4 6h.01M4 12h.01M4 18h.01" />

                            </svg>

                        </div>

                        <div>

                            <h2 class="text-xl font-extrabold text-ink">

                                Arrêts enregistrés

                            </h2>

                            <p class="mt-1 text-sm text-ink-soft">

                                {{ $stops->count() }} arrêt(s)
                                pour la ligne {{ $bus->n_bus }}

                            </p>

                        </div>

                    </div>


                    {{-- Filters --}}

                    <div class="flex flex-col gap-3 sm:flex-row">

                        <div class="relative">

                            <svg class="pointer-events-none absolute
                                        left-3 top-1/2 size-5
                                        -translate-y-1/2 text-ink-soft/60"
                                fill="none" stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <circle cx="11" cy="11" r="7" />

                                <path stroke-linecap="round"
                                    d="m20 20-4-4" />

                            </svg>

                            <input type="search"
                                id="stopSearch"
                                placeholder="Rechercher un arrêt..."
                                aria-label="Rechercher un arrêt"
                                class="{{ $inputClass }} !pl-10">

                        </div>


                        <select id="directionFilter"
                            aria-label="Filtrer par direction"
                            class="rounded-xl border border-line
                                   bg-sand/30 px-4 py-3
                                   text-sm font-bold text-ink
                                   outline-none focus:border-clay">

                            <option value="all">
                                Toutes les directions
                            </option>

                            <option value="aller">
                                Aller
                            </option>

                            <option value="retour">
                                Retour
                            </option>

                        </select>

                    </div>

                </div>


                {{-- ================= TABLE CONTENT ================= --}}

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[850px]
                                  text-left text-sm">

                        <thead class="border-b border-line/60 bg-sand/50">

                            <tr class="text-xs font-extrabold uppercase
                                       tracking-wider text-ink-soft">

                                <th scope="col" class="px-6 py-4">
                                    Nom de l'arrêt
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Ordre
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Direction
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Latitude
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Longitude
                                </th>

                                <th scope="col" class="px-6 py-4 text-center">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-line/50">

                            @forelse($stops as $stop)

                            <tr class="stop-row transition hover:bg-sand/30"
                                data-name="{{ $stop->name }}"
                                data-direction="{{ $stop->direction }}">


                                {{-- Stop name --}}

                                <th scope="row"
                                    class="px-6 py-4 font-bold text-ink">

                                    <div class="flex items-center gap-3">

                                        <div class="flex size-10 shrink-0
                                                        items-center justify-center
                                                        rounded-xl bg-cream
                                                        text-clay">

                                            <svg class="size-5" fill="none"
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

                                        <span class="whitespace-nowrap">

                                            {{ $stop->name }}

                                        </span>

                                    </div>

                                </th>


                                {{-- Order --}}

                                <td class="px-6 py-4">

                                    <span class="inline-flex min-w-9
                                                     items-center justify-center
                                                     rounded-lg bg-sand
                                                     px-2 py-1.5 font-extrabold
                                                     text-ink">

                                        {{ $stop->stop_order }}

                                    </span>

                                </td>


                                {{-- Direction --}}

                                <td class="px-6 py-4">

                                    @if($stop->direction === 'aller')

                                    <span class="inline-flex items-center
                                                         gap-1.5 rounded-full
                                                         bg-blue-50 px-3 py-1.5
                                                         text-xs font-bold
                                                         text-blue-700">

                                        <span class="size-1.5 rounded-full
                                                             bg-blue-600"></span>

                                        Aller

                                    </span>

                                    @elseif($stop->direction === 'retour')

                                    <span class="inline-flex items-center
                                                         gap-1.5 rounded-full
                                                         bg-red-50 px-3 py-1.5
                                                         text-xs font-bold
                                                         text-red-700">

                                        <span class="size-1.5 rounded-full
                                                             bg-red-600"></span>

                                        Retour

                                    </span>

                                    @else

                                    <span class="text-xs text-ink-soft">
                                        Non définie
                                    </span>

                                    @endif

                                </td>


                                {{-- Coordinates --}}

                                <td class="whitespace-nowrap px-6 py-4
                                               font-medium tabular-nums
                                               text-ink-soft">

                                    {{ $stop->latitude }}

                                </td>

                                <td class="whitespace-nowrap px-6 py-4
                                               font-medium tabular-nums
                                               text-ink-soft">

                                    {{ $stop->longitude }}

                                </td>


                                {{-- Actions --}}

                                <td class="px-6 py-4">

                                    <div class="flex items-center
                                                    justify-center gap-2">


                                        {{-- Locate on map --}}

                                        <button type="button"
                                            data-locate-stop
                                            data-stop-id="{{ $stop->id }}"
                                            title="Localiser sur la carte"
                                            aria-label="Localiser {{ $stop->name }}"
                                            class="flex size-10 items-center
                                                       justify-center rounded-xl
                                                       bg-palm/10 text-palm
                                                       transition hover:bg-palm
                                                       hover:text-white">

                                            <svg class="size-5" fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                viewBox="0 0 24 24">

                                                <circle cx="12" cy="12" r="8" />

                                                <circle cx="12" cy="12" r="3" />

                                                <path stroke-linecap="round"
                                                    d="M12 2v2m0 16v2
                                                           M2 12h2m16 0h2" />

                                            </svg>

                                        </button>


                                        {{-- Delete --}}

                                        <button type="button"
                                            data-delete-stop
                                            data-stop-name="{{ $stop->name }}"
                                            data-delete-url="{{ route('stops.destroy', $stop->id) }}"
                                            title="Supprimer l'arrêt"
                                            aria-label="Supprimer {{ $stop->name }}"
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

                            <tr>

                                <td colspan="6" class="px-6 py-14 text-center">

                                    <div class="mx-auto mb-4 flex size-16
                                                    items-center justify-center
                                                    rounded-2xl bg-cream
                                                    text-clay">

                                        <svg class="size-8" fill="none"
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

                                    <h3 class="text-lg font-extrabold text-ink">

                                        Aucun arrêt disponible

                                    </h3>

                                    <p class="mt-2 text-sm text-ink-soft">

                                        Utilisez le formulaire ci-dessus
                                        pour ajouter votre premier arrêt.

                                    </p>

                                </td>

                            </tr>

                            @endforelse


                            {{-- No search results --}}

                            <tr id="noStopResults" class="hidden">

                                <td colspan="6" class="px-6 py-12 text-center">

                                    <h3 class="font-extrabold text-ink">
                                        Aucun résultat trouvé
                                    </h3>

                                    <p class="mt-2 text-sm text-ink-soft">

                                        Essayez une autre recherche
                                        ou une autre direction.

                                    </p>

                                    <button type="button" id="resetFilters"
                                        class="mt-4 text-sm font-bold
                                               text-clay hover:underline">

                                        Réinitialiser les filtres

                                    </button>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                {{-- ================= TABLE FOOTER ================= --}}

                <div class="border-t border-line/60 bg-sand/20
                            px-6 py-4 text-sm font-medium text-ink-soft"
                    role="status" aria-live="polite">

                    Affichage de

                    <span id="visibleStopCount"
                        class="font-extrabold text-ink">

                        {{ $stops->count() }}

                    </span>

                    arrêt(s) sur

                    <span class="font-extrabold text-ink">

                        {{ $stops->count() }}

                    </span>

                </div>

            </div>

        </div>

    </section>


    {{-- ================= DELETE MODAL ================= --}}

    <dialog id="deleteStopModal"
        aria-labelledby="deleteStopTitle"
        class="fixed inset-0 m-auto w-[90%] max-w-md
               rounded-3xl bg-white p-6 text-ink
               shadow-2xl backdrop:bg-night/60
               backdrop:backdrop-blur-sm sm:p-8">

        <div class="mx-auto mb-5 flex size-20
                    items-center justify-center rounded-3xl
                    bg-red-50 text-red-600">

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

            <h2 id="deleteStopTitle"
                class="text-2xl font-extrabold text-ink">

                Supprimer cet arrêt ?

            </h2>

            <p class="mt-3 text-sm leading-relaxed text-ink-soft">

                Vous êtes sur le point de supprimer l'arrêt

                <strong id="deleteStopName" class="text-ink"></strong>.

                Cette action est irréversible.

            </p>

        </div>


        <form id="deleteStopForm" method="POST" class="mt-7">

            @csrf
            @method('DELETE')

            <div class="grid grid-cols-2 gap-3">

                <button type="button"
                    id="cancelStopDelete"
                    autofocus
                    class="rounded-xl border border-line
                           bg-sand px-4 py-3.5 font-bold
                           text-ink transition hover:bg-cream">

                    Annuler

                </button>

                <button type="submit"
                    class="rounded-xl bg-red-600 px-4 py-3.5
                           font-extrabold text-white
                           transition hover:bg-red-700">

                    Supprimer

                </button>

            </div>

        </form>

    </dialog>


    {{-- ================= LEAFLET ================= --}}

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const stops = @json($stops);

            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');

            const stopMarkers = new Map();

            let selectedMarker = null;


            // ================= COORDINATE VALIDATION =================

            function getCoordinates(latitude, longitude) {

                if (
                    latitude == null ||
                    longitude == null ||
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


            // ================= SAFE POPUP =================

            function createPopup(text) {

                const element = document.createElement('span');

                element.textContent = text;

                return element;

            }


            // ================= INITIALIZE MAP =================

            const map = L.map('stopMap').setView(
                [31.6295, -7.9811],
                13
            );

            L.tileLayer(
                'https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }
            ).addTo(map);


            const bounds = L.latLngBounds([]);

            const routes = {
                aller: [],
                retour: []
            };


            // ================= EXISTING STOPS =================

            const orderedStops = [...stops].sort(
                (a, b) => Number(a.stop_order) - Number(b.stop_order)
            );


            orderedStops.forEach(function(stop) {

                const coordinates = getCoordinates(
                    stop.latitude,
                    stop.longitude
                );

                if (!coordinates) return;

                const color = stop.direction === 'aller' ?
                    '#2563EB' :
                    stop.direction === 'retour' ?
                    '#DC2626' :
                    '#6B4F3F';

                if (Object.hasOwn(routes, stop.direction)) {

                    routes[stop.direction].push(coordinates);

                }

                const marker = L.circleMarker(coordinates, {

                        radius: 6,
                        color: '#FFFFFF',
                        weight: 2,
                        fillColor: color,
                        fillOpacity: 1

                    })
                    .addTo(map)
                    .bindPopup(
                        createPopup(
                            `${stop.name} — Arrêt ${stop.stop_order}`
                        )
                    );

                stopMarkers.set(String(stop.id), marker);

                bounds.extend(coordinates);

            });


            // ================= ROUTE POLYLINES =================

            L.polyline(routes.aller, {

                color: '#2563EB',
                weight: 4,
                opacity: 0.8

            }).addTo(map);


            L.polyline(routes.retour, {

                color: '#DC2626',
                weight: 4,
                opacity: 0.8

            }).addTo(map);


            function fitStops() {

                const visibleBounds = L.latLngBounds([]);

                if (bounds.isValid()) {
                    visibleBounds.extend(bounds);
                }

                if (selectedMarker) {
                    visibleBounds.extend(selectedMarker.getLatLng());
                }

                if (visibleBounds.isValid()) {

                    map.fitBounds(visibleBounds, {
                        padding: [35, 35],
                        maxZoom: 16
                    });

                } else {

                    map.setView([31.6295, -7.9811], 13);

                }

            }


            fitStops();


            // ================= SELECT NEW LOCATION =================

            function setSelectedLocation(lat, lng, updateInputs = true) {

                if (updateInputs) {

                    latitudeInput.value = lat.toFixed(6);
                    longitudeInput.value = lng.toFixed(6);

                }

                if (selectedMarker) {

                    selectedMarker.setLatLng([lat, lng]);

                } else {

                    selectedMarker = L.marker([lat, lng], {
                        draggable: true
                    }).addTo(map);

                    selectedMarker.bindPopup(
                        createPopup('Nouvel arrêt')
                    );

                    selectedMarker.on('dragend', function(event) {

                        const position = event.target.getLatLng();

                        setSelectedLocation(
                            position.lat,
                            position.lng
                        );

                    });

                }

            }


            // Automatically fill coordinates when clicking the map.

            map.on('click', function(event) {

                setSelectedLocation(
                    event.latlng.lat,
                    event.latlng.lng
                );

                selectedMarker.openPopup();

            });


            // Update marker when coordinates are entered manually.

            function updateMarkerFromInputs() {

                const coordinates = getCoordinates(
                    latitudeInput.value,
                    longitudeInput.value
                );

                if (!coordinates) {

                    if (selectedMarker) {

                        map.removeLayer(selectedMarker);
                        selectedMarker = null;

                    }

                    return;

                }

                setSelectedLocation(
                    coordinates[0],
                    coordinates[1],
                    false
                );

                map.panTo(coordinates);

            }


            latitudeInput.addEventListener(
                'change',
                updateMarkerFromInputs
            );

            longitudeInput.addEventListener(
                'change',
                updateMarkerFromInputs
            );


            // Restore marker after a Laravel validation error.

            updateMarkerFromInputs();


            document.getElementById('fitStopsBtn')
                .addEventListener('click', fitStops);


            // ================= LOCATE EXISTING STOP =================

            document.querySelectorAll('[data-locate-stop]')
                .forEach(function(button) {

                    const marker = stopMarkers.get(
                        button.dataset.stopId
                    );

                    if (!marker) {

                        button.disabled = true;

                        button.classList.add(
                            'opacity-40',
                            'cursor-not-allowed'
                        );

                        return;

                    }

                    button.addEventListener('click', function() {

                        const reducedMotion = window.matchMedia(
                            '(prefers-reduced-motion: reduce)'
                        ).matches;

                        document.getElementById('stopMap')
                            .scrollIntoView({
                                behavior: reducedMotion ? 'auto' : 'smooth',
                                block: 'center'
                            });

                        map.setView(marker.getLatLng(), 17, {
                            animate: !reducedMotion
                        });

                        marker.openPopup();

                    });

                });


            // ================= TABLE FILTERS =================

            const searchInput = document.getElementById('stopSearch');

            const directionFilter =
                document.getElementById('directionFilter');

            const rows = document.querySelectorAll('.stop-row');

            const noResults = document.getElementById('noStopResults');

            const visibleCount =
                document.getElementById('visibleStopCount');


            function filterStops() {

                const query = searchInput.value.trim().toLowerCase();

                const direction = directionFilter.value;

                let count = 0;

                rows.forEach(function(row) {

                    const matchesName =
                        row.dataset.name.toLowerCase().includes(query);

                    const matchesDirection =
                        direction === 'all' ||
                        row.dataset.direction === direction;

                    const visible =
                        matchesName && matchesDirection;

                    row.classList.toggle('hidden', !visible);

                    if (visible) {
                        count++;
                    }

                });

                visibleCount.textContent = count;

                noResults.classList.toggle(
                    'hidden',
                    count !== 0 || rows.length === 0
                );

            }


            searchInput.addEventListener('input', filterStops);

            directionFilter.addEventListener('change', filterStops);


            document.getElementById('resetFilters')
                .addEventListener('click', function() {

                    searchInput.value = '';

                    directionFilter.value = 'all';

                    filterStops();

                    searchInput.focus();

                });


            // ================= DELETE MODAL =================

            const deleteModal =
                document.getElementById('deleteStopModal');

            const deleteForm =
                document.getElementById('deleteStopForm');

            const deleteStopName =
                document.getElementById('deleteStopName');


            document.querySelectorAll('[data-delete-stop]')
                .forEach(function(button) {

                    button.addEventListener('click', function() {

                        deleteStopName.textContent =
                            button.dataset.stopName;

                        deleteForm.action =
                            button.dataset.deleteUrl;

                        deleteModal.showModal();

                    });

                });


            document.getElementById('cancelStopDelete')
                .addEventListener('click', function() {

                    deleteModal.close();

                });


            deleteForm.addEventListener('submit', function(event) {

                if (!deleteForm.getAttribute('action')) {

                    event.preventDefault();

                }

            });


            deleteModal.addEventListener('close', function() {

                deleteForm.removeAttribute('action');

                deleteStopName.textContent = '';

            });

        });
    </script>

</x-admin-app>