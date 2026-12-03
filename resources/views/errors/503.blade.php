@extends('errors.layout')

@section('title', '503 - Sedang dalam Pemeliharaan | Sungreen')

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
        <span class="font-sans text-mono-md">503 • MAINTENANCE</span>
      </span>

      <div class="flex flex-col gap-gutter-md">
        <h1 class="font-sans text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">503 - Sedang dalam Pemeliharaan</h1>
        <p class="font-sans text-body-lg text-light-on-surface-variant text-pretty max-w-prose">Kami sedang melakukan pemeliharaan rutin untuk meningkatkan kualitas layanan. Kami akan segera kembali.</p>
      </div>

      <div class="flex flex-wrap items-center gap-gutter-md">
        <button type="button" onclick="window.location.reload()" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-btn bg-light-primary text-light-on-primary font-sans text-label-lg transition-colors duration-150 ease-out hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
          <span>Muat Ulang Halaman</span>
        </button>

        <a href="https://wa.me/6285776582728" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-btn border border-light-primary bg-light-surface-container-lowest text-light-primary font-sans text-label-lg transition-colors duration-150 ease-out hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">support_agent</span>
          <span>Hubungi Kami</span>
        </a>
      </div>

      <div class="w-full pt-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-md">
        <span class="font-sans text-label-md text-light-on-surface-variant tracking-wider uppercase">Hubungi CS</span>
        <div class="flex flex-wrap items-center gap-gutter-lg">
          <a href="https://wa.me/6285776582728" target="_blank" rel="noopener" class="inline-flex items-center gap-gutter-xs font-sans text-body-sm text-light-primary hover:underline">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">chat</span>
            <span>WhatsApp</span>
          </a>
          {{-- <a href="mailto:support@sungreen.id" class="inline-flex items-center gap-gutter-xs font-sans text-body-sm text-light-primary hover:underline">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">mail</span>
            <span>Email</span>
          </a> --}}
        </div>
      </div>
    </div>

    <div class="lg:col-span-5">
      <div class="rounded-card bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm shadow-sm">
        <img src="{{ asset('img/errors/sungreen-503.jpg') }}"
             alt="Ilustrasi 3D petani dan teknisi Sungreen merenovasi dan menyiram tanaman di dalam greenhouse modern"
             class="w-full aspect-4/3 object-cover rounded-img">
      </div>
    </div>

  </div>
</main>
@endsection