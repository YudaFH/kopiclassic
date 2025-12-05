@extends('layouts.app')

@section('title', 'Tentang Kami — Kopi Classic')

@section('content')
<section class="max-w-6xl mx-auto px-4 pt-8 pb-16 space-y-8">
    <div class="max-w-3xl space-y-3">
        <h1 class="text-xl md:text-2xl font-semibold">Tentang Kopi Classic</h1>
        <p class="text-sm text-stone-700">
            Kopi Classic adalah brand fiktif untuk latihan, terinspirasi dari kedai kopi modern seperti Kopi Kenangan,
            tapi dengan nuansa visual yang lebih klasik dan hangat.
        </p>
        <p class="text-sm text-stone-700">
            Kami percaya, secangkir kopi yang enak tidak harus rumit, dan teknologi seharusnya membuat pengalaman
            minum kopi jadi lebih simple — bukan sebaliknya.
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        <div class="card-surface p-4 space-y-1">
            <h2 class="text-sm font-semibold text-stone-900">Misi</h2>
            <p class="text-xs text-stone-600">
                Membawa rasa kopi berkualitas ke lebih banyak orang, dengan cara pemesanan yang mudah dan transparan.
            </p>
        </div>
        <div class="card-surface p-4 space-y-1">
            <h2 class="text-sm font-semibold text-stone-900">Visi</h2>
            <p class="text-xs text-stone-600">
                Menjadi pilihan utama kopi harian generasi produktif di Indonesia.
            </p>
        </div>
        <div class="card-surface p-4 space-y-1">
            <h2 class="text-sm font-semibold text-stone-900">Nilai</h2>
            <p class="text-xs text-stone-600">
                Konsistensi, keramahan, dan keberpihakan pada kualitas bahan baku.
            </p>
        </div>
    </div>
</section>
@endsection
