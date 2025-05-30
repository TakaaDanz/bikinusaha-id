@php
    $latestGallery = $galleries->first();
    $remainingGalleries = $galleries->slice(1, 4);
@endphp

<section class="gallery mt-30" id="gallery">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mx-4 md:mx-[90px] p-2 md:p-4">
        <div class="md:col-span-1 flex flex-col h-full">
            @if ($latestGallery)
                <img src="{{ asset($latestGallery->image) }}"
                    class="w-full h-[300px] md:h-[600px] object-cover rounded-lg shadow-md"
                    alt="{{ $latestGallery->title ?? 'gallery.png' }}">
            @else
                <div
                    class="bg-[#bebebe] w-full h-[300px] md:h-[600px] object-cover rounded-lg shadow-md relative animate-pulse">
                </div>
            @endif
        </div>

        <div class="md:col-span-2 grid grid-cols-2 gap-4">
            @if ($remainingGalleries)
                @foreach ($remainingGalleries as $gallery)
                    <img src="{{ asset($gallery->image) }}"
                        class="w-full h-[140px] md:h-[290px] object-cover rounded-lg shadow-md"
                        alt="{{ $gallery->title ?? 'gallery.png' }}">
                @endforeach
            @else
                @foreach (range(1, 4) as $i)
                    <div
                        class="bg-[#bebebe] w-full h-[140px] md:h-[290px] object-cover rounded-lg shadow-md relative animate-pulse">
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>
