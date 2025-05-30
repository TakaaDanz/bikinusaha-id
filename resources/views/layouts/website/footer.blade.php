<section id="footer" class="footer bg-gray-900 text-white mt-30"
    style="background-image: url('/assets/website/img/bg-primary-lg.png');">
    <footer class="container mx-auto px-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 py-10">
            <!-- Logo Section -->
            <div>
                <div class="flex items-center gap-3">
                    <div class="bg-white w-12 h-12 rounded-full">
                        <img src="{{ asset('assets/website/img/logo/logo-light-title.png') }}" alt="logo-light-title.png">
                    </div>
                    <h1 class="font-bold text-xl">Kampung Kreasi</h1>
                </div>
            </div>

            <!-- Main Menu -->
            <div>
                <h2 class="font-bold text-lg mb-4">Main Menu</h2>
                <ul class="text-gray-400 text-sm space-y-2">
                    <li><a href="{{ route('landings.index') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('about.index') }}" class="hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ route('service.index') }}" class="hover:text-white">Produk & Layanan </a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-white">Kontak</a></li>
                    <li><a href="{{ route('gallery.index') }}" class="hover:text-white">Galeri</a></li>
                </ul>
            </div>

            <!-- Produk Kami -->
            <div>
                <h2 class="font-bold text-lg mb-4">Produk Kami</h2>
                <ul class="text-gray-400 text-sm space-y-2">
                    <li><a href="{{ route('service.index') }}" class="hover:text-white">Wuwung</a></li>
                    <li><a href="{{ route('service.index') }}" class="hover:text-white">Besi</a></li>
                    <li><a href="{{ route('service.index') }}" class="hover:text-white">PVC & WPC </a></li>
                </ul>
            </div>

            <!-- Kontak Kami -->
            <div>
                <h2 class="font-bold text-lg mb-4">Kontak Kami</h2>
                <ul class="text-gray-400 text-sm space-y-2">
                    <li><a href="mailto:{{ isset($contacts->email) ? $contacts->email : 'dimasmaulana9494@gmail.com' }}"
                            class="hover:text-white">{{ isset($contacts->email) ? $contacts->email : 'dimasmaulana9494@gmail.com' }}</a>
                    </li>
                    <li><a target="_blank" href="https://wa.me/{{ $whatsapps_cta }}" class="hover:text-white">No Admin:
                            {{ $whatsapps_view }}</a></li>
                </ul>
                <div class="flex space-x-4 mt-4">
                    <a href="{{ isset($contacts->instagram) ? $contacts->instagram : 'https://www.instagram.com/dimdevs_' }}"
                        class="w-10 h-10 flex items-center justify-center border-[1px] border-white rounded-full hover:bg-yellow-500">
                        <img src="/assets/website/img/icon/instagram.svg" alt="instagram.svg" class="w-4 h-4">
                    </a>
                    <a href="{{ isset($contacts->facebook) ? $contacts->facebook : 'https://www.instagram.com/dimdevs_' }}"
                        class="w-10 h-10 flex items-center justify-center border-[1px] border-white rounded-full hover:bg-yellow-500">
                        <img src="/assets/website/img/icon/facebook.svg" alt="facebook.svg" class="w-4 h-4">
                    </a>
                    <a href="{{ isset($contacts->tiktok) ? $contacts->tiktok : 'https://www.instagram.com/dimdevs_' }}"
                        class="w-10 h-10 flex items-center justify-center border-[1px] border-white rounded-full hover:bg-yellow-500">
                        <img src="/assets/website/img/icon/tiktok.svg" alt="tiktok.svg" class="w-4 h-4">
                    </a>
                    <a href="{{ isset($contacts->twitter) ? $contacts->twitter : 'https://www.instagram.com/dimdevs_' }}"
                        class="w-10 h-10 flex items-center justify-center border-[1px] border-white rounded-full hover:bg-yellow-500">
                        <img src="/assets/website/img/icon/twitter.svg" alt="Twitter" class="w-4 h-4">
                    </a>
                </div>
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center border-t border-gray-700 p-5 justify-center">
            <p class="text-gray-400 text-sm text-center md:text-left mt-4 md:mt-0">© <span id="footer-year">2025</span>
                Kampung Kreasi. All Rights Reserved.
            </p>
        </div>
    </footer>
</section>
