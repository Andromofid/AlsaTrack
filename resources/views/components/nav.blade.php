<nav id="main-nav" data-scrolled="false" class="fixed top-0 inset-x-0 z-[1200]">
    <div class="relative max-w-[1200px] mx-auto px-5 md:px-12 h-20 flex items-center justify-between">

        <!-- Logo & Title -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 font-extrabold text-xl sm:text-[22px] text-ink">
            <span class="w-11 h-11 rounded-[14px] bg-clay text-white flex items-center justify-center shadow-md shadow-clay/30">
                @include('partials.icon-bus', ['size' => 26])
            </span>
            BusTrack Marrakech
        </a>

        <!-- Hamburger Menu -->
        <button data-collapse-toggle="navbar-default" type="button"
            class="inline-flex items-center justify-center w-11 h-11 rounded-xl text-ink md:hidden hover:bg-white/70 focus:outline-none focus:ring-2 focus:ring-clay"
            aria-controls="navbar-default" aria-expanded="false">
            <span class="sr-only">Ouvrir le menu</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Navigation Links -->
        <div class="hidden md:block absolute md:static top-full left-4 right-4 mt-2 md:mt-0 rounded-3xl md:rounded-none bg-white md:bg-transparent p-4 md:p-0 shadow-xl shadow-ink/10 md:shadow-none" id="navbar-default">
            <ul class="flex flex-col md:flex-row md:items-center gap-1 md:gap-10 font-semibold text-base text-ink">
                <li>
                    <a href="{{ route('home') }}"
                        class="block px-4 py-2.5 md:p-0 rounded-xl hover:text-clay transition-colors {{ request()->routeIs('home') ? 'text-clay' : '' }}">Accueil</a>
                </li>
                <li>
                    <a href="{{ route('home') }}#start"
                        class="block px-4 py-2.5 md:p-0 rounded-xl hover:text-clay transition-colors">Itinéraire</a>
                </li>
                <li>
                    <a href="#"
                        class="block px-4 py-2.5 md:p-0 rounded-xl hover:text-clay transition-colors">Tarifs</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                        class="block px-4 py-2.5 md:p-0 rounded-xl hover:text-clay transition-colors {{ request()->routeIs('contact') ? 'text-clay' : '' }}">Contact</a>
                </li>
                <li>
                    <a href="{{ route('home') }}#start"
                        class="mt-1 md:mt-0 flex items-center justify-center gap-2 bg-palm hover:bg-palm-dark text-white font-bold px-7 py-3.5 rounded-full shadow-lg shadow-palm/30 transition-colors">
                        Commencer
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>