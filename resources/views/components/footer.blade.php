<footer id="contact" class="bg-night text-night-text">
    <div class="max-w-[1200px] mx-auto px-5 md:px-12 pt-16 pb-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr] pb-10 border-b border-night-text/20">

            <!-- Logo & App Name -->
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-3 font-extrabold text-[22px] text-white mb-4">
                    <span class="w-10 h-10 rounded-xl bg-clay text-white flex items-center justify-center">
                        @include('partials.icon-bus', ['size' => 22])
                    </span>
                    BusTrack Marrakech
                </a>
                <p class="text-[15px] leading-relaxed max-w-xs">
                    Le suivi des bus de Marrakech en temps réel, simple et gratuit pour tous les voyageurs.
                </p>
            </div>

            <div>
                <h3 class="font-extrabold text-ochre mb-4">Navigation</h3>
                <ul class="flex flex-col gap-2.5 text-[15px]">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Accueil</a></li>
                    <li><a href="{{ route('home') }}#start" class="hover:text-white transition-colors">Itinéraire</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Tarifs</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-extrabold text-ochre mb-4">Aide</h3>
                <ul class="flex flex-col gap-2.5 text-[15px]">
                    <li><a href="#" class="hover:text-white transition-colors">Questions fréquentes</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Mentions légales</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-extrabold text-ochre mb-4">Contact</h3>
                <ul class="flex flex-col gap-2.5 text-[15px]">
                    <li>contact@bustrack.ma</li>
                    <li>Marrakech, Maroc</li>
                </ul>
            </div>
        </div>

        <p class="pt-6 text-sm">
            &copy; {{ date('Y') }} BusTrack Marrakech. Tous droits réservés.
        </p>
    </div>
</footer>