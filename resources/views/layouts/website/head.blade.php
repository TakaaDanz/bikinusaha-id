<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Kampung Kreasi - @yield('title')</title>
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Meta SEO -->
<meta name="description" content="Kampung Kreasi - Tempat terbaik untuk mendapatkan karya wuwung istimewa dengan kualitas terbaik." />
<meta name="keywords" content="kampung kreasi, wuwung, seni, desain, produk kreatif, handmade, karya seni" />
<meta name="author" content="Kampung Kreasi" />
<meta name="robots" content="index, follow" />

<!-- Open Graph / Facebook -->
<meta property="og:title" content="Kampung Kreasi - @yield('title')" />
<meta property="og:description" content="Kampung Kreasi - Tempat terbaik untuk mendapatkan karya wuwung istimewa dengan kualitas terbaik." />
<meta property="og:image" content="{{ asset('assets/website/img/logo/logo-title.png') }}" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:type" content="website" />

<!-- Twitter Meta -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Kampung Kreasi - @yield('title')" />
<meta name="twitter:description" content="Kampung Kreasi - Tempat terbaik untuk mendapatkan karya wuwung istimewa dengan kualitas terbaik." />
<meta name="twitter:image" content="{{ asset('assets/website/img/logo/logo-title.png') }}" />

<!-- Favicon -->
<link rel="icon" type="image/png" href="{{ asset('assets/website/img/logo/logo-title.png') }}">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/fontawesome.min.css">

<!-- Styles & Scripts -->
<link rel="stylesheet" href="{{ asset('assets/website/css/style.css') }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])


@yield('style')