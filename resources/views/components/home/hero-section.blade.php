<section class="flex flex-col sm:flex-row sm:justify-between min-h-[75vh] bg-white relative overflow-hidden py-10 sm:py-0">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_60%_50%_at_65%_50%,theme(colors.main.100),transparent_70%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_25%_35%_at_75%_55%,theme(colors.accent.200),transparent_70%)] opacity-60"></div>

    <div class="max-w-screen-2xl mx-auto flex items-center flex-col sm:flex-row w-full relative z-10">
        {{-- title --}}
        <div class="flex-1 flex flex-col justify-center p-8 space-y-5 text-center sm:text-left">
            <span class="hero-fade-in [animation-delay:0ms] inline-flex w-fit mx-auto sm:mx-0 items-center gap-2 bg-main-900 text-accent-300 text-xs font-semibold tracking-wide uppercase px-3 py-1.5 rounded-full shadow-sm">
                Jhan's Car Exchange Marketplace
            </span>
            <h1 class="hero-fade-in [animation-delay:150ms] font-display text-4xl sm:text-5xl font-extrabold text-slate-900 leading-tight">
                Find your next ride,<br class="hidden sm:block"> <span class="text-main-600">without the hassle</span>
            </h1>
            <p class="hero-fade-in [animation-delay:300ms] text-slate-600 text-lg max-w-md mx-auto sm:mx-0">Get the best deals on cars, from sedans to SUVs. Buy or sell with confidence.</p>
            <div class="hero-fade-in [animation-delay:450ms] max-w-sm flex flex-wrap gap-4 justify-center sm:justify-start">
                <a href="{{route('car.create')}}" class="w-full sm:w-auto">
                    <x-button title="Sell Car" customClass="flex items-center justify-center w-full py-3 px-6 text-sm gap-2 tracking-wide font-semibold text-white bg-accent-600 hover:bg-accent-700 border-2 border-accent-600 hover:border-accent-700 rounded-lg shadow-sm shadow-accent-600/30 transition-all duration-200 hover:scale-105 focus:outline-none" >
                        <x-slot:leftIcon>
                            <svg data-lucide="badge-dollar-sign" class="w-4 h-4"></svg>
                        </x-slot:leftIcon>
                    </x-button>
                </a>
                <a href="{{route('car.search')}}" class="w-full sm:w-auto">
                    <x-button title="Buy Car"
                    customClass="flex items-center justify-center w-full py-3 px-6 text-sm gap-2 tracking-wide font-semibold text-main-800 bg-white border-2 border-main-400 hover:border-main-600 hover:bg-main-50 rounded-lg shadow-sm transition-all duration-200 hover:scale-105 focus:outline-none" >
                    <x-slot:leftIcon>
                        <svg data-lucide="search" class="w-4 h-4"></svg>
                    </x-slot:leftIcon>
                </x-button>
            </a>
            </div>
        </div>
        {{-- image --}}
        <div id="hero-car-wrapper" class="hero-fade-in-image flex-[1.3] flex items-center justify-center p-4 sm:p-2 relative" style="perspective: 1000px;">
            <div class="hero-car-float relative z-10">
                <img id="hero-car-image" class="max-w-full w-full sm:scale-125 drop-shadow-2xl transition-transform duration-300 ease-out" src="{{ asset('/assets/images/car.png') }}" alt="cars">
            </div>
            <div class="hero-car-shadow absolute bottom-4 sm:bottom-8 left-1/2 -translate-x-1/2 w-2/3 h-8 bg-black/25 rounded-full blur-xl"></div>
        </div>
    </div>
</section>