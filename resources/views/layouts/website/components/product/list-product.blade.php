<section class="start-product mt-10 px-5 sm:px-10 lg:px-[90px]" id="start-product">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="wuwung-products">
        {{-- @if ($products->where('category', 'Wuwung')->isEmpty())
            @foreach (range(1, 6) as $i)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md animate-pulse">
                    <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse"></div>
                    <div
                        class="absolute right-3 sm:right-7 top-3 sm:top-7 bg-gray-300 w-[120px] sm:w-[131px] h-5 sm:h-6 rounded-[5px]">
                    </div>
                    <div class="h-5 sm:h-6 bg-gray-300 rounded mt-4 w-3/4"></div>
                    <div class="h-10 sm:h-12 bg-gray-300 rounded mt-4 w-full"></div>
                </div>
            @endforeach
        @else
            @foreach ($products->where('category', 'Wuwung') as $product)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md">
                    @if (!empty($product_detail->image[0]))
                        <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                            class="w-full h-[250px] sm:h-[280px] md:h-[300px] rounded-[5px] object-cover"
                            alt="">
                    @else
                        <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse"></div>
                    @endif
                    <h2 class="text-base sm:text-lg font-semibold py-3 sm:py-4">
                        {{ isset($product->name) ? $product->name : '-' }}
                    </h2>
                    <a href="{{ route('product.detail.index', isset($product->id) ? $product->id : '-') }}"
                        class="cursor-pointer">
                        <button
                            class="btn bg-[#193976] w-full p-3 sm:p-4 text-white rounded-[11px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer"
                            type="button">
                            Lihat Detail
                        </button>
                    </a>
                </div>
            @endforeach
        @endif --}}
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="besi-products">
        {{-- @if ($products->where('category', 'Besi')->isEmpty())
            @foreach (range(1, 6) as $i)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md animate-pulse">
                    <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse"></div>
                    <div
                        class="absolute right-3 sm:right-7 top-3 sm:top-7 bg-gray-300 w-[120px] sm:w-[131px] h-5 sm:h-6 rounded-[5px]">
                    </div>
                    <div class="h-5 sm:h-6 bg-gray-300 rounded mt-4 w-3/4"></div>
                    <div class="h-10 sm:h-12 bg-gray-300 rounded mt-4 w-full"></div>
                </div>
            @endforeach
        @else
            @foreach ($products->where('category', 'Besi') as $product)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md">
                    @if (!empty($product_detail->image[0]))
                        <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                            class="w-full h-[250px] sm:h-[280px] md:h-[300px] rounded-[5px] object-cover"
                            alt="">
                    @else
                        <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse"></div>
                    @endif
                    <h2 class="text-base sm:text-lg font-semibold py-3 sm:py-4">
                        {{ isset($product->name) ? $product->name : '-' }}
                    </h2>
                    <a href="{{ route('product.detail.index', isset($product->id) ? $product->id : '-') }}"
                        class="cursor-pointer">
                        <button
                            class="btn bg-[#193976] w-full p-3 sm:p-4 text-white rounded-[11px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer"
                            type="button">
                            Lihat Detail
                        </button>
                    </a>
                </div>
            @endforeach
        @endif --}}
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="pvc-wpc-products">
        {{-- @if ($products->where('category', 'PVC & WPC')->isEmpty())
            @foreach (range(1, 6) as $i)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md animate-pulse">
                    <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse"></div>
                    <div
                        class="absolute right-3 sm:right-7 top-3 sm:top-7 bg-gray-300 w-[120px] sm:w-[131px] h-5 sm:h-6 rounded-[5px]">
                    </div>
                    <div class="h-5 sm:h-6 bg-gray-300 rounded mt-4 w-3/4"></div>
                    <div class="h-10 sm:h-12 bg-gray-300 rounded mt-4 w-full"></div>
                </div>
            @endforeach
        @else
            @foreach ($products->where('category', 'PVC & WPC') as $product)
                <div class="bg-[#F8F8F8] rounded-[10px] p-4 relative shadow-md">
                    @if (!empty($product_detail->image[0]))
                        <img src="{{ isset($product->image[0]) ? $product->image[0]->image : asset('data/product/cover-image.png') }}"
                            class="w-full h-[250px] sm:h-[280px] md:h-[300px] rounded-[5px] object-cover"
                            alt="product.png">
                    @else
                        <div class="w-full h-[250px] sm:h-[280px] md:h-[300px] bg-gray-300 rounded-[5px] animate-pulse"></div>
                    @endif
                    <h2 class="text-base sm:text-lg font-semibold py-3 sm:py-4">
                        {{ isset($product->name) ? $product->name : '-' }}
                    </h2>
                    <a href="{{ route('product.detail.index', isset($product->id) ? $product->id : '-') }}"
                        class="cursor-pointer">
                        <button
                            class="btn bg-[#193976] w-full p-3 sm:p-4 text-white rounded-[11px] text-[12px] sm:text-[14px] font-bold shadow-lg cursor-pointer"
                            type="button">
                            Lihat Detail
                        </button>
                    </a>
                </div>
            @endforeach
        @endif --}}
    </div>

    <div id="pagination" class="flex justify-center mt-6 gap-3">
        <!-- Pagination akan dirender di sini -->
    </div>
</section>
