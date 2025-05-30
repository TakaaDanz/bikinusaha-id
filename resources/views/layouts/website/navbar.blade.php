@if ($type === 'blur')
    <nav class="sticky lg:top-10 lg:mx-20 rounded-lg p-2 lg:p-4 flex justify-between items-center z-40">
        <div class="text-xl font-bold">
            <a href="{{ route('landings.index') }}">
                <img src="{{ asset('assets/website/img/logo/logo-light.png') }}" class="w-24 lg:block hidden mx-2 lg:mx-5"
                    alt="light-logo.png">
                <img src="{{ asset('assets/website/img/logo/logo-dark.png') }}" class="w-14 lg:hidden mx-2 lg:mx-5"
                    alt="dark-logo.png">
            </a>
        </div>

        <div class="hidden md:flex space-x-10 lg:space-x-20">
            <a href="{{ route('landings.index') }}"
                class="hover:font-bold {{ request()->is('/') ? 'text-white font-bold border-b-2 border-white pb-2' : 'text-white' }}">Beranda</a>
            <a href="{{ route('about.index') }}"
                class="hover:font-bold {{ request()->is('about') ? 'text-white font-bold border-b-2 border-white pb-2' : 'text-white' }}">Tentang
                Kami</a>
            <a href="{{ route('service.index') }}"
                class="hover:font-bold {{ request()->is('service', 'product/*') ? 'text-white font-bold border-b-2 border-white pb-2' : 'text-white' }}">Produk
                & Layanan</a>
            <a href="{{ route('contact.index') }}"
                class="hover:font-bold {{ request()->is('contact') ? 'text-white font-bold border-b-2 border-white pb-2' : 'text-white' }}">Kontak</a>
            <a href="{{ route('gallery.index') }}"
                class="hover:font-bold {{ request()->is('gallery') ? 'text-white font-bold border-b-2 border-white pb-2s' : 'text-white' }}">Galeri</a>
        </div>

        <a href="https://wa.me/{{ isset($whatsapps_cta) ? $whatsapps_cta : '6289516116280' }}"
            class="hidden md:block bg-[#00860D] text-white px-3 py-1 lg:px-4 lg:py-2 rounded-[11px] font-semibold text-[12px] lg:text-[14px] shadow-2xl whatsapp-link-referal">
            <div class="flex justify-center gap-2 px-2 py-2">
                <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M17.0045 4.17227C15.1339 2.36758 12.6429 1.375 9.99554 1.375C4.53125 1.375 0.0848214 5.65469 0.0848214 10.9141C0.0848214 12.5941 0.540179 14.2355 1.40625 15.6836L0 20.625L5.25446 19.2973C6.70089 20.0578 8.33036 20.4574 9.99107 20.4574H9.99554C15.4554 20.4574 20 16.1777 20 10.9184C20 8.37031 18.875 5.97695 17.0045 4.17227ZM9.99554 18.8504C8.51339 18.8504 7.0625 18.468 5.79911 17.7461L5.5 17.5742L2.38393 18.3605L3.21429 15.4344L3.01786 15.1336C2.19196 13.8703 1.75893 12.4137 1.75893 10.9141C1.75893 6.54414 5.45536 2.98633 10 2.98633C12.2009 2.98633 14.2679 3.81133 15.8214 5.31094C17.375 6.81055 18.3304 8.8 18.3259 10.9184C18.3259 15.2926 14.5357 18.8504 9.99554 18.8504ZM14.5134 12.9121C14.2679 12.7918 13.0491 12.216 12.8214 12.1387C12.5938 12.057 12.4286 12.0184 12.2634 12.259C12.0982 12.4996 11.625 13.0324 11.4777 13.1957C11.3348 13.3547 11.1875 13.3762 10.942 13.2559C9.48661 12.5555 8.53125 12.0055 7.57143 10.4199C7.31696 9.99883 7.82589 10.0289 8.29911 9.11797C8.37946 8.95898 8.33929 8.82148 8.27679 8.70117C8.21429 8.58086 7.71875 7.40781 7.51339 6.93086C7.3125 6.4668 7.10714 6.53125 6.95536 6.52266C6.8125 6.51406 6.64732 6.51406 6.48214 6.51406C6.31696 6.51406 6.04911 6.57422 5.82143 6.81055C5.59375 7.05117 4.95536 7.62695 4.95536 8.8C4.95536 9.97305 5.84375 11.1074 5.96429 11.2664C6.08929 11.4254 7.70982 13.8316 10.1964 14.8672C11.7679 15.5203 12.3839 15.5762 13.1696 15.4645C13.6473 15.3957 14.6339 14.8887 14.8393 14.3301C15.0446 13.7715 15.0446 13.2945 14.9821 13.1957C14.9241 13.0883 14.7589 13.0281 14.5134 12.9121Z"
                        fill="white" />
                </svg>
                Pesan Sekarang
            </div>
        </a>

        <button class="md:hidden" id="menu-button">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="fixed inset-0 bg-black/30 z-50 hidden" id="mobile-menu">
            <div class="fixed right-0 top-0 h-full w-64 bg-white shadow-lg p-6 flex flex-col">
                <button class="self-end mb-4" id="close-button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <a href="{{ route('landings.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('/') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Beranda</a>
                <a href="{{ route('about.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('about') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Tentang
                    Kami</a>
                <a href="{{ route('service.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('service', 'product/*') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Produk
                    & Layanan</a>
                <a href="{{ route('contact.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('contact') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Kontak</a>
                <a href="{{ route('gallery.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('gallery') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Galeri</a>

                <a class="bg-[#00860D] text-white px-4 py-2 rounded whatsapp-link-referal cursor-pointer"
                    href="https://wa.me/{{ isset($whatsapps_cta) ? $whatsapps_cta : '6289516116280' }}">
                    <div class="flex justify-center gap-2 px-2 py-2">
                        <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17.0045 4.17227C15.1339 2.36758 12.6429 1.375 9.99554 1.375C4.53125 1.375 0.0848214 5.65469 0.0848214 10.9141C0.0848214 12.5941 0.540179 14.2355 1.40625 15.6836L0 20.625L5.25446 19.2973C6.70089 20.0578 8.33036 20.4574 9.99107 20.4574H9.99554C15.4554 20.4574 20 16.1777 20 10.9184C20 8.37031 18.875 5.97695 17.0045 4.17227ZM9.99554 18.8504C8.51339 18.8504 7.0625 18.468 5.79911 17.7461L5.5 17.5742L2.38393 18.3605L3.21429 15.4344L3.01786 15.1336C2.19196 13.8703 1.75893 12.4137 1.75893 10.9141C1.75893 6.54414 5.45536 2.98633 10 2.98633C12.2009 2.98633 14.2679 3.81133 15.8214 5.31094C17.375 6.81055 18.3304 8.8 18.3259 10.9184C18.3259 15.2926 14.5357 18.8504 9.99554 18.8504ZM14.5134 12.9121C14.2679 12.7918 13.0491 12.216 12.8214 12.1387C12.5938 12.057 12.4286 12.0184 12.2634 12.259C12.0982 12.4996 11.625 13.0324 11.4777 13.1957C11.3348 13.3547 11.1875 13.3762 10.942 13.2559C9.48661 12.5555 8.53125 12.0055 7.57143 10.4199C7.31696 9.99883 7.82589 10.0289 8.29911 9.11797C8.37946 8.95898 8.33929 8.82148 8.27679 8.70117C8.21429 8.58086 7.71875 7.40781 7.51339 6.93086C7.3125 6.4668 7.10714 6.53125 6.95536 6.52266C6.8125 6.51406 6.64732 6.51406 6.48214 6.51406C6.31696 6.51406 6.04911 6.57422 5.82143 6.81055C5.59375 7.05117 4.95536 7.62695 4.95536 8.8C4.95536 9.97305 5.84375 11.1074 5.96429 11.2664C6.08929 11.4254 7.70982 13.8316 10.1964 14.8672C11.7679 15.5203 12.3839 15.5762 13.1696 15.4645C13.6473 15.3957 14.6339 14.8887 14.8393 14.3301C15.0446 13.7715 15.0446 13.2945 14.9821 13.1957C14.9241 13.0883 14.7589 13.0281 14.5134 12.9121Z"
                                fill="white" />
                        </svg>
                        Pesan Sekarang
                    </div>
                </a>
            </div>
        </div>
    </nav>
@else
    <nav class="sticky lg:px-20 lg:top-0 p-2 lg:p-4 flex justify-between items-center z-40 bg-white shadow-2xl">
        <div class="text-xl font-bold">
            <a href="{{ route('landings.index') }}">
                <img src="{{ asset('assets/website/img/logo/logo-dark.png') }}" class="w-14 lg:w-24 mx-2 lg:mx-5"
                    alt="darl-logo.png">
            </a>
        </div>

        <div class="hidden md:flex space-x-10 lg:space-x-20">
            <a href="{{ route('landings.index') }}"
                class="hover:font-bold {{ request()->is('/') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-[#002469]' }}">Beranda</a>
            <a href="{{ route('about.index') }}"
                class="hover:font-bold {{ request()->is('about') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-[#002469]' }}">Tentang
                Kami</a>
            <a href="{{ route('service.index') }}"
                class="hover:font-bold {{ request()->is('service', 'product/*') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-[#002469]' }}">Produk
                & Layanan</a>
            <a href="{{ route('contact.index') }}"
                class="hover:font-bold {{ request()->is('contact') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-[#002469]' }}">Kontak</a>
            <a href="{{ route('gallery.index') }}"
                class="hover:font-bold {{ request()->is('gallery') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-[#002469]' }}">Galeri</a>
        </div>

        <a href="https://wa.me/{{ isset($whatsapps_cta) ? $whatsapps_cta : '6289516116280' }}"
            class="hidden md:block bg-[#00860D] text-white px-3 py-1 lg:px-4 lg:py-2 rounded-[11px] font-semibold text-[12px] lg:text-[14px] shadow-2xl whatsapp-link-referal">
            <div class="flex justify-center gap-2 px-2 py-2">
                <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M17.0045 4.17227C15.1339 2.36758 12.6429 1.375 9.99554 1.375C4.53125 1.375 0.0848214 5.65469 0.0848214 10.9141C0.0848214 12.5941 0.540179 14.2355 1.40625 15.6836L0 20.625L5.25446 19.2973C6.70089 20.0578 8.33036 20.4574 9.99107 20.4574H9.99554C15.4554 20.4574 20 16.1777 20 10.9184C20 8.37031 18.875 5.97695 17.0045 4.17227ZM9.99554 18.8504C8.51339 18.8504 7.0625 18.468 5.79911 17.7461L5.5 17.5742L2.38393 18.3605L3.21429 15.4344L3.01786 15.1336C2.19196 13.8703 1.75893 12.4137 1.75893 10.9141C1.75893 6.54414 5.45536 2.98633 10 2.98633C12.2009 2.98633 14.2679 3.81133 15.8214 5.31094C17.375 6.81055 18.3304 8.8 18.3259 10.9184C18.3259 15.2926 14.5357 18.8504 9.99554 18.8504ZM14.5134 12.9121C14.2679 12.7918 13.0491 12.216 12.8214 12.1387C12.5938 12.057 12.4286 12.0184 12.2634 12.259C12.0982 12.4996 11.625 13.0324 11.4777 13.1957C11.3348 13.3547 11.1875 13.3762 10.942 13.2559C9.48661 12.5555 8.53125 12.0055 7.57143 10.4199C7.31696 9.99883 7.82589 10.0289 8.29911 9.11797C8.37946 8.95898 8.33929 8.82148 8.27679 8.70117C8.21429 8.58086 7.71875 7.40781 7.51339 6.93086C7.3125 6.4668 7.10714 6.53125 6.95536 6.52266C6.8125 6.51406 6.64732 6.51406 6.48214 6.51406C6.31696 6.51406 6.04911 6.57422 5.82143 6.81055C5.59375 7.05117 4.95536 7.62695 4.95536 8.8C4.95536 9.97305 5.84375 11.1074 5.96429 11.2664C6.08929 11.4254 7.70982 13.8316 10.1964 14.8672C11.7679 15.5203 12.3839 15.5762 13.1696 15.4645C13.6473 15.3957 14.6339 14.8887 14.8393 14.3301C15.0446 13.7715 15.0446 13.2945 14.9821 13.1957C14.9241 13.0883 14.7589 13.0281 14.5134 12.9121Z"
                        fill="white" />
                </svg>
                Pesan Sekarang
            </div>
        </a>

        <button class="md:hidden" id="menu-button">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="fixed inset-0 bg-black/30 z-50 hidden" id="mobile-menu">
            <div class="fixed right-0 top-0 h-full w-64 bg-white shadow-lg p-6 flex flex-col">
                <button class="self-end mb-4" id="close-button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <a href="{{ route('landings.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('/') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Beranda</a>
                <a href="{{ route('about.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('about') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Tentang
                    Kami</a>
                <a href="{{ route('service.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('service', 'product/*') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Produk
                    & Layanan</a>
                <a href="{{ route('contact.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('contact') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Kontak</a>
                <a href="{{ route('gallery.index') }}"
                    class="hover:font-bold mb-4 {{ request()->is('gallery') ? 'text-dark font-bold border-b-2 border-[#002469] pb-2' : 'text-gray-800' }}">Galeri</a>

                <a class="bg-[#00860D] text-white px-4 py-2 rounded whatsapp-link-referal"
                    href="https://wa.me/{{ isset($whatsapps_cta) ? $whatsapps_cta : '6289516116280' }}">
                    <div class="flex justify-center gap-2 px-2 py-2">
                        <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17.0045 4.17227C15.1339 2.36758 12.6429 1.375 9.99554 1.375C4.53125 1.375 0.0848214 5.65469 0.0848214 10.9141C0.0848214 12.5941 0.540179 14.2355 1.40625 15.6836L0 20.625L5.25446 19.2973C6.70089 20.0578 8.33036 20.4574 9.99107 20.4574H9.99554C15.4554 20.4574 20 16.1777 20 10.9184C20 8.37031 18.875 5.97695 17.0045 4.17227ZM9.99554 18.8504C8.51339 18.8504 7.0625 18.468 5.79911 17.7461L5.5 17.5742L2.38393 18.3605L3.21429 15.4344L3.01786 15.1336C2.19196 13.8703 1.75893 12.4137 1.75893 10.9141C1.75893 6.54414 5.45536 2.98633 10 2.98633C12.2009 2.98633 14.2679 3.81133 15.8214 5.31094C17.375 6.81055 18.3304 8.8 18.3259 10.9184C18.3259 15.2926 14.5357 18.8504 9.99554 18.8504ZM14.5134 12.9121C14.2679 12.7918 13.0491 12.216 12.8214 12.1387C12.5938 12.057 12.4286 12.0184 12.2634 12.259C12.0982 12.4996 11.625 13.0324 11.4777 13.1957C11.3348 13.3547 11.1875 13.3762 10.942 13.2559C9.48661 12.5555 8.53125 12.0055 7.57143 10.4199C7.31696 9.99883 7.82589 10.0289 8.29911 9.11797C8.37946 8.95898 8.33929 8.82148 8.27679 8.70117C8.21429 8.58086 7.71875 7.40781 7.51339 6.93086C7.3125 6.4668 7.10714 6.53125 6.95536 6.52266C6.8125 6.51406 6.64732 6.51406 6.48214 6.51406C6.31696 6.51406 6.04911 6.57422 5.82143 6.81055C5.59375 7.05117 4.95536 7.62695 4.95536 8.8C4.95536 9.97305 5.84375 11.1074 5.96429 11.2664C6.08929 11.4254 7.70982 13.8316 10.1964 14.8672C11.7679 15.5203 12.3839 15.5762 13.1696 15.4645C13.6473 15.3957 14.6339 14.8887 14.8393 14.3301C15.0446 13.7715 15.0446 13.2945 14.9821 13.1957C14.9241 13.0883 14.7589 13.0281 14.5134 12.9121Z"
                                fill="white" />
                        </svg>
                        Pesan Sekarang
                    </div>
                </a>
            </div>
        </div>
    </nav>
@endif
