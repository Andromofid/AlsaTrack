<x-app>

    <section class="relative flex min-h-screen items-center
                    justify-center overflow-hidden px-5 pt-28 pb-16">

        {{-- ================= BACKGROUND ================= --}}

        <svg class="pointer-events-none absolute inset-0 h-full w-full"
            aria-hidden="true">

            <defs>
                <pattern id="login-zellige"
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
                fill="url(#login-zellige)" />

        </svg>

        <div class="pointer-events-none absolute inset-0
                    bg-linear-to-b from-sand/20 via-sand/50 to-sand">
        </div>


        {{-- ================= LOGIN CONTAINER ================= --}}

        <div class="relative w-full max-w-[460px] animate-fade-in">

            <div class="rounded-[32px] border border-line/60
                        bg-white p-6 sm:p-10
                        shadow-[0_24px_60px_rgba(59,36,24,.12)]">


                {{-- ================= BRAND ================= --}}

                <div class="mb-8 text-center">

                    <a href="{{ route('home') }}"
                        class="inline-flex flex-col items-center gap-3">

                        <div class="flex size-20 items-center
                                    justify-center rounded-[24px]
                                    bg-cream text-clay">

                            @include('partials.icon-bus', ['size' => 40])

                        </div>

                        <span class="text-2xl font-extrabold
                                     tracking-tight text-ink">

                            BusTrack
                            <span class="text-clay">Marrakech</span>

                        </span>

                    </a>

                    {{-- Admin badge --}}

                    <div class="mt-5 inline-flex items-center gap-2
                                rounded-full bg-sand px-4 py-2
                                text-xs font-extrabold text-bronze">

                        <svg class="size-4" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 22s8-4 8-11V5l-8-3-8 3v6
                                   c0 7 8 11 8 11Z" />

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m9 12 2 2 4-4" />

                        </svg>

                        Espace administration

                    </div>

                    <h1 class="mt-5 text-3xl font-extrabold
                               tracking-tight text-ink sm:text-4xl">

                        Bon retour !

                    </h1>

                    <p class="mt-3 text-sm leading-relaxed
                              text-ink-soft sm:text-base">

                        Connectez-vous pour accéder à votre
                        espace administrateur.

                    </p>

                </div>


                {{-- ================= ERRORS ================= --}}

                @if($errors->any())

                <div role="alert"
                    class="mb-6 flex items-start gap-3
                               rounded-2xl border border-red-200
                               bg-red-50 p-4">

                    <svg class="mt-0.5 size-5 shrink-0
                                    text-red-600"
                        fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">

                        <circle cx="12" cy="12" r="9" />

                        <path stroke-linecap="round"
                            d="M12 8v4m0 4h.01" />

                    </svg>

                    <div>

                        <p class="text-sm font-extrabold
                                      text-red-700">

                            Échec de la connexion

                        </p>

                        <ul class="mt-1.5 space-y-1
                                       text-sm text-red-600">

                            @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                </div>

                @endif


                {{-- ================= LOGIN FORM ================= --}}

                <form method="POST"
                    action="{{ route('admin.login.submit') }}"
                    class="space-y-5">

                    @csrf


                    {{-- Email --}}

                    <div>

                        <label for="email"
                            class="mb-2 block text-sm
                                   font-extrabold text-ink">

                            Adresse email

                        </label>

                        <div class="relative">

                            <svg class="pointer-events-none absolute
                                        left-4 top-1/2 size-5
                                        -translate-y-1/2
                                        text-ink-soft/60"
                                fill="none" stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <rect x="2" y="4" width="20"
                                    height="16" rx="3" />

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m3 6 9 7 9-7" />

                            </svg>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                placeholder="admin@exemple.com"
                                autocomplete="username"
                                required
                                @error('email')
                                aria-invalid="true"
                                @enderror
                                class="w-full rounded-2xl border
                                       bg-sand/30 py-4 pl-12 pr-4
                                       font-semibold text-ink
                                       outline-none transition-all
                                       placeholder:font-medium
                                       placeholder:text-ink-soft/50
                                       focus:border-clay
                                       focus:bg-white
                                       focus:ring-4 focus:ring-clay/10
                                       @error('email')
                                           border-red-500
                                       @else
                                           border-line
                                       @enderror">

                        </div>

                    </div>


                    {{-- Password --}}

                    <div>

                        <label for="password"
                            class="mb-2 block text-sm
                                   font-extrabold text-ink">

                            Mot de passe

                        </label>

                        <div class="relative">

                            {{-- Lock icon --}}

                            <svg class="pointer-events-none absolute
                                        left-4 top-1/2 size-5
                                        -translate-y-1/2
                                        text-ink-soft/60"
                                fill="none" stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <rect x="3" y="11" width="18"
                                    height="11" rx="3" />

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M7 11V7a5 5 0 0 1 10 0v4
                                       M12 15v3" />

                            </svg>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Votre mot de passe"
                                autocomplete="current-password"
                                required
                                @error('password')
                                aria-invalid="true"
                                @enderror
                                class="w-full rounded-2xl border
                                       bg-sand/30 py-4 pl-12 pr-12
                                       font-semibold text-ink
                                       outline-none transition-all
                                       placeholder:font-medium
                                       placeholder:text-ink-soft/50
                                       focus:border-clay
                                       focus:bg-white
                                       focus:ring-4 focus:ring-clay/10
                                       @error('password')
                                           border-red-500
                                       @else
                                           border-line
                                       @enderror">


                            {{-- Show / hide password --}}

                            <button type="button"
                                id="togglePassword"
                                aria-label="Afficher le mot de passe"
                                aria-controls="password"
                                aria-pressed="false"
                                class="absolute right-2 top-1/2
                                       flex size-10 -translate-y-1/2
                                       items-center justify-center
                                       rounded-xl text-ink-soft
                                       transition hover:bg-cream
                                       hover:text-clay">

                                {{-- Eye icon --}}

                                <svg id="eyeIcon"
                                    class="size-5"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2 12s3.5-7 10-7
                                           10 7 10 7-3.5 7-10 7
                                           S2 12 2 12Z" />

                                    <circle cx="12" cy="12" r="3" />

                                </svg>

                                {{-- Eye off icon --}}

                                <svg id="eyeOffIcon"
                                    class="hidden size-5"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m3 3 18 18M10.6 10.7a2 2 0 0 0
                                           2.7 2.7M9.8 5.2A10 10 0 0 1
                                           12 5c6.5 0 10 7 10 7a15 15
                                           0 0 1-2.4 3.2M6.5 6.5C3.5
                                           8.5 2 12 2 12s3.5 7 10 7
                                           a10 10 0 0 0 4.5-1.1" />

                                </svg>

                            </button>

                        </div>

                    </div>


                    {{-- ================= SUBMIT ================= --}}

                    <button type="submit"
                        class="group mt-2 flex w-full items-center
                               justify-center gap-3 rounded-2xl
                               bg-clay px-6 py-4
                               text-base font-extrabold text-white
                               shadow-lg shadow-clay/15
                               transition-all duration-200
                               hover:bg-clay-dark
                               active:scale-[.98]">

                        Se connecter

                        <svg class="size-5 transition-transform
                                    group-hover:translate-x-1"
                            fill="none" stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 12h14m-7-7 7 7-7 7" />

                        </svg>

                    </button>

                </form>


                {{-- ================= BACK TO HOME ================= --}}

                <div class="mt-8 border-t border-line/70 pt-6
                            text-center">

                    <a href="{{ route('home') }}"
                        class="group inline-flex items-center
                               gap-2 text-sm font-bold text-clay
                               transition hover:text-clay-dark">

                        <svg class="size-4 transition-transform
                                    group-hover:-translate-x-1"
                            fill="none" stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m12 19-7-7 7-7M5 12h14" />

                        </svg>

                        Retour à l'accueil

                    </a>

                </div>

            </div>


            {{-- ================= FOOTNOTE ================= --}}

            <div class="mt-6 flex items-center justify-center
                        gap-2 text-center text-xs font-semibold
                        text-ink-soft sm:text-sm">

                <svg class="size-4 shrink-0"
                    fill="none" stroke="currentColor"
                    stroke-width="1.8"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 22s8-4 8-11V5l-8-3-8 3v6
                           c0 7 8 11 8 11Z
                           m-3-10 2 2 4-4" />

                </svg>

                Accès réservé aux administrateurs autorisés

            </div>

        </div>

    </section>


    {{-- ================= PASSWORD TOGGLE ================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const password = document.getElementById('password');
            const toggle = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            toggle.addEventListener('click', function() {

                const isHidden = password.type === 'password';

                password.type = isHidden ? 'text' : 'password';

                eyeIcon.classList.toggle('hidden', isHidden);
                eyeOffIcon.classList.toggle('hidden', !isHidden);

                toggle.setAttribute(
                    'aria-label',
                    isHidden ?
                    'Masquer le mot de passe' :
                    'Afficher le mot de passe'
                );

                toggle.setAttribute(
                    'aria-pressed',
                    String(isHidden)
                );

            });

        });
    </script>

</x-app>