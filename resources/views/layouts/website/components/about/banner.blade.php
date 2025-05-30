<section class="banner" id="banner">
    <div class="relative lg:-mt-25">
        <img src="{{ isset($setting_content->image_page_about) ? $setting_content->image_page_about : asset('assets/website/img/about/bg-about.png') }}"
            class="w-full h-[500px] sm:h-[400px] md:h-[500px] lg:h-[900px] object-cover" alt="banner.png">

        <div
            class="absolute top-0 left-0 h-full w-full flex flex-col justify-center bg-opacity-50 rounded-[20px] px-4 sm:px-8 md:px-[90px] space-y-4">
            <h1 class="text-white text-[24px] sm:text-[32px] md:text-[50px] lg:text-[80px] font-bold mb-3">
                <span class="text-[#FFC24C]"></span>
                {{ isset($setting_content->title_page_about)
                    ? $setting_content->title_page_about
                    : 'Kualitas Adalah Sebuah Karya Wuwung Tradisional
                                                                                                ' }}
                {{-- <span class="text-[#FFC24C]">Karya</span> Wuwung Tradisional --}}
            </h1>

            <p class="text-white text-[12px] sm:text-[14px] md:text-[16px] lg:text-[20px] lg:mb-10">
                {{ isset($setting_content->description_page_about)
                    ? $setting_content->description_page_about
                    : 'Kami akan selalu memberikan karya terbaik untuk rumah tinggal, rumah makan, villa, gazebo, dll' }}
            </p>

            <div class="flex flex-row justify-start gap-4 sm:gap-5 items-center w-full">
                <div
                    class="bg-white/30 border-[1px] border-white rounded-[10px] flex flex-col sm:flex-row justify-between items-center gap-3 p-3 w-full sm:w-auto">
                    <div>
                        <h6 class="font-bold text-[14px] sm:text-[16px] md:text-[20px] text-white mb-2 sm:mb-3">
                            Misi Kampung Kreasi
                        </h6>
                        <p class="text-[10px] sm:text-[12px] md:text-[14px] font-normal text-white">
                            {{ isset($setting_content->mission_about)
                                ? $setting_content->mission_about
                                : 'Membuat karya wuwung mendunia dan banyak diminati oleh masyarakat lokal mau pun international
                                                                                    
                                                                                    ' }}
                        </p>
                    </div>
                </div>

                <div
                    class="bg-white/30 border-[1px] border-white rounded-[10px] flex flex-col sm:flex-row justify-between items-center gap-3 p-3 w-full sm:w-auto">
                    <div>
                        <h6 class="font-bold text-[14px] sm:text-[16px] md:text-[20px] text-white mb-2 sm:mb-3">
                            Visi Kampung Kreasi
                        </h6>
                        <p class="text-[10px] sm:text-[12px] md:text-[14px] font-normal text-white">
                            {{ isset($setting_content->vision_about)
                                ? $setting_content->vision_about
                                : 'Berinovasi dalam desain wuwung modern agar terus bisa digunakan dalam interior modern' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
