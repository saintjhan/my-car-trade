@php
 $myAccountData=['My Cars' => 'car.index', 'My Favourites Cars' => 'car.watchlist'];
@endphp
<nav class="md:flex-wrap bg-white/95 backdrop-blur sticky top-0 z-40 shadow-sm p-4 sm:p-5 border-b-2 border-accent-400/60">
    <div class="max-w-screen-2xl mx-auto flex items-center justify-between">
        <div class="flex items-center flex-shrink-0">
            <a href="/" class="font-semibold text-xl tracking-tight max-w-20 relative group">
                <img src="{{ asset('/assets/images/jce-logo.png') }}" alt="logo" class='w-36 sm:w-40 inline-block transition-transform duration-300 group-hover:scale-105' />
            </a>
        </div>
        <x-layouts.menu :$myAccountData/>
        <x-layouts.mobile-menu :$myAccountData/>
    </div>
</nav>