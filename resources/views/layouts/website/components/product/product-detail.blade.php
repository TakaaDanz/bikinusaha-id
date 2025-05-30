<section class="product-detail" id="product-detail">
    <div class="flex flex-col md:flex-row items-center justify-center mt-10 mx-4 sm:mx-8 md:mx-[90px] gap-6 md:gap-30">
        <div class="w-full md:w-auto">
            @if (!empty($product_detail->image[0]))
                <img id="mainImage"
                    src="{{ isset($product_detail->image[0]->image) ? $product_detail->image[0]->image : asset('assets/website/img/product/detail/product-detail.png') }}"
                    class="w-full md:w-[526px] h-[200px] sm:h-[300px] md:h-[380px] rounded-[10px] object-cover"
                    alt="{{ isset($product_detail->image[0]->image) ? basename($product_detail->image[0]->image) : 'product-detail.png' }}">
            @else
                <div
                    class="w-full md:w-[526px] h-[200px] sm:h-[300px] md:h-[380px] rounded-[10px] object-cover bg-gray-300 animate-pulse">
                </div>
            @endif

            <div>
                @if (!empty($product_detail->image[0]))
                    <div class="w-full md:w-[526px] overflow-x-auto flex gap-3 py-5 flex-nowrap">
                        @foreach ($product_detail->image as $key => $product_image)
                            <div data-index="{{ $key }}"
                                class="thumbnail w-[80px] sm:w-[100px] md:w-[124px] h-[70px] sm:h-[85px] md:h-[102px] rounded-[10px] bg-gray-400 p-0 flex justify-center items-center cursor-pointer shrink-0 relative
                {{ $key == 0 ? 'border-2 border-blue-500' : '' }}">
                                <img src="{{ isset($product_image) ? $product_image->image : asset('assets/website/img/product/detail/product-detail.png') }}"
                                    class="w-full h-full object-cover rounded-[10px]"
                                    alt="{{ isset($product_image->image) ? basename($product_image->image) : 'product-detail.png' }}" />
                                @if ($key == 0)
                                    <div
                                        class="overlay absolute inset-0 bg-black/50 text-center bg-opacity-50 flex justify-center items-center text-white font-semibold text-sm">
                                        Sedang Dilihat
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="w-full md:w-[526px] overflow-x-auto flex gap-3 py-5 flex-nowrap rounded-[10px]">
                        @foreach (range(1, 6) as $i)
                            <div data-index="{{ $i }}"
                                class="thumbnail w-[80px] sm:w-[100px] md:w-[124px] h-[70px] sm:h-[85px] md:h-[102px] rounded-[10px] bg-gray-300 p-0 flex justify-center items-center cursor-pointer shrink-0 relative animate-pulse">
                                <div class="w-full h-full bg-gray-400 rounded-[10px]"></div>
                                @if ($i == 1)
                                    <div
                                        class="overlay absolute inset-0 bg-black/50 rounded-[10px] text-center bg-opacity-50 flex justify-center items-center text-white font-semibold text-sm">
                                        Loading...
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>

        <div class="flex flex-col justify-center w-full md:w-auto">
            <h2 class="text-[24px] sm:text-[32px] md:text-[40px] font-bold text-[#1F1F1F] mb-3 mt-4">
                {{ isset($product_detail) ? $product_detail->name : '-' }}
            </h2>

            <div class="flex flex-col sm:flex-row justify-start items-start sm:items-center gap-3 mb-4">
                <h4 class="font-bold text-[14px] sm:text-[16px]">Tipe Bahan:</h4>
                @if ($product_detail->type)
                    <div class="flex gap-3 justify-start">
                        @foreach ($product_detail->type as $product_type)
                            <div data-value="{{ $product_type->name }}"
                                class="product-type cursor-pointer border-[1px] border-[#B9B9B9] text-[#808080] p-2 sm:p-3 rounded-[5px] w-[80px] sm:w-[100px] h-[30px] sm:h-[40px] flex items-center justify-center text-[10px] sm:text-[12px]">
                                {{ isset($product_type) ? $product_type->name : '-' }}
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Pilihan Warna -->
            <div class="flex flex-col sm:flex-row justify-start items-start sm:items-center gap-3 mb-4">
                <h4 class="font-bold text-[14px] sm:text-[16px]">Pilihan Warna:</h4>
                @if ($product_detail->color)
                    <div class="flex gap-3 justify-start">
                        @foreach ($product_detail->color as $product_color)
                            <div data-value="{{ $product_color->color }}"
                                class="product-color cursor-pointer border-[1px] border-[#B9B9B9] p-2 sm:p-3 rounded-[5px] w-[80px] sm:w-[100px] h-[30px] sm:h-[40px] flex items-center justify-center text-[10px] sm:text-[12px]"
                                style="background-color: {{ isset($product_color) ? $product_color->color : '#FFF' }};">
                            </div>
                        @endforeach
                    </div>
                @else
                @endif
            </div>

            <div class="mb-4">
                <h4 class="font-bold text-[14px] sm:text-[16px]">Deskripsi:</h4>
                <p class="text-[12px] sm:text-[14px] text-[#585858] font-normal mb-5 text-justify">
                    {{ isset($product_detail) ? $product_detail->description : '-' }}
                </p>
            </div>

            <a href="https://wa.me/{{ $whatsapps_cta }}" id="whatsapp-link" class="cursor-pointer">
                <button type="button"
                    class="btn bg-[#00860D] shadow-2xl cursor-pointer text-[12px] sm:text-[14px] flex justify-center gap-3 p-3 sm:p-4 rounded-[11px] text-white font-semibold w-full md:w-[235px]">
                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_169_662)">
                            <path
                                d="M0.542765 12.8444C0.542169 15.0289 1.10491 17.1619 2.17496 19.042L0.44043 25.4656L6.92153 23.7419C8.71412 24.7318 10.7226 25.2504 12.7636 25.2506H12.7689C19.5067 25.2506 24.9914 19.6895 24.9942 12.8542C24.9955 9.54202 23.725 6.42746 21.4166 4.08424C19.1086 1.74121 16.039 0.450181 12.7685 0.448669C6.02992 0.448669 0.545646 6.00944 0.542864 12.8444"
                                fill="url(#paint0_linear_169_662)" />
                            <path
                                d="M0.106309 12.8404C0.105614 15.1035 0.688527 17.3128 1.79673 19.2602L0 25.914L6.71349 24.1286C8.56328 25.1516 10.6459 25.6909 12.7652 25.6917H12.7706C19.7501 25.6917 25.4318 19.9306 25.4348 12.8507C25.436 9.41946 24.1197 6.19294 21.7289 3.76577C19.3377 1.3389 16.1583 0.00141085 12.7706 0C5.78999 0 0.109091 5.76031 0.106309 12.8404ZM4.10444 18.9248L3.85377 18.5212C2.80001 16.8217 2.24382 14.8578 2.24462 12.8412C2.24681 6.95641 6.96853 2.16868 12.7746 2.16868C15.5864 2.16989 18.2288 3.28164 20.2163 5.29876C22.2037 7.31608 23.2973 9.99771 23.2966 12.8498C23.294 18.7346 18.5722 23.5229 12.7706 23.5229H12.7665C10.8774 23.5219 9.02478 23.0074 7.40907 22.035L7.02457 21.8037L3.04065 22.8632L4.10444 18.9248Z"
                                fill="url(#paint1_linear_169_662)" />
                            <path
                                d="M9.6057 7.47225C9.36864 6.93784 9.11916 6.92706 8.89372 6.91768C8.70912 6.90962 8.49809 6.91023 8.28726 6.91023C8.07623 6.91023 7.73336 6.99075 7.44354 7.31172C7.15343 7.63299 6.33594 8.40936 6.33594 9.98841C6.33594 11.5675 7.46987 13.0936 7.62795 13.3079C7.78622 13.5219 9.81702 16.866 13.0333 18.1525C15.7064 19.2216 16.2503 19.009 16.8305 18.9554C17.4107 18.902 18.7027 18.1792 18.9663 17.4297C19.2301 16.6804 19.2301 16.038 19.151 15.9038C19.0719 15.7701 18.8609 15.6898 18.5444 15.5293C18.228 15.3689 16.6722 14.5923 16.3822 14.4852C16.0921 14.3782 15.8811 14.3248 15.6701 14.6461C15.4591 14.967 14.8531 15.6898 14.6684 15.9038C14.4839 16.1184 14.2992 16.1451 13.9829 15.9845C13.6662 15.8235 12.6471 15.485 11.4381 14.3917C10.4974 13.5409 9.86233 12.4904 9.67773 12.169C9.49313 11.8481 9.65796 11.6742 9.81663 11.5142C9.9588 11.3704 10.1332 11.1395 10.2915 10.9521C10.4493 10.7647 10.502 10.6309 10.6075 10.4169C10.7131 10.2027 10.6602 10.0152 10.5813 9.85468C10.502 9.69414 9.88707 8.10683 9.6057 7.47225Z"
                                fill="white" />
                        </g>
                        <defs>
                            <linearGradient id="paint0_linear_169_662" x1="1228.13" y1="2502.14" x2="1228.13"
                                y2="0.448669" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#1FAF38" />
                                <stop offset="1" stop-color="#60D669" />
                            </linearGradient>
                            <linearGradient id="paint1_linear_169_662" x1="1271.74" y1="2591.4" x2="1271.74"
                                y2="0" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#F9F9F9" />
                                <stop offset="1" stop-color="white" />
                            </linearGradient>
                            <clipPath id="clip0_169_662">
                                <rect width="25.4348" height="26" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <div class="mb-0">
                        Order Via Whatsapp
                    </div>
                </button>
            </a>
        </div>
    </div>
    </div>
</section>
