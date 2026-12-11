<x-admin-app>

    <section class="relative overflow-hidden bg-sand pt-8 pb-16 sm:pt-12">

        {{-- ================= BACKGROUND ================= --}}

        <svg class="pointer-events-none absolute inset-x-0 top-0 h-[300px] w-full"
            aria-hidden="true">

            <defs>
                <pattern id="create-bus-zellige"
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
                fill="url(#create-bus-zellige)" />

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

                <a href="{{ route('buses.index') }}"
                    class="transition hover:text-clay">

                    Liste des bus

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

                    Ajouter

                </span>

            </nav>


            {{-- ================= PAGE HEADER ================= --}}

            <div class="mb-10">

                <h1 class="text-3xl font-extrabold tracking-tight
                           text-ink sm:text-4xl lg:text-5xl">

                    Ajouter un
                    <span class="text-clay">nouveau bus</span>

                </h1>

                <p class="mt-3 max-w-xl text-sm leading-relaxed
                          text-ink-soft sm:text-base">

                    Enrichissez votre réseau de transport
                    en ajoutant une nouvelle ligne de bus.

                </p>

            </div>


            {{-- ================= FORM CONTAINER ================= --}}

            <div class="mx-auto max-w-xl">

                <div class="overflow-hidden rounded-3xl
                            border border-line/70 bg-white
                            shadow-[0_12px_40px_rgba(59,36,24,.08)]
                            animate-fade-in">


                    {{-- ================= FORM HEADER ================= --}}

                    <div class="flex items-center gap-4
                                border-b border-line/60
                                p-6 sm:p-8">

                        <div class="flex size-16 shrink-0 items-center
                                    justify-center rounded-[20px]
                                    bg-cream text-clay">

                            @include('partials.icon-bus', ['size' => 32])

                        </div>

                        <div>

                            <h2 class="text-xl font-extrabold
                                       text-ink sm:text-2xl">

                                Informations du bus

                            </h2>

                            <p class="mt-1 text-sm text-ink-soft">

                                Renseignez les informations de la ligne.

                            </p>

                        </div>

                    </div>


                    {{-- ================= FORM ================= --}}

                    <form method="POST"
                        action="{{ route('buses.store') }}">

                        @csrf


                        <div class="space-y-7 p-6 sm:p-8">


                            {{-- ================= BUS NUMBER ================= --}}

                            <div>

                                <label for="n_bus"
                                    class="mb-2 block text-sm
                                           font-extrabold text-ink">

                                    Numéro du bus
                                    <span class="text-clay">*</span>

                                </label>

                                <div class="relative">

                                    <svg class="pointer-events-none absolute
                                                left-4 top-1/2 size-5
                                                -translate-y-1/2
                                                text-ink-soft/60"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M4 9h16M4 15h16
                                               M10 3 6 21M18 3l-4 18" />

                                    </svg>

                                    <input type="text"
                                        name="n_bus"
                                        id="n_bus"
                                        placeholder="Ex. 16"
                                        value="{{ old('n_bus') }}"
                                        autocomplete="off"
                                        required
                                        aria-describedby="n_bus-help{{ $errors->has('n_bus') ? ' n_bus-error' : '' }}"
                                        @error('n_bus')
                                        aria-invalid="true"
                                        @enderror
                                        class="block w-full rounded-2xl
                                               border bg-sand/30
                                               py-4 pl-12 pr-4
                                               text-lg font-bold text-ink
                                               outline-none transition-all
                                               placeholder:font-medium
                                               placeholder:text-ink-soft/50
                                               focus:border-clay
                                               focus:bg-white
                                               focus:ring-4 focus:ring-clay/10
                                               @error('n_bus')
                                                   border-red-500
                                               @else
                                                   border-line
                                               @enderror">

                                </div>


                                {{-- Input help --}}

                                <p id="n_bus-help"
                                    class="mt-2 text-xs font-medium
                                           text-ink-soft">

                                    Saisissez le numéro de la ligne
                                    à enregistrer.

                                </p>


                                {{-- Validation error --}}

                                @error('n_bus')

                                <p id="n_bus-error"
                                    role="alert"
                                    class="mt-2 flex items-center gap-2
                                               text-sm font-semibold
                                               text-red-600">

                                    <svg class="size-4 shrink-0"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        viewBox="0 0 24 24">

                                        <circle cx="12" cy="12" r="9" />

                                        <path stroke-linecap="round"
                                            d="M12 8v4m0 4h.01" />

                                    </svg>

                                    {{ $message }}

                                </p>

                                @enderror

                            </div>


                            {{-- ================= INFORMATION ================= --}}

                            <div class="flex items-start gap-3
                                        rounded-2xl border border-line/70
                                        bg-cream/60 p-4 sm:p-5">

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

                                <div>

                                    <h3 class="text-sm font-extrabold
                                               text-bronze">

                                        Bon à savoir

                                    </h3>

                                    <p class="mt-1.5 text-sm
                                              leading-relaxed text-ink-soft">

                                        Après la création du bus,
                                        vous pourrez lui associer des arrêts
                                        et configurer ses itinéraires
                                        aller et retour.

                                    </p>

                                </div>

                            </div>


                            {{-- Required fields --}}

                            <p class="text-xs font-medium text-ink-soft">

                                Les champs marqués d'un
                                <span class="font-bold text-clay">*</span>
                                sont obligatoires.

                            </p>

                        </div>


                        {{-- ================= FORM ACTIONS ================= --}}

                        <div class="flex flex-col-reverse gap-3
                                    border-t border-line/60
                                    bg-sand/20 p-6
                                    sm:flex-row sm:justify-end sm:px-8">


                            {{-- Cancel button --}}

                            <a href="{{ route('buses.index') }}"
                                class="inline-flex items-center
                                       justify-center gap-2
                                       rounded-xl border border-line
                                       bg-white px-6 py-3.5
                                       text-sm font-bold text-ink-soft
                                       transition hover:bg-cream
                                       hover:text-ink">

                                Annuler

                            </a>


                            {{-- Submit button --}}

                            <button type="submit"
                                class="group inline-flex items-center
                                       justify-center gap-2
                                       rounded-xl bg-clay px-6 py-3.5
                                       text-sm font-extrabold text-white
                                       shadow-lg shadow-clay/15
                                       transition-all duration-200
                                       hover:bg-clay-dark
                                       active:scale-[.98]">

                                <svg class="size-5" fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 5v14M5 12h14" />

                                </svg>

                                Ajouter le bus

                            </button>

                        </div>

                    </form>

                </div>


                {{-- ================= BACK LINK ================= --}}

                <div class="mt-6 text-center">

                    <a href="{{ route('buses.index') }}"
                        class="group inline-flex items-center gap-2
                               text-sm font-bold text-clay
                               transition hover:text-clay-dark">

                        <svg class="size-4 transition-transform
                                    group-hover:-translate-x-1"
                            fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m12 19-7-7 7-7M5 12h14" />

                        </svg>

                        Retour à la liste des bus

                    </a>

                </div>

            </div>

        </div>

    </section>

</x-admin-app>