<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Sungreen')</title>

  <link href="https://fonts.googleapis.com/css2?family=Alata&family=Instrument+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js','resources/css/error.css'])
</head>
<body class="flex flex-col min-h-screen"  
    x-data="{ scrolledPage: false, open: false }"
    @scroll.window="scrolledPage = (window.pageYOffset > 300)"
    @keydown.escape.window="open = false"
    :class="{ 'overflow-hidden': open }">

  <nav class="nav {{ request()->routeIs('home') || request()->routeIs('about') ? 'transparent' : '' }}" :class="{ 'scrolled': scrolledPage }">
        <div class="nav-container">

            <!-- Logo -->
            <a href="{{ route('home') }}">
                <img src="{{ asset('img/logo-white.png') }}" alt="Logo" class="h-8 md:h-12">
            </a>

            <!-- Menu -->
            <div
                x-data="{ activeIndex: null, currentActive: null}"
                x-init="
                    $nextTick(() => {
                        {{-- timeout --}}
                        setTimeout(() => {
                            const activeItem = $el.querySelector('.nav-item.active');
                            if (activeItem) {
                                activeIndex = Array.from($el.querySelectorAll('.nav-item')).indexOf(activeItem);
                                currentActive = activeItem;

                                const indicator = $refs.indicator;
                                indicator.style.left = activeItem.offsetLeft + 'px';
                                indicator.style.width = activeItem.offsetWidth + 'px';
                            }
                        }, 250);
                    });

                    $watch('activeIndex', value => {
                        const indicator = $refs.indicator;
                        const activeItem = $el.querySelectorAll('.nav-item')[value];
                        if (activeItem) {
                            indicator.style.left = activeItem.offsetLeft + 'px';
                            indicator.style.width = activeItem.offsetWidth + 'px';
                        }
                    });
                "
                class="hidden md:flex nav-menu"
                @mouseleave="activeIndex = currentActive ? Array.from($el.querySelectorAll('.nav-item')).indexOf(currentActive) : null"
                >
                <a @mouseover="activeIndex = 0" @click="currentActive = $el" href="{{ route('home') }}" class="nav-item {{ activeRoute('home') }}">Home</a>
                <a @mouseover="activeIndex = 1" @click="currentActive = $el" href="{{ route('about') }}" class="nav-item {{ activeRoute('about') }}">Profil</a>
                <a @mouseover="activeIndex = 2" @click="currentActive = $el" href="{{ route('products') }}" class="nav-item {{ activeRoute('products') }}">Produk</a>
                <a @mouseover="activeIndex = 3" @click="currentActive = $el" href="{{ route('gallery') }}" class="nav-item {{ activeRoute('gallery') }}">Galeri</a>
                <a @mouseover="activeIndex = 4" @click="currentActive = $el" href="{{ route('contact') }}" class="nav-item {{ activeRoute('contact') }}">Hubungi Kami</a>

                <span
                    x-ref="indicator"
                    x-cloak
                    x-show="activeIndex !== null"
                    style="width: var(--nav-item-width)"
                    class="-top-4 left-0 absolute bg-secondary rounded-xl h-1 transition-all duration-300"></span>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="md:hidden flex nav-toggle" @click="open = !open">
                <span :class="{ 'rotate-45 translate-y-1.5': open }"></span>
                <span :class="{ 'opacity-0': open }"></span>
                <span :class="{ '-rotate-45 -translate-y-1.5': open }"></span>
            </div>
        </div>
    </nav>

    <!-- Mobile Overlay Menu -->
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-200 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="md:hidden top-0 right-0 bottom-0 left-0 z-40 fixed bg-dark/95 backdrop-blur-sm"
        @click.self="open = false"
    >
        <div class="flex flex-col gap-6 px-6 pt-28 min-h-full text-center">
            <a href="{{ route('home') }}" class="font-bold text-white text-xl uppercase tracking-wide" @click="open = false">Home</a>
            <a href="{{ route('about') }}" class="font-bold text-white text-xl uppercase tracking-wide" @click="open = false">Profil</a>
            <a href="{{ route('products') }}" class="font-bold text-white text-xl uppercase tracking-wide" @click="open = false">Produk</a>
            <a href="{{ route('gallery') }}" class="font-bold text-white text-xl uppercase tracking-wide" @click="open = false">Galeri</a>
            <a href="{{ route('contact') }}" class="font-bold text-white text-xl uppercase tracking-wide" @click="open = false">Hubungi Kami</a>
        </div>
    </div>

  @yield('content')

   <footer class="flex flex-col items-center bg-dark px-2 md:px-0 py-8">
    <div x-data="{hovered: false}" class="fixed bottom-4 right-7 md:right-8 z-30">
        <a href="https://wa.me/6285776582728" @mouseover="hovered = true" @mouseleave="hovered = false">
        <img class="w-12 h-12 md:w-14 md:h-14 drop-shadow-xl hover:scale-110 transition-transform" 
             src="{{asset ('img/icons/whatsapp.png')}}" 
             alt="whatsapp-image">
      </a>
      <div x-cloak :class="hovered === true ? 'right-20 opacity-100 visible' : 'right-16 opacity-0 invisible'" class="transition-all duration-300 ease-in-out absolute hidden top-1/2 -translate-y-1/2 bg-white shadow-xl rounded-full w-max px-4 py-2 sm:block">
            <p class="text-sm">Need help? <span class="font-bold text-primary">+62 577-658-2728</span></p>
        </div>
        </div>     
        <img src="{{ asset('img/logo-white.png') }}" alt="Logo" class="mb-4 max-w-[200px] md:max-w-full md:h-18">
        <p class="text-white text-sm md:text-left text-center">&copy; {{ date('Y') }} Sungreen. All Rights Reserved. Design by designcub3.com</p>
    </footer>

</body>
</html>