@extends('layouts.app')

@section('title', 'Order Kopi — Kopi Classic')

@section('content')
<section
    x-data="orderPage()"
    class="max-w-6xl mx-auto px-4 pt-6 pb-24 md:pb-16"
>
    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-400/60 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-5 md:mb-7 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-lg md:text-2xl font-semibold tracking-tight">
                Order minuman
            </h1>
            <p class="text-xs md:text-sm text-stone-600 mt-1">
                Pilih minuman, atur ukuran, level gula & es, lalu tambahkan topping favoritmu.
            </p>
        </div>
        <div class="hidden md:flex text-[11px] items-center gap-2 text-stone-500">
            <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
            Estimasi pickup 10–15 menit (dummy)
        </div>
    </div>

    <div class="grid md:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)] gap-4 md:gap-6 items-start">
        {{-- LIST MINUMAN --}}
        <div class="card-surface p-3 md:p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-stone-900">Pilih minuman</h2>
                <span class="text-[11px] text-stone-500">
                    Tap salah satu untuk custom
                </span>
            </div>

            <div class="max-h-[380px] md:max-h-[420px] overflow-y-auto pr-1 space-y-2">
                @foreach($drinks as $drink)
                    <button
                        type="button"
                        class="w-full rounded-2xl border px-3 py-3 text-left text-sm transition flex gap-3 items-start
                               border-neutral-200 bg-white hover:border-brand-500/70 hover:bg-brand-50/70"
                        :class="drink && drink.id === {{ $drink['id'] }} ? 'border-brand-600 bg-brand-50' : ''"
                        @click="selectDrink({!! json_encode($drink) !!})"
                    >
                        <div class="flex-1 space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-stone-900">
                                    {{ $drink['name'] }}
                                </span>
                                @if(!empty($drink['tag']))
                                    <span class="px-2 py-0.5 rounded-full bg-neutral-100 border border-neutral-200 text-[10px] text-stone-700">
                                        {{ $drink['tag'] }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-[11px] text-stone-600">
                                {{ $drink['description'] }}
                            </p>
                        </div>
                        <div class="text-xs font-semibold text-brand-700 whitespace-nowrap">
                            Rp {{ number_format($drink['base_price'], 0, ',', '.') }}
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- FORM --}}
        <div class="card-surface p-3 md:p-4" :class="!drink ? 'opacity-70' : 'opacity-100'">
            <form action="{{ route('order.store') }}" method="POST" class="space-y-4 md:space-y-5" x-ref="form">
                @csrf

                {{-- Minuman terpilih --}}
                <div class="border-b border-neutral-200 pb-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="space-y-1">
                            <div class="text-[11px] font-semibold text-stone-500 uppercase tracking-[0.18em]">
                                Minuman dipilih
                            </div>
                            <div class="text-sm font-semibold text-stone-900" x-text="drink?.name || 'Belum dipilih'"></div>
                            <div class="text-[11px] text-stone-500" x-show="drink">
                                Base price:
                                <span x-text="formatCurrency(drink.base_price)"></span>
                            </div>
                        </div>
                        <input type="hidden" name="drink_id" x-bind:value="drink?.id">
                        <span x-show="!drink" class="text-[11px] text-stone-400 italic">
                            Pilih minuman di sebelah kiri
                        </span>
                    </div>
                </div>

                {{-- Ukuran --}}
                <div>
                    <label class="text-xs font-semibold text-stone-800 mb-2 block">
                        Ukuran
                    </label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($sizes as $size)
                            <label class="flex-1 min-w-[100px]">
                                <input
                                    type="radio"
                                    name="size"
                                    value="{{ $size['id'] }}"
                                    x-model="size"
                                    class="peer hidden"
                                >
                                <div class="rounded-2xl border border-neutral-200 bg-white px-3 py-2.5 text-xs flex flex-col gap-0.5 cursor-pointer
                                            peer-checked:border-brand-600 peer-checked:bg-brand-50">
                                    <span class="font-medium text-stone-900">{{ $size['label'] }}</span>
                                    <span class="text-[11px] text-stone-500">
                                        @if($size['extra_price'] > 0)
                                            + Rp {{ number_format($size['extra_price'], 0, ',', '.') }}
                                        @else
                                            Harga dasar
                                        @endif
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Gula & es --}}
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="font-semibold text-stone-800 mb-1 block">Level gula</label>
                        <select name="sugar" x-model="sugar"
                                class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs">
                            @foreach($sugarLevels as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold text-stone-800 mb-1 block">Level es</label>
                        <select name="ice" x-model="ice"
                                class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs">
                            @foreach($iceLevels as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Topping --}}
                <div>
                    <label class="text-xs font-semibold text-stone-800 mb-1 block">
                        Topping (opsional)
                    </label>
                    <div class="flex flex-wrap gap-2 text-xs">
                        @foreach($toppings as $topping)
                            <label class="inline-flex items-center gap-2 rounded-2xl border border-neutral-200 bg-white px-3 py-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="toppings[]"
                                    value="{{ $topping['id'] }}"
                                    x-on:change="toggleTopping('{{ $topping['id'] }}', {{ $topping['price'] }})"
                                    class="rounded border-neutral-300 text-brand-600 focus:ring-brand-500/70"
                                >
                                <div>
                                    <div class="font-medium text-stone-900">{{ $topping['label'] }}</div>
                                    <div class="text-[11px] text-stone-500">
                                        + Rp {{ number_format($topping['price'], 0, ',', '.') }}
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Qty + nama --}}
                <div class="grid grid-cols-[80px_minmax(0,1fr)] gap-3 text-xs">
                    <div>
                        <label class="font-semibold text-stone-800 mb-1 block">Qty</label>
                        <input type="number" name="qty" x-model.number="qty" min="1"
                               class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="font-semibold text-stone-800 mb-1 block">
                            Nama di cup (opsional)
                        </label>
                        <input type="text" name="customer_name"
                               class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs"
                               placeholder="contoh: Yuda">
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="text-xs">
                    <label class="font-semibold text-stone-800 mb-1 block">
                        Catatan untuk barista (opsional)
                    </label>
                    <textarea
                        name="notes"
                        rows="2"
                        class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs resize-none"
                        placeholder="contoh: es sedikit, tanpa whipped cream, dsb."
                    ></textarea>
                </div>

                {{-- Total (desktop) --}}
                <div class="hidden md:flex items-center justify-between border-t border-neutral-200 pt-3 text-xs">
                    <div class="text-stone-500">
                        Estimasi total<br>
                        <span class="text-[11px]">
                            Harga final dapat berbeda di gerai (dummy).
                        </span>
                    </div>
                    <div class="text-right">
                        <div class="text-[11px] text-stone-500">Total</div>
                        <div class="text-base font-semibold text-brand-700" x-text="formatCurrency(totalPrice())"></div>
                    </div>
                </div>

                <button
                    type="submit"
                    class="hidden md:inline-flex btn-primary w-full justify-center text-sm"
                    :class="!drink ? 'opacity-60 cursor-not-allowed' : ''"
                    :disabled="!drink"
                >
                    Tambah ke keranjang (dummy)
                </button>
            </form>
        </div>
    </div>

    {{-- STICKY BOTTOM (MOBILE) --}}
    <div class="md:hidden fixed bottom-4 inset-x-0 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="rounded-2xl border border-neutral-200 bg-white/95 backdrop-blur-xl px-4 py-3 flex items-center justify-between text-xs shadow-md">
                <div>
                    <div class="text-[11px] text-stone-500">Total</div>
                    <div class="text-base font-semibold text-brand-700" x-text="formatCurrency(totalPrice())"></div>
                </div>
                <button
                    type="button"
                    class="btn-primary text-xs px-4 py-2"
                    :class="!drink ? 'opacity-60 cursor-not-allowed' : ''"
                    :disabled="!drink"
                    @click="$refs.form.submit()"
                >
                    Tambah pesanan
                </button>
            </div>
        </div>
    </div>
</section>

<script>
    function orderPage() {
        return {
            drink: null,
            size: 'r',
            sugar: 'normal',
            ice: 'normal',
            toppings: [],
            qty: 1,

            selectDrink(drink) {
                this.drink = drink;
            },

            toggleTopping(id, price) {
                const exists = this.toppings.find(t => t.id === id);
                if (exists) {
                    this.toppings = this.toppings.filter(t => t.id !== id);
                } else {
                    this.toppings.push({ id, price });
                }
            },

            totalPrice() {
                if (!this.drink) return 0;

                let total = this.drink.base_price;

                if (this.size === 'l') {
                    total += 3000;
                }

                this.toppings.forEach(t => {
                    total += t.price;
                });

                total *= this.qty || 1;

                return total;
            },

            formatCurrency(value) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0,
                }).format(value || 0);
            }
        }
    }
</script>
@endsection
