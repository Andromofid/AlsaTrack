<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BusTrack Marrakech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-sand text-ink antialiased">
    <!-- components/app.blade.php -->
    <div class="min-h-screen flex flex-col bg-sand">
        @include('components.nav')

        <!-- Page Content -->
        <main class="flex-1">
            @if(session('error'))
            <div class="fixed top-24 right-4 sm:right-6 z-[1300] max-w-sm bg-white border-l-4 border-clay text-ink px-5 py-4 rounded-2xl shadow-xl shadow-ink/10 flex items-center gap-3 animate-fade-in" role="alert">
                <svg class="w-6 h-6 text-clay flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z" />
                </svg>
                <span class="font-semibold">{{ __('Erreur :') }} {{ session('error') }}</span>
            </div>
            @endif

            @if(session('success'))
            <div class="fixed top-24 right-4 sm:right-6 z-[1300] max-w-sm bg-white border-l-4 border-palm text-ink px-5 py-4 rounded-2xl shadow-xl shadow-ink/10 flex items-center gap-3 animate-fade-in" role="alert">
                <svg class="w-6 h-6 text-palm flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0a9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold">{{ __('Succès :') }} {{ session('success') }}</span>
            </div>
            @endif

            {{ $slot }}
        </main>

        @include('components.footer')
    </div>

    <script>
        // Navbar: transparent at the top, frosted once the page is scrolled
        document.addEventListener('DOMContentLoaded', function() {
            const nav = document.getElementById('main-nav');
            if (!nav) return;

            const update = () => nav.dataset.scrolled = window.scrollY > 10 ? 'true' : 'false';
            update();
            window.addEventListener('scroll', update, {
                passive: true
            });
        });

        // Bus cards: reveal on scroll (animate only once)
        document.addEventListener("DOMContentLoaded", function() {
            const cards = document.querySelectorAll('.bus-card');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('opacity-0', 'translate-y-6');
                        entry.target.classList.add('opacity-100', 'translate-y-0');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.15
            });

            cards.forEach(card => observer.observe(card));
        });
    </script>
</body>

</html>