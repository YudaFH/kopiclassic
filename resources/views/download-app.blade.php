@extends('layouts.app')

@section('title', 'Download App — Kopi Classic')

@section('content')
<section class="max-w-6xl mx-auto px-4 pt-8 pb-16 space-y-8">
    <div class="grid md:grid-cols-2 gap-8 items-center">
        <div class="space-y-3">
            <h1 class="text-xl md:text-2xl font-semibold">Download aplikasi Kopi Classic</h1>
            <p class="text-sm text-stone-700">
                Simpan pesanan favorit, lihat promo, kumpulkan poin, dan bayar tanpa ribet.
            </p>
            <ul class="space-y-1 text-sm text-stone-700">
                <li>• Riwayat pesanan lengkap.</li>
                <li>• Notifikasi ketika pesanan siap diambil.</li>
                <li>• Reward & poin VIP langsung dari app.</li>
            </ul>
        </div>

        <div class="card-surface p-4 md:p-6 space-y-4">
            <h2 class="text-sm font-semibold text-stone-900">Tersedia di:</h2>
            <div class="flex flex-wrap gap-3 text-xs">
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
            <p class="text-[11px] text-stone-500">
                Link di atas dummy. Nanti bisa diganti ke link store asli.
            </p>
        </div>
    </div>
</section>
@endsection
