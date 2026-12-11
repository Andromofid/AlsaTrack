@php

$adminLinks = [
[
'label' => 'Tableau de bord',
'route' => 'admin.dashboard',
'active' => 'admin.dashboard',
'icon' => 'dashboard',
],
[
'label' => 'Liste des bus',
'route' => 'buses.index',
'active' => 'buses.index',
'icon' => 'bus',
],
[
'label' => 'Ajouter un bus',
'route' => 'buses.create',
'active' => 'buses.create',
'icon' => 'plus',
],
[
'label' => 'Les arrêts',
'route' => 'stops.index',
'active' => 'stops.*',
'icon' => 'location',
],
];

@endphp

<header class="sticky top-0 z-[1200] border-b
               border-white/10 bg-night
               shadow-[0_8px_24px_rgba(43,26,16,.12)]">

    <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
        aria-label="Navigation administration">

        <div class="flex min-h-[76px] items-center
                    justify-between gap-5">

            {{-- ================= BRAND ================= --}}

            <a href="{{ route('admin.dashboard') }}"
                class="group flex shrink-0 items-center gap-3">

                <div class="flex size-11 items-center justify-center
                            rounded-2xl bg-clay text-white
                            transition-colors group-hover:bg-clay-dark">

                    @include('partials.icon-bus', ['size' => 27])

                </div>

                <div>

                    <span class="block text-lg font-extrabold
                                 leading-tight text-white">

                        BusTrack
                        <span class="text-ochre">Marrakech</span>

                    </span>

                    <span class="mt-0.5 block text-[11px]
                                 font-bold tracking-widest
                                 text-night-text/70">

                        ADMINISTRATION

                    </span>

                </div>

            </a>

            {{-- ================= DESKTOP NAVIGATION ================= --}}

            <ul class="hidden items-center gap-1 lg:flex">

                @foreach($adminLinks as $link)

                @php
                $active = request()->routeIs($link['active']);

                if ($link['route'] === 'buses.index') {
                $active = request()->routeIs('buses.*')
                && !request()->routeIs('buses.create');
                }
                @endphp

                <li>

                    <a href="{{ route($link['route']) }}"
                        @if($active) aria-current="page" @endif
                        class="flex items-center gap-2 rounded-xl
                                   px-3 py-3 text-sm font-bold
                                   whitespace-nowrap transition-colors
                                   {{ $active
                                        ? 'bg-clay text-white'
                                        : 'text-night-text hover:bg-white/10 hover:text-white' }}">

                        @switch($link['icon'])

                        @case('dashboard')

                        <svg class="size-[18px]"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <rect x="3" y="3"
                                width="7" height="7" rx="1" />

                            <rect x="14" y="3"
                                width="7" height="7" rx="1" />

                            <rect x="3" y="14"
                                width="7" height="7" rx="1" />

                            <rect x="14" y="14"
                                width="7" height="7" rx="1" />

                        </svg>

                        @break

                        @case('bus')

                        @include('partials.icon-bus', ['size' => 19])

                        @break

                        @case('plus')

                        <svg class="size-[18px]"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <rect x="3" y="3"
                                width="18" height="18" rx="5" />

                            <path stroke-linecap="round"
                                d="M12 8v8M8 12h8" />

                        </svg>

                        @break

                        @case('location')

                        <svg class="size-[18px]"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20 10c0 6-8 12-8 12
                                               S4 16 4 10a8 8 0 1 1 16 0Z" />

                            <circle cx="12" cy="10" r="3" />

                        </svg>

                        @break

                        @endswitch

                        {{ $link['label'] }}

                    </a>

                </li>

                @endforeach

            </ul>

            {{-- ================= DESKTOP ACTIONS ================= --}}

            <div class="hidden shrink-0 items-center gap-3 lg:flex">

                {{-- Public website --}}

                <a href="{{ route('home') }}"
                    title="Voir le site public"
                    aria-label="Voir le site public"
                    class="flex size-10 items-center justify-center
                           rounded-xl border border-white/10
                           text-night-text transition
                           hover:bg-white/10 hover:text-white">

                    <svg class="size-5" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">

                        <circle cx="12" cy="12" r="9" />

                        <path d="M3 12h18M12 3a15 15 0 0 1 0 18
                                 15 15 0 0 1 0-18Z" />

                    </svg>

                </a>

                <div class="h-8 w-px bg-white/10"></div>

                {{-- Logout --}}

                <form action="{{ route('admin.logout') }}"
                    method="POST">

                    @csrf

                    <button type="submit"
                        class="flex items-center gap-2 rounded-xl
                               border border-white/10
                               px-4 py-2.5 text-sm font-bold
                               text-night-text transition
                               hover:border-red-400/30
                               hover:bg-red-500/15 hover:text-red-300">

                        <svg class="size-[18px]"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8" viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M10 17l5-5-5-5m5 5H3
                                   M14 3h5a2 2 0 0 1 2 2v14
                                   a2 2 0 0 1-2 2h-5" />

                        </svg>

                        Déconnexion

                    </button>

                </form>

            </div>

            {{-- ================= MOBILE MENU BUTTON ================= --}}

            <button type="button"
                id="adminMenuToggle"
                aria-controls="adminMobileMenu"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
                class="flex size-11 shrink-0 items-center
                       justify-center rounded-xl
                       border border-white/10 text-white
                       transition hover:bg-white/10 lg:hidden">

                <svg id="adminMenuIcon"
                    class="size-6"
                    fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        d="M4 6h16M4 12h16M4 18h16" />

                </svg>

                <svg id="adminCloseIcon"
                    class="hidden size-6"
                    fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        d="m6 6 12 12M6 18 18 6" />

                </svg>

            </button>

        </div>

        {{-- ================= MOBILE NAVIGATION ================= --}}

        <div id="adminMobileMenu"
            class="hidden max-h-[calc(100dvh-76px)]
                   overflow-y-auto border-t border-white/10
                   pb-5 pt-4 lg:hidden">

            <ul class="space-y-1.5">

                @foreach($adminLinks as $link)

                @php
                $active = request()->routeIs($link['active']);

                if ($link['route'] === 'buses.index') {
                $active = request()->routeIs('buses.*')
                && !request()->routeIs('buses.create');
                }
                @endphp

                <li>

                    <a href="{{ route($link['route']) }}"
                        @if($active) aria-current="page" @endif
                        class="flex items-center justify-between
                                   rounded-xl px-4 py-3.5
                                   text-sm font-bold transition
                                   {{ $active
                                        ? 'bg-clay text-white'
                                        : 'text-night-text hover:bg-white/10' }}">

                        {{ $link['label'] }}

                        <svg class="size-4" fill="none"
                            stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m9 18 6-6-6-6" />

                        </svg>

                    </a>

                </li>

                @endforeach

            </ul>

            <div class="mt-4 space-y-2 border-t
                        border-white/10 pt-4">

                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 rounded-xl
                           px-4 py-3 text-sm font-bold
                           text-night-text hover:bg-white/10">

                    <svg class="size-5" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">

                        <circle cx="12" cy="12" r="9" />

                        <path d="M3 12h18M12 3a15 15 0 0 1 0 18
                                 15 15 0 0 1 0-18Z" />

                    </svg>

                    Voir le site public

                </a>

                <form action="{{ route('admin.logout') }}"
                    method="POST">

                    @csrf

                    <button type="submit"
                        class="flex w-full items-center gap-3
                               rounded-xl border border-red-400/20
                               bg-red-500/10 px-4 py-3
                               text-sm font-bold text-red-300
                               transition hover:bg-red-500/20">

                        <svg class="size-5" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M10 17l5-5-5-5m5 5H3
                                   M14 3h5a2 2 0 0 1 2 2v14
                                   a2 2 0 0 1-2 2h-5" />

                        </svg>

                        Déconnexion

                    </button>

                </form>

            </div>

        </div>

    </nav>

