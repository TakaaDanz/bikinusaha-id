<section class="side" id="side">
    <div
        class="flex flex-col md:flex-row items-center justify-center mt-10 md:mt-30 mx-5 sm:mx-10 md:mx-20 lg:mx-[90px] gap-10 md:gap-30">
        <div class="flex flex-col justify-center md:text-left lg:w-[560px]">
            <p class="text-[#858585] text-[16px] sm:text-[18px] md:text-[20px] font-light mb-1">
                Kenapa Harus Kami?
            </p>
            <h2 class="text-[28px] sm:text-[32px] md:text-[36px] lg:text-[40px] font-bold text-[#193976] mb-3">
                {{ isset($setting_content->title_about)
                    ? $setting_content->title_about
                    : 'Kualitas Dan Harga Dari karya kami akan menjamin semuanya
                                ' }}
            </h2>
            <p class="text-[14px] sm:text-[16px] md:text-[18px] text-[#858585] font-normal mb-5 text-justify">
                {{ isset($setting_content->description_about)
                    ? $setting_content->description_about
                    : 'Kami adalah salah satu pelopor wuwung yang terbaik di Indonesia dari tahun 1990 sampai saat ini, dan selalu menjaga citra rasa Tradisional.
                ' }}
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div class="text-black text-[14px] sm:text-[16px] font-normal flex items-center gap-3">
                    <img src="{{ asset('assets/website/img/about/side/icon-about-1.png') }}"
                        class="w-[28px] sm:w-[32px] md:w-[34px] h-auto" alt="icon-about-1.png">
                    <h6>Garansi 10 Tahun</h6>
                </div>
                <div class="text-black text-[14px] sm:text-[16px] font-normal flex items-center gap-3">
                    <img src="{{ asset('assets/website/img/about/side/icon-about-2.png') }}"
                        class="w-[28px] sm:w-[32px] md:w-[34px] h-auto" alt="icon-about-2.png">
                    <h6>Gratis Pemasangan</h6>
                </div>
                <div class="text-black text-[14px] sm:text-[16px] font-normal flex items-center gap-3">
                    <img src="{{ asset('assets/website/img/about/side/icon-about-3.png') }}"
                        class="w-[28px] sm:w-[32px] md:w-[34px] h-auto" alt="icon-about-3.png">
                    <h6>Harga Terjangkau Efisien</h6>
                </div>
                <div class="text-black text-[14px] sm:text-[16px] font-normal flex items-center gap-3">
                    <img src="{{ asset('assets/website/img/about/side/icon-about-4.png') }}"
                        class="w-[28px] sm:w-[32px] md:w-[34px] h-auto" alt="icon-about-4.png">
                    <h6>Pengiriman Cepat</h6>
                </div>
            </div>
            <a href="https://wa.me/{{ isset($whatsapps_cta) ? $whatsapps_cta : '6289516116280'  }}"
                class="btn bg-[#002469] shadow-2xl text-[14px] sm:text-[16px] flex justify-center gap-3 p-4 rounded-[11px] text-white font-semibold w-full sm:w-full md:w-[235px] mx-auto md:mx-0">
                <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M17.0045 4.17227C15.1339 2.36758 12.6429 1.375 9.99554 1.375C4.53125 1.375 0.0848214 5.65469 0.0848214 10.9141C0.0848214 12.5941 0.540179 14.2355 1.40625 15.6836L0 20.625L5.25446 19.2973C6.70089 20.0578 8.33036 20.4574 9.99107 20.4574H9.99554C15.4554 20.4574 20 16.1777 20 10.9184C20 8.37031 18.875 5.97695 17.0045 4.17227ZM9.99554 18.8504C8.51339 18.8504 7.0625 18.468 5.79911 17.7461L5.5 17.5742L2.38393 18.3605L3.21429 15.4344L3.01786 15.1336C2.19196 13.8703 1.75893 12.4137 1.75893 10.9141C1.75893 6.54414 5.45536 2.98633 10 2.98633C12.2009 2.98633 14.2679 3.81133 15.8214 5.31094C17.375 6.81055 18.3304 8.8 18.3259 10.9184C18.3259 15.2926 14.5357 18.8504 9.99554 18.8504ZM14.5134 12.9121C14.2679 12.7918 13.0491 12.216 12.8214 12.1387C12.5938 12.057 12.4286 12.0184 12.2634 12.259C12.0982 12.4996 11.625 13.0324 11.4777 13.1957C11.3348 13.3547 11.1875 13.3762 10.942 13.2559C9.48661 12.5555 8.53125 12.0055 7.57143 10.4199C7.31696 9.99883 7.82589 10.0289 8.29911 9.11797C8.37946 8.95898 8.33929 8.82148 8.27679 8.70117C8.21429 8.58086 7.71875 7.40781 7.51339 6.93086C7.3125 6.4668 7.10714 6.53125 6.95536 6.52266C6.8125 6.51406 6.64732 6.51406 6.48214 6.51406C6.31696 6.51406 6.04911 6.57422 5.82143 6.81055C5.59375 7.05117 4.95536 7.62695 4.95536 8.8C4.95536 9.97305 5.84375 11.1074 5.96429 11.2664C6.08929 11.4254 7.70982 13.8316 10.1964 14.8672C11.7679 15.5203 12.3839 15.5762 13.1696 15.4645C13.6473 15.3957 14.6339 14.8887 14.8393 14.3301C15.0446 13.7715 15.0446 13.2945 14.9821 13.1957C14.9241 13.0883 14.7589 13.0281 14.5134 12.9121Z"
                        fill="white" />
                </svg>
                Konsultasi Sekarang
            </a>
        </div>
        <div>
            <img src="{{ asset('assets/website/img/about/side/about-side.png') }}"
                class="w-[280px] sm:w-[350px] md:w-[420px] lg:w-[482px] h-auto rounded-[10px] object-cover"
                alt="side.png">
        </div>
    </div>
</section>
