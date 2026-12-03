@extends('errors.layout')

@section('title', '403 - Akses Dibatasi | Sungreen')

@section('content')
<main class="relative bg-light-surface overflow-hidden px-gutter-xl pt-32 pb-section flex-1 flex items-center">

  <svg class="absolute -top-12 -left-12 w-64 h-64 text-light-primary opacity-5 pointer-events-none select-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
    <path d="M40 160C40 90 90 40 160 40C160 110 110 160 40 160Z" stroke="currentColor" stroke-width="2"></path>
    <path d="M40 160L135 65" stroke="currentColor" stroke-width="1.5"></path>
  </svg>
  <svg class="absolute -bottom-12 -right-12 w-72 h-72 text-deep-teal opacity-5 pointer-events-none select-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
    <path d="M160 160C90 160 40 110 40 40C110 40 160 90 160 160Z" stroke="currentColor" stroke-width="2"></path>
    <path d="M160 160L65 65" stroke="currentColor" stroke-width="1.5"></path>
  </svg>

  <div class="relative z-10 w-full max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">

    <div class="lg:col-span-7 flex flex-col items-start gap-gutter-lg">

      <span role="status" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-amber-surface text-on-amber-surface border border-amber-accent">
        <span class="w-2 h-2 rounded-full bg-amber-accent" aria-hidden="true"></span>
        <span class="font-sans text-mono-md">ERROR 403 • FORBIDDEN</span>
      </span>

      <div class="flex flex-col gap-gutter-md">
        <h1 class="font-sans text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">403 - Akses Dibatasi</h1>
        <p class="font-sans text-body-lg text-light-on-surface-variant text-pretty max-w-prose">Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.</p>
      </div>

      <div class="flex flex-wrap items-center gap-gutter-md">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-btn bg-light-primary text-light-on-primary font-sans text-label-lg transition-colors duration-150 ease-out hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">home</span>
          <span>Kembali ke Beranda</span>
        </a>

        @if (Route::has('login'))
          <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-btn border border-light-primary bg-light-surface-container-lowest text-light-primary font-sans text-label-lg transition-colors duration-150 ease-out hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
            <span>Masuk / Login</span>
          </a>
        @else
          <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-btn border border-light-primary bg-light-surface-container-lowest text-light-primary font-sans text-label-lg transition-colors duration-150 ease-out hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">support_agent</span>
            <span>Hubungi Kami</span>
          </a>
        @endif
      </div>

      <div class="w-full pt-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-md">
        <span class="font-sans text-label-md text-light-on-surface-variant tracking-wider uppercase">Tautan Cepat</span>
        <div class="flex flex-wrap items-center gap-gutter-lg">
          @foreach ([
            'Beranda' => route('home'),
            'Profil'  => route('about'),
            'Bantuan' => route('contact'),
          ] as $label => $link)
            <a href="{{ $link }}" class="inline-flex items-center gap-gutter-xs font-sans text-body-sm text-light-primary hover:underline">
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
              <span>{{ $label }}</span>
            </a>
          @endforeach
        </div>
      </div>
    </div>

    <div class="lg:col-span-5">
      <div class="rounded-card bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm shadow-sm">
        <img src="{{ asset('img/errors/sungreen-403.jpg') }}"
             alt="Ilustrasi 3D petugas Sungreen menunjuk papan Dilarang Masuk di depan gerbang greenhouse yang terkunci gembok"
             class="w-full aspect-4/3 object-cover rounded-img">
      </div>
    </div>

  </div>
</main>
@endsection