{{-- @extends('errors.layout')

@section('title', '404 - Halaman Tidak Ditemukan | Sungreen')

@section('content')
<main class="relative bg-light-surface overflow-hidden px-gutter-xl pt-32 pb-section flex-1 flex items-center">

  <svg class="absolute -top-12 -left-12 w-64 h-64 text-light-primary opacity-5 pointer-events-none select-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
    <path d="M40 160C40 90 90 40 160 40C160 110 110 160 40 160Z" stroke="currentColor" stroke-width="2"></path>
    <path d="M40 160L135 65" stroke="currentColor" stroke-width="1.5"></path>
    <path d="M75 125L75 85M105 95L105 60M75 125L115 125" stroke="currentColor" stroke-width="1.5"></path>
  </svg>
  <svg class="absolute -bottom-12 -right-12 w-72 h-72 text-deep-teal opacity-5 pointer-events-none select-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
    <path d="M160 160C90 160 40 110 40 40C110 40 160 90 160 160Z" stroke="currentColor" stroke-width="2"></path>
    <path d="M160 160L65 65" stroke="currentColor" stroke-width="1.5"></path>
  </svg>

  <div class="relative z-10 w-full max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">

    <div class="lg:col-span-7 flex flex-col items-start gap-gutter-lg">

      <span role="status" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-amber-surface text-on-amber-surface border border-amber-accent">
        <span class="w-2 h-2 rounded-full bg-amber-accent" aria-hidden="true"></span>
        <span class="font-mono text-mono-md">ERROR 404 • NOT FOUND</span>
      </span>

      <div class="flex flex-col gap-gutter-md">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">404 - Halaman Tidak Ditemukan</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">Maaf, halaman yang Anda cari tidak ada atau telah berpindah.</p>
      </div>

      <div class="flex flex-wrap items-center gap-gutter-md">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-md bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">home</span>
          <span>Kembali ke Beranda</span>
        </a>

        <a href="{{ route('products') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-md border border-light-primary bg-light-surface-container-lowest text-light-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
          <span>Cari Produk</span>
        </a>
      </div>

      <div class="w-full pt-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-md">
        <span class="font-label text-label-md text-light-on-surface-variant tracking-wider uppercase">Tautan Cepat</span>
        <div class="flex flex-wrap items-center gap-gutter-lg">
          @foreach ([
            'Beranda' => route('home'),
            'Profil'  => route('about'),
            'Produk'  => route('products'),
            'Kontak'  => route('contact'),
          ] as $label => $link)
            <a href="{{ $link }}" class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-light-primary hover:underline">
              <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
              <span>{{ $label }}</span>
            </a>
          @endforeach
        </div>
      </div>
    </div>

    <div class="lg:col-span-5">
      <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm shadow-sm">
        <img src="{{ asset('img/errors/sunggren-403.jpg') }}"
             alt="Ilustrasi 3D petani Sungreen mencari dengan kaca pembesar di antara pot tanaman kosong di dalam greenhouse"
             class="w-full aspect-[4/3] object-cover rounded-lg">
      </div>
    </div>

  </div>
</main>
@endsection --}}