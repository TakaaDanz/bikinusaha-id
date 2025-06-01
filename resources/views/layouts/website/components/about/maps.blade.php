<section class="maps" id="maps">
    <div
        class="flex flex-col lg:flex-row items-center justify-center mt-10 lg:mt-30 mx-5 sm:mx-10 md:mx-20 lg:mx-[90px] gap-10 lg:gap-30">
        <div class="flex flex-col justify-center text-center lg:text-left">
            <p class="text-[#858585] text-[16px] sm:text-[18px] md:text-[20px] font-light mb-1">Kunjungi Toko Kami</p>
            <h2 class="text-[28px] sm:text-[32px] md:text-[40px] font-bold text-[#FFFFFF] mb-3">Location Maps</h2>
            <p class="text-[14px] sm:text-[16px] md:text-[18px] text-[#858585] font-normal mb-5">Kami adalah salah satu
                pelopor wuwung terbaik di Indonesia dari <br class="hidden md:block"> tahun 1990 sampai saat ini, dan
                selalu menjaga citra rasa Tradisional.</p>
            <div class="flex flex-col justify-center mb-3">
                <div
                    class="text-black text-[14px] sm:text-[16px] font-normal flex flex-col sm:flex-row justify-start gap-4 items-center mb-5">
                    <img src="{{ asset('assets/website/img/about/map/location.png') }}"
                        class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-location">
                    <div>
                        <h6 class="text-[18px] sm:text-[24px] font-bold">Address</h6>
                        <p>{{ isset($contacts->address) ? $contacts->address : 'JL. Cikopo Selatan no.88 Gadog Bogor, Jawa Barat. Indonesia' }}
                        </p>
                    </div>
                </div>
                <div
                    class="text-black text-[14px] sm:text-[16px] font-normal flex flex-col sm:flex-row justify-start gap-4 items-center mb-5">
                    <img src="{{ asset('assets/website/img/about/map/time-operation.png') }}"
                        class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-time">
                    <div>
                        <h6 class="text-[18px] sm:text-[24px] font-bold">Operational Time</h6>
                        <p>24 Hours</p>
                    </div>
                </div>
                <div
                    class="text-black text-[14px] sm:text-[16px] font-normal flex flex-col sm:flex-row justify-start gap-4 items-center mb-5">
                    <img src="{{ asset('assets/website/img/about/map/contact.png') }}"
                        class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-contact">
                    <div>
                        <h6 class="text-[18px] sm:text-[24px] font-bold">Contact</h6>
                        <p>Phone : {{ isset($contacts->phone) ? $contacts->phone : '+62 895 1611 6280' }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-full sm:w-[480px] md:w-[568px]">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.6236250613883!2d106.66915937585601!3d-6.569096493424217!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69dbe1b4c7bcc5%3A0x9c1a0bc112c530ea!2sAyam%20Pama%20IQ!5e0!3m2!1sid!2sid!4v1741021838345!5m2!1sid!2sid"
                class="w-full h-[280px] sm:h-[320px] md:h-[456px] rounded-lg shadow-lg" style="border:0;"
                allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
