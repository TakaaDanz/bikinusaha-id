<section class="form" id="form">
    <div
        class="flex flex-col sm:flex-row md:flex-col lg:flex-row items-center justify-around mt-10 mx-4 sm:mx-8 md:mx-12 lg:mx-16 gap-4 md:gap-6 lg:gap-10">


        <div class="flex flex-col justify-center w-full md:w-auto">
            <p class="text-[#858585] text-[14px] sm:text-[16px] md:text-[20px] font-light mb-1">Kunjungi Toko Kami</p>
            <h2 class="text-[24px] sm:text-[32px] md:text-[40px] font-bold text-[#193976] mb-3">Lokasi Maps</h2>
            <div class="w-full py-3 border-t-2 border-[#BEBEBE] border-dashed"></div>

            <div class="flex flex-col justify-center mb-3">
                <div
                    class="text-black text-[12px] sm:text-[14px] md:text-[16px] font-normal flex justify-start gap-4 items-center mb-5">
                    <img src="{{ asset('assets/website/img/about/map/location.png') }}"
                        class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-about-1.png">
                    <div>
                        <h6 class="text-[18px] sm:text-[20px] md:text-[24px] font-bold">Alamat</h6>
                        <p>{{ isset($contacts->address) ? $contacts->address : 'JL. Cikopo Selatan no.88 Gadog Bogor, Jawa Barat. Indonesia' }}
                        </p>
                    </div>
                </div>
                <div
                    class="text-black text-[12px] sm:text-[14px] md:text-[16px] font-normal flex justify-start gap-4 items-center mb-5">
                    <img src="{{ asset('assets/website/img/about/map/time-operation.png') }}"
                        class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-about-2.png">
                    <div>
                        <h6 class="text-[18px] sm:text-[20px] md:text-[24px] font-bold">Jam Operasional</h6>
                        <p>{{ isset($contacts->operation) ? $contacts->operation : '-' }} Jam</p>
                    </div>
                </div>
                <div
                    class="text-black text-[12px] sm:text-[14px] md:text-[16px] font-normal flex justify-start gap-4 items-center mb-5">
                    <img src="{{ asset('assets/website/img/about/map/contact.png') }}"
                        class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-about-3.png">
                    <div>
                        <h6 class="text-[18px] sm:text-[20px] md:text-[24px] font-bold">
                            {{ isset($contacts->operation) ? $contacts->operation : '-' }} Jam</h6>
                        <p>No. Telepon : {{ isset($contacts->phone) ? $contacts->phone : '+62 895 1611 6280' }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full py-3 border-t-2 border-[#BEBEBE] border-dashed"></div>
            <h2 class="text-[24px] sm:text-[32px] md:text-[40px] font-bold text-[#193976] mb-3">Social Media Kami</h2>
            <div class="flex flex-nowrap justify-start gap-4 sm:gap-5 mb-3">
                <div
                    class="text-black text-[12px] sm:text-[14px] md:text-[16px] font-normal flex justify-start gap-4 items-center mb-5">
                    <a
                        href="{{ isset($contacts->instagram) ? $contacts->instagram : 'https://www.instagram.com/dimdevs_' }}">
                        <img src="{{ asset('assets/website/img/contact/instagram.png') }}"
                            class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-about-1.png">
                    </a>
                </div>
                <div
                    class="text-black text-[12px] sm:text-[14px] md:text-[16px] font-normal flex justify-start gap-4 items-center mb-5">
                    <a
                        href="{{ isset($contacts->facebook) ? $contacts->facebook : 'https://www.instagram.com/dimdevs_' }}">
                        <img src="{{ asset('assets/website/img/contact/facebook.png') }}"
                            class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-about-2.png">
                    </a>
                </div>
                <div
                    class="text-black text-[12px] sm:text-[14px] md:text-[16px] font-normal flex justify-start gap-4 items-center mb-5">
                    <a
                        href="{{ isset($contacts->tiktok) ? $contacts->tiktok : 'https://www.instagram.com/dimdevs_' }}">
                        <img src="{{ asset('assets/website/img/contact/tiktok.png') }}"
                            class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-about-3.png">
                    </a>
                </div>
                <div
                    class="text-black text-[12px] sm:text-[14px] md:text-[16px] font-normal flex justify-start gap-4 items-center mb-5">
                    <a
                        href="{{ isset($contacts->twitter) ? $contacts->twitter : 'https://www.instagram.com/dimdevs_' }}">
                        <img src="{{ asset('assets/website/img/contact/twitter.png') }}"
                            class="w-[36px] sm:w-[46px] h-[36px] sm:h-[46px]" alt="icon-about-3.png">
                    </a>
                </div>
            </div>
        </div>

        <div class="w-full md:w-auto">
            <div class="bg-white shadow-lg p-4 sm:p-5">

                @if (session('success'))
                    <div id="alert-border-3"
                        class="flex items-center p-4 mb-4 text-green-800 border-t-4 border-green-300 bg-green-50"
                        role="alert">
                        <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                        </svg>
                        <div class="ms-3 text-sm font-medium">
                            {{ session('success') }}
                        </div>
                        <button type="button"
                            class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8"
                            data-dismiss-target="#alert-border-3" aria-label="Close">
                            <span class="sr-only">Dismiss</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                        </button>
                    </div>
                @endif


                <form id="contactForm" action="{{ route('contact.store') }}" method="POST"
                    class="flex flex-col w-full md:w-[540px]">
                    @csrf
                    <h3 class="text-[#002469] text-[24px] sm:text-[28px] md:text-[32px] font-bold mb-3">
                        Kirim Pesan
                    </h3>
                    <input type="text" name="name" id="name"
                        class="border-[1px] border-[#D9D9D9] bg-[#F6F6F6] text-[12px] sm:text-[14px] md:text-[16px] h-[40px] sm:h-[56px] py-2 sm:py-3 px-3 rounded-[10px] mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Nama Lengkap">
                    <span id="errorName" class="text-red-500 text-sm hidden mb-3">Nama wajib diisi!</span>

                    <input type="email" name="email" id="email"
                        class="border-[1px] border-[#D9D9D9] bg-[#F6F6F6] text-[12px] sm:text-[14px] md:text-[16px] h-[40px] sm:h-[56px] py-2 sm:py-3 px-3 rounded-[10px] mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Email">
                    <span id="errorEmail" class="text-red-500 text-sm hidden mb-3">Email wajib diisi!</span>

                    <input type="number" name="phone" id="phone"
                        class="border-[1px] border-[#D9D9D9] bg-[#F6F6F6] text-[12px] sm:text-[14px] md:text-[16px] h-[40px] sm:h-[56px] py-2 sm:py-3 px-3 rounded-[10px] mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="No. Phone">
                    <span id="errorPhone" class="text-red-500 text-sm hidden mb-3">No. Phone wajib diisi!</span>

                    <textarea name="message" id="message"
                        class="border-[1px] border-[#D9D9D9] bg-[#F6F6F6] text-[12px] sm:text-[14px] md:text-[16px] h-[100px] sm:h-[175px] py-2 sm:py-3 px-3 rounded-[10px] mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Tulis pesan kamu"></textarea>
                    <span id="errorMessage" class="text-red-500 text-sm hidden mb-3">Pesan wajib diisi!</span>

                    <button type="submit" id="submitButton"
                        class="bg-[#002469] w-full h-[40px] sm:h-[62px] rounded-[10px] text-white font-bold text-[14px] sm:text-[16px] md:text-[18px]">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
