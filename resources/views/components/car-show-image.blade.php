@props(['primaryImage' => '', 'images' => [], 'imageTitle' => ''])
<div class="flex flex-col md:flex-row gap-2  md:max-h-[500px] lg:max-h-[600px] h-full w-full ">
    {{-- primary image --}}
    <div class="rounded-lg w-full aspect-[4/3] overflow-hidden bg-slate-100 border border-slate-200 shadow-sm hover:shadow-xl hover:scale-105 duration-500">
        <img id="primaryImage" class="w-full h-full object-contain rounded-lg" src="{{ $primaryImage ? asset('/storage/'.$primaryImage) : asset('/assets/images/car2.webp') }}" alt="{{ $imageTitle }}">
    </div>
    {{-- images --}}
    <div class="flex flex-row md:flex-col gap-1 w-full md:max-w-[200px] overflow-y-auto ">
        @foreach ($images as $image)
        <div id="images" class="rounded-lg w-24 md:w-44 aspect-square cursor-pointer border border-slate-200 shadow-sm overflow-hidden shrink-0">
            <img class="w-full h-full object-cover rounded-lg hover:scale-90 duration-500 ease-in-out"
                src="{{ asset('/storage/'.$image->image_path) }}" alt="{{ $imageTitle }}">
        </div>
        @endforeach
    </div>
</div>
<script>
    const primaryImage = document.getElementById('primaryImage');
    const images = document.querySelectorAll('#images img');

    for(i=0;i<images.length;i++){
        images[i].addEventListener('click', (e) => {
            primaryImage.src = e.target.src;
        })
    }
</script>