@extends('layouts.app')

@section('title', 'VIP Member — Kopi Classic')

@section('content')
<section class="max-w-6xl mx-auto px-4 pt-8 pb-16">
    <div class="max-w-2xl mb-6">
        <h1 class="text-xl md:text-2xl font-semibold mb-2">VIP Member</h1>
        <p class="text-sm text-stone-600">
            Program loyalti untuk kamu yang sering pesan kopi. Kumpulkan poin, tukarkan dengan benefit spesial.
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-4 md:gap-6 mb-8">
        <div class="card-surface p-4 space-y-2">
            <h2 class="text-sm font-semibold text-stone-900">Free upgrade size</h2>
            <p class="text-xs text-stone-600">
                Tukarkan poinmu untuk upgrade dari Regular ke Large tanpa biaya tambahan.
            </p>
        </div>
        <div class="card-surface p-4 space-y-2">
            <h2 class="text-sm font-semibold text-stone-900">Menu early access</h2>
            <p class="text-xs text-stone-600">
                Coba menu baru beberapa hari lebih dulu dibanding pelanggan lain.
            </p>
        </div>
        <div class="card-surface p-4 space-y-2">
            <h2 class="text-sm font-semibold text-stone-900">Hadiah ulang tahun</h2>
            <p class="text-xs text-stone-600">
                Dapatkan minuman gratis atau diskon spesial di bulan ulang tahunmu.
            </p>
        </div>
    </div>

    <div class="card-surface p-4 md:p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-brand-50">
        <div class="space-y-1">
            <h2 class="text-lg font-semibold text-brand-800">Gabung VIP sekarang</h2>
            <p class="text-sm text-brand-900/90">
                Cukup daftar dengan nomor HP aktif, lalu mulai kumpulkan poin dari setiap transaksi.
            </p>
        </div>
        <a href="{{ route('download.app') }}" class="btn-primary">
            Daftar lewat aplikasi
        </a>
    </div>
</section>
@endsection
