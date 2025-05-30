<!doctype html>
<html lang="id">

<head>
    @include('layouts.website.head')
</head>

<body>
    <div id="loading" class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
        <div class="flex flex-col items-center">
            <div class="w-16 h-16 border-t-4 border-b-4 border-white rounded-full animate-spin"></div>
            <p class="mt-4 text-lg font-semibold text-white">Memuat Halaman...</p>
        </div>
    </div>

    <div class="main">
        @yield('navbar')
        @yield('content')
    </div>

    @include('layouts.website.footer')

    @include('layouts.website.script')
</body>

</html>
