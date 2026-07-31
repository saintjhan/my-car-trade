<x-app-layout title="Home Page">
    <x-home.hero-section/>
    <div class="bg-slate-50 px-4 xl:px-12 py-8">
        <div class="max-w-screen-2xl mx-auto ">
            <x-home.search-form/>
            <section class="space-y-2">
                <h2 class="font-display text-2xl sm:text-3xl font-bold py-4 md:py-6 text-slate-900">Latest Added Cars</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    @foreach ($cars as $car )
                        <x-car-card :$car />
                    @endforeach
                </div>
                {{-- pagination --}}
                {{$cars->onEachSide(0)->links('pagination')}}
            </section>
        </div>
    </div>
</x-app-layout>