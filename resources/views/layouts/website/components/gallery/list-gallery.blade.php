<section class="gallery" id="gallery">
    <div class="lg:mx-[90px] px-4">
        <div class="text-center mt-10 mb-10">
            <h1 class="text-[36px] md:text-[56px] text-[#002469]">Gallery Kami</h1>
            <p class="text-[16px] md:text-[20px] text-[#575757]">Hasil dari karya wuwung kami...</p>
        </div>
        <div class="mt-6 flex justify-center">
            <div class="grid grid-cols-2 max-w-[1100px] gap-10">
                @if ($galleries->isEmpty())
                    @foreach (range(1, 6) as $i)
                        <div
                            class="bg-gray-300 rounded-lg p-4 shadow-md animate-pulse 
                           w-full sm:w-[300px] md:w-[350px] lg:w-[400px] xl:w-[548px] h-[300px]">
                        </div>
                    @endforeach
                @else
                    @foreach ($galleries as $gallery)
                        <div>
                            <img src="{{ $gallery->image ?? asset('assets/website/img/gallery/image.png') }}"
                                class="w-full max-w-[548px] h-auto object-cover rounded-lg"
                                alt="{{ $gallery->image ? basename($gallery->image) : 'Default Image' }}">
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section>
