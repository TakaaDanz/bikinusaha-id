<section class="banner" id="banner">
    <div
        class="relative mt-5 mx-4 md:mt-8 md:mx-8 lg:mt-[25px] lg:mx-[30px] shadow-2xl rounded-[10px] md:rounded-[30px] lg:rounded-[50px]">
        <div class="swiper mySwiper rounded-[10px] md:rounded-[30px] lg:rounded-[50px]">
            <div class="swiper-wrapper">
                @if (isset($banners))
                    @foreach ($banners as $banner_item)
                        <div class="swiper-slide">
                            @if (isset($banner_item->image))
                                <img src="{{ isset($banner_item->image) ? $banner_item->image : asset('assets/website/img/servive/banner-service.png') }}"
                                    class="h-[250px] md:h-[400px] lg:h-[540px] w-full rounded-[10px] md:rounded-[30px] lg:rounded-[20px] object-cover"
                                    alt="Banner 1">
                            @else
                                <div class="h-[250px] md:h-[400px] lg:h-[540px] w-full object-cover bg-gray-300 rounded-[10px] md:rounded-[30px] lg:rounded-[20px] animate-pulse"></div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div class="swiper-slide">
                        <img src="{{ asset('assets/website/img/servive/banner-service.png') }}"
                            class="h-[250px] md:h-[400px] lg:h-[540px] w-full object-cover rounded-[10px] md:rounded-[30px] lg:rounded-[20px]"
                            alt="Banner 1">
                    </div>
                @endif
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
