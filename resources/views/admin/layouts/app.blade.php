<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Administration | BusTrack Marrakech</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Leaflet --}}
    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    {{-- Pusher --}}
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-sand font-sans text-ink antialiased">

    <div class="flex min-h-screen flex-col">

        {{-- ================= NAVBAR ================= --}}

        @include('admin.layouts.nav')


        {{-- ================= PAGE CONTENT ================= --}}

        <main class="min-w-0 flex-1">

            {{-- Error message --}}

            @if(session('error'))

            <div role="alert"
                class="fixed right-4 top-24 z-[1300]
                           flex max-w-[calc(100%-2rem)] items-start
                           gap-3 rounded-2xl border-l-4 border-clay
                           bg-white px-5 py-4 text-ink
                           shadow-xl shadow-ink/10
                           animate-fade-in sm:max-w-sm">

                <svg class="size-6 shrink-0 text-clay"
                    fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">

                    <circle cx="12" cy="12" r="9" />

                    <path stroke-linecap="round"
                        d="M12 8v4m0 4h.01" />

                </svg>

                <div>
                    <p class="font-extrabold text-clay">
                        Une erreur est survenue
                    </p>

                    <p class="mt-1 text-sm font-medium text-ink-soft">
                        {{ session('error') }}
                    </p>
                </div>

            </div>

            @endif


            {{-- Success message --}}

            @if(session('success'))

            <div role="status"
                class="fixed right-4 top-24 z-[1300]
                           flex max-w-[calc(100%-2rem)] items-start
                           gap-3 rounded-2xl border-l-4 border-palm
                           bg-white px-5 py-4 text-ink
                           shadow-xl shadow-ink/10
                           animate-fade-in sm:max-w-sm">

                <svg class="size-6 shrink-0 text-palm"
                    fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">

                    <circle cx="12" cy="12" r="9" />

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m8 12 3 3 5-6" />

                </svg>

                <div>
                    <p class="font-extrabold text-palm">
                        Opération réussie
                    </p>

                    <p class="mt-1 text-sm font-medium text-ink-soft">
                        {{ session('success') }}
                    </p>
                </div>

            </div>

            @endif


            {{ $slot }}

        </main>


        {{-- ================= FOOTER ================= --}}

        @include('admin.layouts.footer')

    </div>

    @stack('scripts')

</body>

</html>