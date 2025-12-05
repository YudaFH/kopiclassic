@extends('layouts.app')

@section('title', 'Kopi Classic — Sehari-hari Lebih Nikmat')

@section('content')
    {{-- HERO: video lokal hero-coffee.mp4 --}}
    <section class="relative bg-black text-white">
        <video
            autoplay
            muted
            loop
            playsinline
            class="w-full h-[60vh] md:h-[80vh] object-cover"
        >
            <source src="{{ asset('images/hero-coffee.mp4') }}" type="video/mp4">
            Browser kamu tidak mendukung video.
        </video>

        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-black/20"></div>

        <div class="absolute inset-0 max-w-6xl mx-auto px-4 py-10 md:py-0 flex flex-col md:flex-row items-center gap-8">
            <div class="flex-1 space-y-4 md:space-y-6">
                <p class="pill bg-black/40 border-white/40 text-[11px] text-white">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    Pesan kopi klasik dengan cara modern
                </p>

                <h1 class="font-serif text-3xl md:text-5xl leading-tight">
                    Secangkir kopi,<br>
                    <span class="italic text-amber-200">untuk setiap cerita kamu.</span>
                </h1>

                <p class="text-sm md:text-base text-neutral-100/90">
                    Pesan kopi favoritmu langsung dari web: pilih ukuran, level gula, es, dan topping.
                    Rasa tetap klasik, cara pesannya se-modern aplikasi.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('order.index') }}" class="btn-primary">
                        Mulai order sekarang
                    </a>
                    <a href="{{ route('menu') }}" class="text-sm text-neutral-100 hover:text-amber-100 underline underline-offset-4">
                        Lihat menu lengkap
                    </a>
                </div>

                <div class="flex flex-wrap gap-4 text-[11px] text-neutral-100/80 pt-2">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/drink-coffee.png') }}" class="h-8 w-8 rounded-full object-cover" alt="">
                        <span>Single origin & house blend pilihan (dummy).</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/howto-2.png') }}" class="h-8 w-8 rounded-full object-cover" alt="">
                        <span>Diracik barista yang terlatih.</span>
                    </div>
                </div>
            </div>

            {{-- Foto tambahan di kanan (desktop) --}}
            
            </div>
        </div>
    </section>

    {{-- SIGNATURE DRINKS --}}
    <section class="max-w-6xl mx-auto px-4 pt-10 md:pt-14">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-lg md:text-xl font-semibold">Signature of the day</h2>
                <p class="text-xs md:text-sm text-stone-600">
                    Minuman yang paling sering dipesan hari ini (dummy).
                </p>
            </div>
            <a href="{{ route('menu') }}" class="text-xs md:text-sm text-brand-700 hover:text-brand-600 underline underline-offset-4">
                Lihat seluruh menu
            </a>
        </div>

        <div class="flex gap-4 overflow-x-auto pb-1">
            @foreach($featuredDrinks as $drink)
                <div class="min-w-[190px] md:min-w-[220px] card-surface p-3 flex flex-col justify-between">
                    <div>
                        <div class="w-full aspect-[3/4] rounded-xl bg-neutral-200/80 mb-2 overflow-hidden">
                            <img
                                src="{{ asset('images/drink-coffee.png') }}"
                                alt="{{ $drink['name'] }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900">{{ $drink['name'] }}</h3>
                        <div class="mt-1 flex flex-wrap gap-1">
                            @foreach($drink['tags'] as $tag)
                                <span class="px-2 py-0.5 rounded-full bg-neutral-100 border border-neutral-200 text-[10px]">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between text-xs">
                        <span class="font-semibold text-brand-700">
                            Rp {{ number_format($drink['price'], 0, ',', '.') }}
                        </span>
                        <a href="{{ route('order.index') }}" class="text-[11px] text-brand-700 hover:text-brand-600 underline">
                            Order
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- OUR STORY + FOTO INTERIOR CAFE --}}
    <section class="max-w-6xl mx-auto px-4 pt-10 md:pt-14">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <div class="space-y-3">
                <h2 class="text-lg md:text-xl font-semibold">Cerita di balik Kopi Classic</h2>
                <p class="text-sm text-stone-700">
                    Kopi Classic lahir dari ide sederhana: menggabungkan rasa kopi kekinian,
                    nuansa kedai klasik, dan kemudahan pemesanan lewat web atau aplikasi.
                </p>
                <p class="text-sm text-stone-700">
                    Kami ingin kamu bisa pesan dari kantor, kampus, atau rumah, tapi tetap merasa seolah-olah
                    lagi duduk di sudut kedai favoritmu.
                </p>
                <a href="{{ route('about') }}" class="text-sm text-brand-700 hover:text-brand-600 underline underline-offset-4">
                    Baca lebih banyak tentang kami
                </a>
            </div>

            <div class="relative">
                <img
                    src="{{ asset('images/story-cafe.png') }}"
                    alt="Interior cafe"
                    class="w-full rounded-3xl border border-neutral-200 object-cover"
                >
                <div class="absolute -bottom-4 right-4 card-surface px-3 py-2 text-[11px] text-stone-700 bg-white/95">
                    Foto inspirasi interior (dummy).
                </div>
            </div>
        </div>
    </section>

    {{-- CARA ORDER --}}
    <section class="max-w-6xl mx-auto px-4 pt-10 md:pt-14">
        <div class="mb-6 text-center">
            <h2 class="text-lg md:text-xl font-semibold">Cara order Kopi Classic</h2>
            <p class="text-xs md:text-sm text-stone-600">
                Dibuat sesimpel mungkin, mirip aplikasi minuman.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-4 md:gap-6 text-sm">
            <div class="card-surface p-4 space-y-2 text-center">
                <img src="{{ asset('images/howto-1.png') }}" class="mx-auto rounded-full object-cover h-20 w-20 mb-2" alt="">
                <h3 class="font-semibold">1. Pilih minuman</h3>
                <p class="text-xs text-stone-600">
                    Buka halaman <span class="font-semibold">Menu</span> atau langsung ke <span class="font-semibold">Order</span>, lalu pilih minuman yang kamu mau.
                </p>
            </div>
            <div class="card-surface p-4 space-y-2 text-center">
                <img src="{{ asset('images/howto-2.png') }}" class="mx-auto rounded-full object-cover h-20 w-20 mb-2" alt="">
                <h3 class="font-semibold">2. Custom sesuka kamu</h3>
                <p class="text-xs text-stone-600">
                    Atur ukuran, level gula, es, dan topping. Tambahkan nama di cup kalau mau.
                </p>
            </div>
            <div class="card-surface p-4 space-y-2 text-center">
                <img src="{{ asset('images/howto-3.png') }}" class="mx-auto rounded-full object-cover h-20 w-20 mb-2" alt="">
                <h3 class="font-semibold">3. Ambil di gerai</h3>
                <p class="text-xs text-stone-600">
                    Datang ke gerai, tunjukkan nama atau kode pesanan, dan kopi kamu siap diambil.
                </p>
            </div>
        </div>
    </section>

    {{-- APP & VIP --}}
    <section class="max-w-6xl mx-auto px-4 pt-10 md:pt-14 pb-14 md:pb-16 space-y-6">
        <div class="card-surface p-4 md:p-6 grid md:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)] gap-6 items-center">
            <div class="space-y-2">
                <h2 class="text-lg font-semibold">Pesan lebih cepat lewat aplikasi</h2>
                <p class="text-sm text-stone-700">
                    Simpan pesanan favoritmu, lihat promo, dan kumpulkan poin setiap kali beli kopi.
                </p>
                <div class="flex flex-wrap items-center gap-3 text-xs mt-3">
                    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-neutral-300 bg-black text-white">
                        <span></span>
                        <span class="text-left">
                            Download on the<br>
                            <span class="font-semibold">App Store</span>
                        </span>
                    </a>
                    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-neutral-300 bg-white">
                        <span>▶</span>
                        <span class="text-left">
                            Get it on<br>
                            <span class="font-semibold">Google Play</span>
                        </span>
                    </a>
                </div>
            </div>
            <div class="flex justify-center">
                <img
                    src="{{ asset('images/app-mockup.png') }}"
                    alt="Mockup app"
                    class="h-64 md:h-72 rounded-[2rem] border border-neutral-200 object-cover shadow-lg"
                >
            </div>
        </div>

        <div class="card-surface p-4 md:p-6 grid md:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)] gap-6 items-center bg-brand-50">
            <div class="space-y-1">
                <h2 class="text-lg font-semibold text-brand-800">Jadi VIP Member</h2>
                <p class="text-sm text-brand-900/90">
                    Dapatkan free upgrade size, early access menu baru, dan kejutan spesial di hari ulang tahunmu.
                </p>
                <a href="{{ route('vip') }}" class="inline-flex text-sm text-brand-800 hover:text-brand-700 underline underline-offset-4 mt-2">
                    Lihat benefit lengkap
                </a>
            </div>
            <div class="flex justify-center">
                <img
                    src="{{ asset('images/vip-card.png') }}"
                    alt="VIP card"
                    class="h-52 md:h-60 rounded-3xl border border-brand-200 object-cover shadow-lg"
                >
            </div>
        </div>
    </section>
@endsection
