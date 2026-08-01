@props(['car' => [], 'favorite' => false])
<div
    class="w-full min-w-[200px] h-full flex flex-col rounded-xl border border-slate-200 bg-white shadow-sm hover:shadow-lg hover:border-accent-500 hover:-translate-y-1 transition-all duration-300 cursor-pointer overflow-hidden">
    {{-- image --}}
    <div class="relative overflow-hidden aspect-[4/3] w-full bg-slate-100">
        <a href="{{ route('car.show', $car) }}">
            <img src="{{ $car->primaryImage ? asset('/storage/' . $car->primaryImage->image_path) : asset('/assets/images/car2.webp') }}"
                alt="{{ $car->model->name }} cars" srcset=""
                class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        </a>
        {{-- favorite --}}
        @auth
            @if (auth()->user()->hasVerifiedEmail())
                <button type="button" onclick="toggleFavourite(event, {{ $car->id }}, this)"
                    class="absolute top-3 right-3 bg-white/90 backdrop-blur rounded-full p-2 shadow-sm {{ $favorite && 'opacity-70' }} hover:opacity-100 hover:scale-110 transition-all duration-200">
                    <svg data-lucide="heart"
                        class="w-4 h-4 favourite-heart {{ $favorite ? 'fill-accent-500 text-accent-500' : 'text-slate-500' }}"></svg>
                </button>
            @else
                <button type="button"
                    onclick="event.preventDefault(); event.stopPropagation(); openVerifyEmailModal('verify-email-modal');"
                    class="absolute top-3 right-3 bg-white/90 backdrop-blur rounded-full p-2 shadow-sm hover:opacity-100 hover:scale-110 transition-all duration-200">
                    <svg data-lucide="heart" class="w-4 h-4 text-slate-500"></svg>
                </button>
            @endif
        @else
            <button type="button" onclick="event.preventDefault(); event.stopPropagation(); openLoginRequiredModal();"
                class="absolute top-3 right-3 bg-white/90 backdrop-blur rounded-full p-2 shadow-sm hover:opacity-100 hover:scale-110 transition-all duration-200">
                <svg data-lucide="heart" class="w-4 h-4 text-slate-500"></svg>
            </button>
        @endauth
    </div>
    {{-- details --}}
    <div class="p-4 space-y-1.5 flex justify-between flex-col">
        {{-- city --}}
        <div class="flex items-center gap-1 text-slate-500">
            <svg data-lucide="map-pin" class="w-3.5 h-3.5"></svg>
            <p class="text-sm">{{ $car->city->name }}</p>
        </div>
        {{-- name --}}
        <h1 class="font-display text-sm font-medium text-slate-600">{{ $car->year }} - {{ $car->maker->name }}
            {{ $car->model->name }}</h1>
        <p class="font-display font-bold text-2xl text-accent-700">${{ $car->price }}</p>
        <div class="flex flex-wrap gap-2">
            <div class="w-full border-t border-slate-100 my-1"></div>
            <span class="bg-main-100 text-main-700 py-1 px-3 text-xs font-medium rounded-full">
                {{ $car->carType->name }}
            </span>
            <span class="bg-slate-100 text-slate-600 py-1 px-3 text-xs font-medium rounded-full">
                {{ $car->fuelType->name }}
            </span>
        </div>
    </div>
</div>