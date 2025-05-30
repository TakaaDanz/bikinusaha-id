<section class="start-product mt-10" id="start-product">
    <div class="mb-5">
        <div class="grid grid-cols-1 lg:mx-[90px] mx-4">
            <h class="font-bold text-[24px] sm:text-[28px] md:text-[32px] lg:text-[40px] text-[#193976]">Rekomendasi Produk</h>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 lg:mx-[90px] mx-4"
            id="wuwung-products">
            {{-- @if ($products->where('category', 'Wuwung')->isEmpty())
                @foreach (range(1, 8) as $i)
                    <div class="bg-[#F8F8F8] product-card-data rounded-[10px] p-4 relative shadow-md animate-pulse">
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
                @foreach ($products->where('category', 'Wuwung') as $product)
                    <div class="bg-[#F8F8F8] product-card-data rounded-[10px] p-2 md:p-4 relative">
                        @if (isset($product->image) && count($product->image) > 0)
                            <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                                class="w-full h-[200px] sm:h-[250px] md:h-[300px] rounded-[5px] object-cover"
                                alt="product.png">
                        @else
                            <div
                                class="w-full h-[200px] sm:h-[250px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                            </div>
                        @endif
                        <h2 class="text-sm sm:text-lg font-semibold mt-2">
                            {{ isset($product->name) ? $product->name : '-' }}
                        </h2>
                        <div class="flex items-center gap-3 py-2">
                            <h3 class="text-sm sm:text-base">Warna:</h3>

                            @if (!empty($product->color))
                                @foreach ($product->color->take(5) as $colors)
                                    <div style="background-color: {{ isset($colors->color) ? $colors->color : '#FFF' }}"
                                        class="w-[20px] sm:w-[25px] h-[20px] sm:h-[25px] rounded-full border-[1px] border-[#AEAEAE]">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <a class="cursor-pointer" href="{{ route('product.detail.index', $product->id) }}">
                            <button
                                class="btn bg-[#193976] w-full p-3 sm:p-4 text-white rounded-[10px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer"
                                type="button">Lihat Detail</button>
                        </a>
                    </div>
                @endforeach
            @endif --}}
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 lg:mx-[90px] mx-4"
            id="besi-products">
            {{-- @if ($products->where('category', 'Besi')->isEmpty())
                @foreach (range(1, 8) as $i)
                    <div class="bg-[#F8F8F8] product-card-data rounded-[10px] p-4 relative shadow-md animate-pulse">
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
                @foreach ($products->where('category', 'Besi') as $product)
                    <div class="bg-[#F8F8F8] product-card-data rounded-[10px] p-2
                md:p-4 relative">
                        @if (isset($product->image) && count($product->image) > 0)
                            <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                                class="w-full h-[200px] sm:h-[250px] md:h-[300px] rounded-[5px] object-cover"
                                alt="product.png">
                        @else
                            <div
                                class="w-full h-[200px] sm:h-[250px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                            </div>
                        @endif
                        <h2 class="text-sm sm:text-lg font-semibold mt-2">
                            {{ isset($product->name) ? $product->name : '-' }}
                        </h2>
                        <div class="flex items-center gap-3 py-2">
                            <h3 class="text-sm sm:text-base">Warna:</h3>

                            @if (!empty($product->color))
                                @foreach ($product->color->take(5) as $colors)
                                    <div style="background-color: {{ isset($colors->color) ? $colors->color : '#FFF' }}"
                                        class="w-[20px] sm:w-[25px] h-[20px] sm:h-[25px] rounded-full border-[1px] border-[#AEAEAE]">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <a class="cursor-pointer" href="{{ route('product.detail.index', $product->id) }}">
                            <button
                                class="btn bg-[#193976] w-full p-3 sm:p-4 text-white rounded-[10px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer"
                                type="button">Lihat Detail</button>
                        </a>
                    </div>
                @endforeach
            @endif --}}
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 lg:mx-[90px] mx-4"
            id="pvc-wpc-products">
            {{-- @if ($products->where('category', 'Besi')->isEmpty())
                @foreach (range(1, 8) as $i)
                    <div class="bg-[#F8F8F8] product-card-data rounded-[10px] p-4 relative shadow-md animate-pulse">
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
                @foreach ($products->where('category', 'PVC & WPC') as $product)
                    <div class="bg-[#F8F8F8] product-card-data rounded-[10px] p-2
            md:p-4 relative">
                        @if (isset($product->image) && count($product->image) > 0)
                            <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                                class="w-full h-[200px] sm:h-[250px] md:h-[300px] rounded-[5px] object-cover"
                                alt="product.png">
                        @else
                            <div
                                class="w-full h-[200px] sm:h-[250px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse">
                            </div>
                        @endif
                        <h2 class="text-sm sm:text-lg font-semibold mt-2">
                            {{ isset($product->name) ? $product->name : '-' }}
                        </h2>
                        <div class="flex items-center gap-3 py-2">
                            <h3 class="text-sm sm:text-base">Warna:</h3>

                            @if (!empty($product->color))
                                @foreach ($product->color->take(5) as $colors)
                                    <div style="background-color: {{ isset($colors->color) ? $colors->color : '#FFF' }}"
                                        class="w-[20px] sm:w-[25px] h-[20px] sm:h-[25px] rounded-full border-[1px] border-[#AEAEAE]">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <a class="cursor-pointer" href="{{ route('product.detail.index', $product->id) }}">
                            <button
                                class="btn bg-[#193976] w-full p-3 sm:p-4 text-white rounded-[10px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer"
                                type="button">Lihat Detail</button>
                        </a>
                    </div>
                @endforeach
            @endif --}}
        </div>

    </div>
    <div id="pagination" class="flex justify-center mt-6 gap-3">
        <!-- Pagination akan dirender di sini -->
    </div>
</section>
