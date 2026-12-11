<footer class="border-t border-line bg-white">

    <div class="mx-auto max-w-7xl px-5 py-6
                sm:px-6 lg:px-8">

        <div class="flex flex-col items-center
                    justify-between gap-5
                    md:flex-row">

            {{-- ================= BRAND ================= --}}

            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3">

                <div class="flex size-11 items-center
                            justify-center rounded-2xl
                            bg-cream text-clay">

                    @include('partials.icon-bus', ['size' => 26])

                </div>

                <div>

                    <span class="block text-base
                                 font-extrabold text-ink">

                        BusTrack
                        <span class="text-clay">Marrakech</span>

                    </span>

                    <span class="block text-xs
                                 font-medium text-ink-soft">

                        Espace administration

                    </span>

                </div>

            </a>

            {{-- ================= COPYRIGHT ================= --}}

            <p class="text-center text-sm
                      font-medium text-ink-soft">

                &copy; {{ now()->year }} BusTrack Marrakech.
                Tous droits réservés.

            </p>

            {{-- ================= PUBLIC WEBSITE ================= --}}

            <a href="{{ route('home') }}"
                class="group inline-flex items-center
                       gap-2 rounded-xl border border-line
                       bg-sand/50 px-4 py-2.5
                       text-sm font-bold text-clay
                       transition hover:border-clay/30
                       hover:bg-cream">

                Voir le site public

                <svg class="size-4 transition-transform
                            group-hover:-translate-y-0.5
                            group-hover:translate-x-0.5"
                    fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M7 17 17 7M7 7h10v10" />

                </svg>

            </a>

        </div>

    </div>

</footer>