</header>

{{-- ================= MOBILE MENU SCRIPT ================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const toggle = document.getElementById('adminMenuToggle');
        const menu = document.getElementById('adminMobileMenu');
        const menuIcon = document.getElementById('adminMenuIcon');
        const closeIcon = document.getElementById('adminCloseIcon');

        if (!toggle || !menu || !menuIcon || !closeIcon) return;

        function setMenu(open) {

            menu.classList.toggle('hidden', !open);
            menuIcon.classList.toggle('hidden', open);
            closeIcon.classList.toggle('hidden', !open);

            toggle.setAttribute('aria-expanded', String(open));

            toggle.setAttribute(
                'aria-label',
                open ? 'Fermer le menu' : 'Ouvrir le menu'
            );

        }

        toggle.addEventListener('click', function() {

            const isOpen =
                toggle.getAttribute('aria-expanded') === 'true';

            setMenu(!isOpen);

        });

        document.addEventListener('keydown', function(event) {

            if (
                event.key === 'Escape' &&
                toggle.getAttribute('aria-expanded') === 'true'
            ) {
                setMenu(false);
                toggle.focus();
            }

        });

        window.matchMedia('(min-width: 1024px)')
            .addEventListener('change', function(event) {

                if (event.matches) {
                    setMenu(false);
                }

            });

    });
</script>