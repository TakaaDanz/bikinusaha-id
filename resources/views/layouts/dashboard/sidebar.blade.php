    @php
        $isBeranda = request()->is('dashboard/content') && request('key') === 'beranda';

        $isTentang = request()->is('dashboard/content') && request('key') === 'tentang';
        $isVisiMisi = request()->is('dashboard/content') && request('key') === 'visimisi';
        $isSchedule = request()->is('dashboard/schedule*');

        $isAboutSection = $isTentang || $isVisiMisi || $isSchedule;
    @endphp

    <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500"
        id="#kt_aside_menu" data-kt-menu="true">
        <div class="menu-item {{ request()->is('dashboard.products.index') ? 'here show' : '' }}">
            <a class="menu-link" href="{{ route('dashboard.products.index') }}">
                <span class="menu-icon">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#FFD85C">
                            <rect x="2" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" />
                        </svg>
                    </span>
                </span>
                <span class="menu-title" style="color: black">Produk Anda</span>
            </a>
        </div>

        <div class="menu-item {{ request()->is('dashboard.merchants.index') ? 'here show' : '' }}">
            <a class="menu-link" href="{{ route('dashboard.merchants.index') }}">
                <span class="menu-icon">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#FFD85C">
                            <rect x="2" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" />
                        </svg>
                    </span>
                </span>
                <span class="menu-title" style="color: black">Merchant</span>
            </a>
        </div>

        <div class="menu-item {{ request()->is('dashboard') ? 'here show' : '' }}">
            <a class="menu-link" href="{{ route('dashboard.index') }}">
                <span class="menu-icon">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#FFD85C">
                            <rect x="2" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" />
                        </svg>
                    </span>
                </span>
                <span class="menu-title" style="color: black">Dashboard</span>
            </a>
        </div>
        <div class="menu-item {{ request()->is('dashboard') ? 'here show' : '' }}">
            <a class="menu-link" href="{{ route('dashboard.index') }}">
                <span class="menu-icon">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#FFD85C">
                            <rect x="2" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" />
                        </svg>
                    </span>
                </span>
                <span class="menu-title" style="color: black">Dashboard</span>
            </a>
        </div>
        <div class="menu-item {{ request()->is('dashboard') ? 'here show' : '' }}">
            <a class="menu-link" href="{{ route('dashboard.index') }}">
                <span class="menu-icon">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#FFD85C">
                            <rect x="2" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" />
                        </svg>
                    </span>
                </span>
                <span class="menu-title" style="color: black">Dashboard</span>
            </a>
        </div>
        <div class="menu-item {{ request()->is('dashboard.super-admins.index') ? 'here show' : '' }}">
            <a class="menu-link" href="{{ route('dashboard.super-admins.index') }}">
                <span class="menu-icon">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#FFD85C">
                            <rect x="2" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" />
                        </svg>
                    </span>
                </span>
                <span class="menu-title" style="color: black">Super Admin</span>
            </a>
        </div>
        <div class="menu-item {{ request()->is('dashboard.admins.index') ? 'here show' : '' }}">
            <a class="menu-link" href="{{ route('dashboard.admins.index') }}">
                <span class="menu-icon">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#FFD85C">
                            <rect x="2" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" />
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" />
                        </svg>
                    </span>
                </span>
                <span class="menu-title" style="color: black">Admin</span>
            </a>
        </div>
    </div>
