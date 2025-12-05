@extends('layouts.app')

@section('title', 'Karier — Kopi Classic')

@section('content')
<section class="max-w-6xl mx-auto px-4 pt-8 pb-16 space-y-6">
    <div class="max-w-3xl space-y-2">
        <h1 class="text-xl md:text-2xl font-semibold">Karier di Kopi Classic</h1>
        <p class="text-sm text-stone-700">
            Kami selalu mencari orang-orang yang passionate dengan kopi, hospitality, dan teknologi.
            Halaman ini masih dummy, tapi strukturnya bisa kamu sambungkan ke data lowongan beneran nanti.
        </p>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <div class="card-surface p-4 space-y-2">
            <h2 class="text-sm font-semibold text-stone-900">Barista (Full-time)</h2>
            <p class="text-xs text-stone-600">
                Lokasi: Jakarta, Bandung, Surabaya (dummy).  
                Tanggung jawab: meracik minuman, melayani customer, menjaga kebersihan bar.
            </p>
            <p class="text-[11px] text-stone-500">
                Kirim CV ke <span class="font-mono">career@kopiclassic.id</span>
            </p>
        </div>
        <div class="card-surface p-4 space-y-2">
            <h2 class="text-sm font-semibold text-stone-900">Product Designer (Web/App)</h2>
            <p class="text-xs text-stone-600">
                Bekerja sama dengan tim tech untuk mengembangkan pengalaman order kopi di web & aplikasi.
            </p>
            <p class="text-[11px] text-stone-500">
                Kirim portfolio ke <span class="font-mono">career@kopiclassic.id</span>
            </p>
        </div>
    </div>
</section>
@endsection
