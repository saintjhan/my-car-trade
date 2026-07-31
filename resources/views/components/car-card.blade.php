@props(['car' => [], 'favorite' => false])
<div
    class="w-full min-w-[200px] h-full flex flex-col rounded-xl border border-slate-200 bg-white shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-pointer overflow-hidden">
    {{-- image --}}
    <div class="overflow-hidden aspect-[4/3] w-full bg-slate-100">
        <a href="{{ route('car.show', $car) }}">
            <img src="{{ $car->primaryImage ? asset('/storage/' . $car->primaryImage->image_path) : asset('/assets/images/car2.webp') }}"
                alt="{{ $car->model->name }} cars" srcset=""
                class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        </a>
    </div>
    {{-- details --}}
    <div class="p-4 space-y-2 flex justify-between flex-col">
        {{-- city and favorite --}}
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">{{ $car->city->name }}</p>
            <button
                class="{{ $favorite && 'opacity-70' }} hover:opacity-100 hover:scale-110 transition-all duration-200">
                <svg data-lucide="heart"
                    class="w-5 h-5 {{ $favorite ? 'fill-accent-500 text-accent-500' : 'text-slate-400' }}"></svg>
            </button>
        </div>
        {{-- name --}}
        <h1 class="font-display font-semibold text-slate-900">{{ $car->year }} - {{ $car->maker->name }}
            {{ $car->model->name }}</h1>
        <p class="font-semibold text-lg text-main-700">${{ $car->price }}</p>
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
