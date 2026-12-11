<x-app>

    <section class="relative overflow-hidden pt-28 pb-20 sm:pt-32 sm:pb-24">

        {{-- ================= BACKGROUND ================= --}}

        <svg class="pointer-events-none absolute inset-x-0 top-0 h-[450px] w-full"
            aria-hidden="true">

            <defs>
                <pattern id="contact-zellige"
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
                fill="url(#contact-zellige)" />

        </svg>

        <div class="pointer-events-none absolute inset-x-0 top-0
                    h-[450px] bg-linear-to-b from-sand/20 to-sand">
        </div>


        <div class="relative mx-auto max-w-[1200px] px-5 md:px-12">

            {{-- ================= PAGE HEADER ================= --}}

            <div class="mx-auto mb-12 max-w-2xl text-center sm:mb-16">

                <span class="inline-flex items-center gap-2 rounded-full
                             bg-cream px-4 py-2 text-sm font-bold text-bronze">

                    <svg class="size-4" fill="none"
                        stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M21 11.5a8.38 8.38 0 0 1-.9 3.8
                               8.5 8.5 0 0 1-7.6 4.7
                               8.38 8.38 0 0 1-3.8-.9L3 21
                               l1.9-5.7a8.38 8.38 0 0 1-.9-3.8
                               8.5 8.5 0 0 1 4.7-7.6
                               8.38 8.38 0 0 1 3.8-.9h.5
                               a8.48 8.48 0 0 1 8 8v.5Z" />

                    </svg>

                    Nous sommes à votre écoute

                </span>

                <h1 class="mt-5 text-4xl font-extrabold leading-tight
                           tracking-tight text-ink sm:text-5xl
                           lg:text-[56px]">

                    Parlons de votre
                    <span class="text-clay">expérience.</span>

                </h1>

                <p class="mx-auto mt-5 max-w-xl text-base
                          leading-relaxed text-ink-soft sm:text-lg">

                    Une question, une suggestion ou un problème ?
                    Contactez-nous pour toute demande concernant
                    BusTrack Marrakech.

                </p>

            </div>


            {{-- ================= CONTACT GRID ================= --}}

            <div class="grid items-start gap-8
                        lg:grid-cols-[.85fr_1.15fr] lg:gap-12">

                {{-- ================= CONTACT INFO ================= --}}

                <div class="space-y-5">

                    <div class="mb-6">

                        <h2 class="text-2xl font-extrabold text-ink
                                   sm:text-3xl">

                            Restons en contact

                        </h2>

                        <p class="mt-2 leading-relaxed text-ink-soft">

                            Choisissez le moyen de communication
                            qui vous convient le mieux.

                        </p>

                    </div>


                    {{-- Téléphone --}}

                    <a href="tel:+212777527159"
                        class="group flex items-center gap-4 rounded-3xl
                               border border-line/60 bg-white p-5
                               shadow-[0_8px_24px_rgba(59,36,24,.06)]
                               transition-all duration-300
                               hover:-translate-y-1 hover:border-clay/30
                               hover:shadow-[0_12px_28px_rgba(59,36,24,.10)]">

                        <div class="flex size-14 shrink-0 items-center
                                    justify-center rounded-2xl bg-cream
                                    text-clay transition-colors
                                    group-hover:bg-clay
                                    group-hover:text-white">

                            <svg class="size-6" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2
                                       19.79 19.79 0 0 1-8.63-3.07
                                       19.5 19.5 0 0 1-6-6
                                       19.79 19.79 0 0 1-3.07-8.67
                                       A2 2 0 0 1 4.11 2h3
                                       a2 2 0 0 1 2 1.72
                                       c.12.96.35 1.9.69 2.81
                                       a2 2 0 0 1-.45 2.11L8.09 9.91
                                       a16 16 0 0 0 6 6l1.27-1.27
                                       a2 2 0 0 1 2.11-.45
                                       c.91.34 1.85.57 2.81.69
                                       A2 2 0 0 1 22 16.92z" />

                            </svg>

                        </div>

                        <div class="min-w-0 flex-1">

                            <h3 class="text-lg font-extrabold text-ink">
                                Téléphone
                            </h3>

                            <p class="mt-1 text-sm font-medium
                                      text-ink-soft sm:text-base">

                                +212 777 527 159

                            </p>

                        </div>

                        <svg class="size-5 shrink-0 text-ink-soft/60
                                    transition group-hover:text-clay"
                            fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M7 17 17 7M7 7h10v10" />

                        </svg>

                    </a>


                    {{-- WhatsApp --}}

                    <a href="https://wa.me/212777527159"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-center gap-4 rounded-3xl
                               border border-line/60 bg-white p-5
                               shadow-[0_8px_24px_rgba(59,36,24,.06)]
                               transition-all duration-300
                               hover:-translate-y-1 hover:border-palm/30
                               hover:shadow-[0_12px_28px_rgba(59,36,24,.10)]">

                        <div class="flex size-14 shrink-0 items-center
                                    justify-center rounded-2xl bg-palm/10
                                    text-palm transition-colors
                                    group-hover:bg-palm
                                    group-hover:text-white">

                            <svg class="size-7"
                                fill="currentColor"
                                viewBox="0 0 24 24">

                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967
                                    -.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164
                                    -.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475
                                    -.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606
                                    .134-.133.297-.347.446-.52.149-.174.198-.298.298-.497
                                    .099-.198.05-.371-.025-.52-.075-.149-.669-1.611-.916-2.206
                                    -.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01
                                    -.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479
                                    0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487
                                    .709.306 1.262.489 1.693.625.712.227 1.36.195 1.871.118
                                    .571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289
                                    .173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785
                                    h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982
                                    .998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.248
                                    c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03
                                    6.988 2.898a9.825 9.825 0 0 1 2.893 6.994
                                    c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297
                                    A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892
                                    c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654
                                    a11.882 11.882 0 0 0 5.683 1.448h.005
                                    c6.554 0 11.89-5.335 11.893-11.893
                                    a11.821 11.821 0 0 0-3.48-8.413" />

                            </svg>

                        </div>

                        <div class="min-w-0 flex-1">

                            <h3 class="text-lg font-extrabold text-ink">
                                WhatsApp
                            </h3>

                            <p class="mt-1 text-sm font-medium
                                      text-ink-soft sm:text-base">

                                Envoyer un message

                            </p>

                        </div>

                        <svg class="size-5 shrink-0 text-ink-soft/60
                                    transition group-hover:text-palm"
                            fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M7 17 17 7M7 7h10v10" />

                        </svg>

                    </a>


                    {{-- Email --}}

                    <a href="mailto:ymofid18@gamil.com"
                        class="group flex items-center gap-4 rounded-3xl
                               border border-line/60 bg-white p-5
                               shadow-[0_8px_24px_rgba(59,36,24,.06)]
                               transition-all duration-300
                               hover:-translate-y-1 hover:border-clay/30
                               hover:shadow-[0_12px_28px_rgba(59,36,24,.10)]">

                        <div class="flex size-14 shrink-0 items-center
                                    justify-center rounded-2xl bg-cream
                                    text-clay transition-colors
                                    group-hover:bg-clay
                                    group-hover:text-white">

                            <svg class="size-6" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <rect x="2" y="4" width="20"
                                    height="16" rx="3" />

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m3 6 9 7 9-7" />

                            </svg>

                        </div>

                        <div class="min-w-0 flex-1">

                            <h3 class="text-lg font-extrabold text-ink">
                                Email
                            </h3>

                            <p class="mt-1 break-all text-sm font-medium
                                      text-ink-soft sm:text-base">

                                ymofid18@gamil.com

                            </p>

                        </div>

                        <svg class="size-5 shrink-0 text-ink-soft/60
                                    transition group-hover:text-clay"
                            fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M7 17 17 7M7 7h10v10" />

                        </svg>

                    </a>


                    {{-- Feedback banner --}}

                    <div class="relative isolate overflow-hidden
                                rounded-3xl bg-night p-6 sm:p-7">

                        {{-- Decorative circles --}}

                        <div class="pointer-events-none absolute
                                    -right-12 -top-12 size-44 rounded-full
                                    border border-ochre/15">
                        </div>

                        <div class="pointer-events-none absolute
                                    -right-20 -top-20 size-64 rounded-full
                                    border border-ochre/10">
                        </div>

                        <div class="relative">

                            <div class="mb-4 flex size-12 items-center
                                        justify-center rounded-2xl
                                        bg-white/10 text-ochre">

                                @include('partials.icon-bus', ['size' => 26])

                            </div>

                            <h3 class="text-xl font-extrabold
                                       leading-tight text-white">

                                Ensemble, améliorons vos trajets.

                            </h3>

                            <p class="mt-3 text-sm leading-relaxed
                                      text-night-text">

                                Vos questions et suggestions nous aident
                                à améliorer BusTrack et à rendre vos
                                déplacements à Marrakech plus simples.

                            </p>

                        </div>

                    </div>

                </div>


                {{-- ================= CONTACT FORM ================= --}}

                <div class="rounded-3xl border border-line/60 bg-white
                            p-6 shadow-[0_16px_40px_rgba(59,36,24,.08)]
                            sm:p-8 lg:p-10">

                    {{-- Form Header --}}

                    <div class="mb-8">

                        <div class="mb-5 flex size-14 items-center
                                    justify-center rounded-2xl
                                    bg-cream text-clay">

                            <svg class="size-7" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13" />

                            </svg>

                        </div>

                        <h2 class="text-2xl font-extrabold
                                   text-ink sm:text-3xl">

                            Envoyez-nous un message

                        </h2>

                        <p class="mt-2 text-ink-soft">

                            Remplissez le formulaire ci-dessous
                            pour nous contacter.

                        </p>

                    </div>


                    <form action="{{ route('contact.send') }}"
                        method="POST"
                        class="space-y-6">

                        @csrf

                        {{-- Nom --}}

                        <div>

                            <label for="name"
                                class="mb-2 block text-sm
                                       font-extrabold text-ink">

                                Nom complet
                                <span class="text-clay">*</span>

                            </label>

                            <div class="relative">

                                <svg class="pointer-events-none absolute
                                            left-4 top-1/2 size-5
                                            -translate-y-1/2 text-ink-soft/60"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24">

                                    <circle cx="12" cy="8" r="4" />

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4 21v-2a7 7 0 0 1 7-7h2
                                           a7 7 0 0 1 7 7v2" />

                                </svg>

                                <input type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name') }}"
                                    placeholder="Votre nom complet"
                                    autocomplete="name"
                                    required
                                    @error('name')
                                    aria-invalid="true"
                                    aria-describedby="name-error"
                                    @enderror
                                    class="w-full rounded-2xl border
                                           bg-sand/30 py-4 pl-12 pr-4
                                           text-base font-semibold text-ink
                                           outline-none transition-all
                                           placeholder:font-medium
                                           placeholder:text-ink-soft/50
                                           focus:border-clay focus:bg-white
                                           focus:ring-4 focus:ring-clay/10
                                           @error('name')
                                               border-red-500
                                           @else
                                               border-line
                                           @enderror">

                            </div>

                            @error('name')
                            <p id="name-error"
                                class="mt-2 text-sm font-semibold text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Email --}}

                        <div>

                            <label for="email"
                                class="mb-2 block text-sm
                                       font-extrabold text-ink">

                                Adresse email
                                <span class="text-clay">*</span>

                            </label>

                            <div class="relative">

                                <svg class="pointer-events-none absolute
                                            left-4 top-1/2 size-5
                                            -translate-y-1/2 text-ink-soft/60"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24">

                                    <rect x="2" y="4" width="20"
                                        height="16" rx="3" />

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m3 6 9 7 9-7" />

                                </svg>

                                <input type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    placeholder="exemple@email.com"
                                    autocomplete="email"
                                    required
                                    @error('email')
                                    aria-invalid="true"
                                    aria-describedby="email-error"
                                    @enderror
                                    class="w-full rounded-2xl border
                                           bg-sand/30 py-4 pl-12 pr-4
                                           text-base font-semibold text-ink
                                           outline-none transition-all
                                           placeholder:font-medium
                                           placeholder:text-ink-soft/50
                                           focus:border-clay focus:bg-white
                                           focus:ring-4 focus:ring-clay/10
                                           @error('email')
                                               border-red-500
                                           @else
                                               border-line
                                           @enderror">

                            </div>

                            @error('email')
                            <p id="email-error"
                                class="mt-2 text-sm font-semibold text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Message --}}

                        <div>

                            <label for="message"
                                class="mb-2 block text-sm
                                       font-extrabold text-ink">

                                Votre message
                                <span class="text-clay">*</span>

                            </label>

                            <textarea name="message"
                                id="message"
                                rows="5"
                                placeholder="Comment pouvons-nous vous aider ?"
                                required
                                @error('message')
                                aria-invalid="true"
                                aria-describedby="message-error"
                                @enderror
                                class="block min-h-[140px] w-full
                                       resize-y rounded-2xl border
                                       bg-sand/30 px-4 py-4
                                       text-base font-semibold text-ink
                                       outline-none transition-all
                                       placeholder:font-medium
                                       placeholder:text-ink-soft/50
                                       focus:border-clay focus:bg-white
                                       focus:ring-4 focus:ring-clay/10
                                       @error('message')
                                           border-red-500
                                       @else
                                           border-line
                                       @enderror">{{ old('message') }}</textarea>

                            @error('message')
                            <p id="message-error"
                                class="mt-2 text-sm font-semibold text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Submit button --}}

                        <button type="submit"
                            class="group flex w-full items-center
                                   justify-center gap-3 rounded-2xl
                                   bg-clay px-6 py-4 text-base
                                   font-extrabold text-white
                                   shadow-lg shadow-clay/15
                                   transition-all duration-200
                                   hover:bg-clay-dark
                                   active:scale-[.98]">

                            Envoyer le message

                            <svg class="size-5 transition-transform
                                        group-hover:-translate-y-0.5
                                        group-hover:translate-x-0.5"
                                fill="none" stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13" />

                            </svg>

                        </button>

                        <p class="text-center text-xs
                                  font-medium text-ink-soft">

                            Les champs marqués d'un
                            <span class="font-bold text-clay">*</span>
                            sont obligatoires.

                        </p>

                    </form>

                </div>

            </div>

        </div>

    </section>

</x-app>