<section class="start-product mt-10 px-5 sm:px-10 lg:px-[90px]" id="start-product">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="wuwung-products">
        @if ($products->where('is_recommended', 1)->where('category', 'Wuwung')->isEmpty())
            @foreach (range(1, 6) as $i)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md animate-pulse">
                    <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                    </div>
                    <div
                        class="absolute right-3 sm:right-7 top-3 sm:top-7 bg-gray-300 w-[120px] sm:w-[131px] h-5 sm:h-6 rounded-[5px]">
                    </div>
                    <div class="h-5 sm:h-6 bg-gray-300 rounded mt-4 w-3/4"></div>
                    <div class="h-10 sm:h-12 bg-gray-300 rounded mt-4 w-full"></div>
                </div>
            @endforeach
        @else
            @foreach ($products->where('is_recommended', 1)->where('category', 'Wuwung')->take(9) as $product)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md">
                    @if (isset($product->image) && count($product->image) > 0)
                        <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                            class="w-full h-[250px] sm:h-[280px] md:h-[300px] rounded-[5px] object-cover"
                            alt="product.png">
                    @else
                        <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                        </div>
                    @endif
                    <h2 class="text-base sm:text-lg font-semibold mt-1">
                        {{ isset($product->name) ? $product->name : '-' }}
                    </h2>
                    @if (!empty($product->color) && $product->color->count())
                        <div class="flex items-center gap-3 py-2">
                            <h3 class="text-sm sm:text-base">Warna:</h3>
                            <div class="flex gap-2 flex-wrap">
                                @foreach ($product->color->take(5) as $color)
                                    <div style="background-color: {{ $color->color ?? '#FFF' }};"
                                        class="w-[20px] sm:w-[25px] h-[20px] sm:h-[25px] rounded-full border-[1px] border-[#AEAEAE]">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <a href="{{ route('product.detail.index', isset($product->id) ? $product->id : '-') }}"
                        class="cursor-pointer mt-3">
                        <button
                            class="btn bg-[#FFFFFF] w-full p-3 sm:p-4 text-white rounded-[11px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer mt-3"
                            type="button">
                            Lihat Detail
                        </button>
                    </a>
                </div>
            @endforeach
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="besi-products">
        @if ($products->where('is_recommended', 1)->where('category', 'Besi')->isEmpty())
            @foreach (range(1, 6) as $i)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md animate-pulse">
                    <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                    </div>
                    <div
                        class="absolute right-3 sm:right-7 top-3 sm:top-7 bg-gray-300 w-[120px] sm:w-[131px] h-5 sm:h-6 rounded-[5px]">
                    </div>
                    <div class="h-5 sm:h-6 bg-gray-300 rounded mt-4 w-3/4"></div>
                    <div class="h-10 sm:h-12 bg-gray-300 rounded mt-4 w-full"></div>
                </div>
            @endforeach
        @else
            @foreach ($products->where('is_recommended', 1)->where('category', 'Besi')->take(9) as $product)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md">
                    @if (isset($product->image) && count($product->image) > 0)
                        <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                            class="w-full h-[250px] sm:h-[280px] md:h-[300px] rounded-[5px] object-cover"
                            alt="product.png">
                    @else
                        <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                        </div>
                    @endif
                    <h2 class="text-base sm:text-lg font-semibold mt-1">
                        {{ isset($product->name) ? $product->name : '-' }}
                    </h2>
                    @if (!empty($product->color) && $product->color->count())
                        <div class="flex items-center gap-3 py-2">
                            <h3 class="text-sm sm:text-base">Warna:</h3>
                            <div class="flex gap-2 flex-wrap">
                                @foreach ($product->color->take(5) as $color)
                                    <div style="background-color: {{ $color->color ?? '#FFF' }};"
                                        class="w-[20px] sm:w-[25px] h-[20px] sm:h-[25px] rounded-full border-[1px] border-[#AEAEAE]">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <a href="{{ route('product.detail.index', isset($product->id) ? $product->id : '-') }}"
                        class="cursor-pointer mt-3">
                        <button
                            class="btn bg-[#FFFFFF] w-full p-3 sm:p-4 text-white rounded-[11px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer mt-3"
                            type="button">
                            Lihat Detail
                        </button>
                    </a>
                </div>
            @endforeach
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="pvc-wpc-products">
        @if ($products->where('is_recommended', 1)->where('category', 'PVC & WPC')->isEmpty())
            @foreach (range(1, 6) as $i)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md animate-pulse">
                    <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                    </div>
                    <div
                        class="absolute right-3 sm:right-7 top-3 sm:top-7 bg-gray-300 w-[120px] sm:w-[131px] h-5 sm:h-6 rounded-[5px]">
                    </div>
                    <div class="h-5 sm:h-6 bg-gray-300 rounded mt-4 w-3/4"></div>
                    <div class="h-10 sm:h-12 bg-gray-300 rounded mt-4 w-full"></div>
                </div>
            @endforeach
        @else
            @foreach ($products->where('is_recommended', 1)->where('category', 'PVC & WPC')->take(9) as $product)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md">
                    @if (isset($product->image) && count($product->image) > 0)
                        <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                            class="w-full h-[250px] sm:h-[280px] md:h-[300px] rounded-[5px] object-cover"
                            alt="product.png">
                    @else
                        <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                        </div>
                    @endif
                    <h2 class="text-base sm:text-lg font-semibold mt-1">
                        {{ isset($product->name) ? $product->name : '-' }}
                    </h2>
                    @if (!empty($product->color) && $product->color->count())
                        <div class="flex items-center gap-3 py-2">
                            <h3 class="text-sm sm:text-base">Warna:</h3>
                            <div class="flex gap-2 flex-wrap">
                                @foreach ($product->color->take(5) as $color)
                                    <div style="background-color: {{ $color->color ?? '#FFF' }};"
                                        class="w-[20px] sm:w-[25px] h-[20px] sm:h-[25px] rounded-full border-[1px] border-[#AEAEAE]">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <a href="{{ route('product.detail.index', isset($product->id) ? $product->id : '-') }}"
                        class="cursor-pointer mt-3">
                        <button
                            class="btn bg-[#FFFFFF] w-full p-3 sm:p-4 text-white rounded-[11px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer mt-3"
                            type="button">
                            Lihat Detail
                        </button>
                    </a>
                </div>
            @endforeach
        @endif
    </div>
</section>
