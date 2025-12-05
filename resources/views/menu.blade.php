@extends('layouts.app')

@section('title', 'Menu Minuman — Kopi Classic')

@section('content')
<section
    x-data="menuPage(@js($categories))"
    class="max-w-6xl mx-auto px-4 pt-8 pb-20 md:pb-16"
>
    <div class="mb-6 flex flex-col md:flex-row md:items-end md:justify-between gap-3">
        <div class="space-y-1">
            <h1 class="text-xl md:text-2xl font-semibold">Menu minuman</h1>
            <p class="text-xs md:text-sm text-stone-600">
                Kopi, non-kopi, dan teh pilihan. Harga dapat berbeda di tiap gerai (dummy).
            </p>
        </div>
        <a href="{{ route('order.index') }}" class="btn-primary text-xs px-4 py-2 self-start md:self-auto">
            Order sekarang
        </a>
    </div>

    {{-- Tabs kategori --}}
    <div class="mb-5">
        <div class="inline-flex rounded-full bg-white border border-neutral-200 p-1 text-[11px] md:text-xs overflow-x-auto max-w-full">
            <button
                type="button"
                class="px-3 py-1.5 rounded-full whitespace-nowrap"
                :class="activeCategory === 'all' ? 'bg-brand-600 text-white shadow shadow-brand-600/40' : 'text-stone-700'"
                @click="activeCategory = 'all'"
            >
                All
            </button>

            <template x-for="(cat, key) in categories" :key="key">
                <button
                    type="button"
                    class="px-3 py-1.5 rounded-full whitespace-nowrap"
                    :class="activeCategory === key ? 'bg-brand-600 text-white shadow shadow-brand-600/40' : 'text-stone-700'"
                    @click="activeCategory = key"
                    x-text="cat.label"
                ></button>
            </template>
        </div>
    </div>

    {{-- Grid menu --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4">
        <template x-for="item in filteredItems()" :key="item.id">
            <div class="card-surface p-3 md:p-4 flex flex-col justify-between">
                <div>
                    <div class="w-full aspect-[3/4] rounded-xl bg-neutral-200/80 mb-2 overflow-hidden">
                        <img
                            :src="item.category === 'signature'
                                ? '{{ asset('images/drink-coffee.png') }}'
                                : (item.category === 'coffee'
                                    ? '{{ asset('images/drink-coffee.png') }}'
                                    : (item.category === 'non_coffee'
                                        ? '{{ asset('images/drink-noncoffee.png') }}'
                                        : '{{ asset('images/drink-tea.png') }}'))"
                            :alt="item.name"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <div class="flex items-start justify-between gap-2 mb-1">
                        <h2 class="text-sm font-semibold text-stone-900 line-clamp-2" x-text="item.name"></h2>
                        <span class="px-2 py-0.5 rounded-full bg-neutral-100 border border-neutral-200 text-[10px]" x-text="item.tag"></span>
                    </div>
                    <p class="text-[11px] text-stone-600 line-clamp-3" x-text="item.description"></p>
                </div>

                <div class="mt-3 flex items-center justify-between text-xs">
                    <div>
                        <div class="text-[11px] text-stone-500">Mulai dari</div>
                        <div class="text-sm font-semibold text-brand-700" x-text="formatCurrency(item.price)"></div>
                    </div>
                    <a href="{{ route('order.index') }}"
                       class="inline-flex items-center justify-center px-3 py-1.5 rounded-full border border-brand-600 bg-brand-50 text-[11px] text-brand-700 hover:bg-brand-100">
                        Order
                    </a>
                </div>
            </div>
        </template>
    </div>

    <div class="mt-6 text-center text-xs text-stone-500" x-show="filteredItems().length === 0">
        Belum ada minuman di kategori ini.
    </div>
</section>

<script>
    function menuPage(categories) {
        const items = [];
        Object.keys(categories).forEach(key => {
            const cat = categories[key];
            (cat.items || []).forEach(item => {
                items.push({
                    ...item,
                    category: key,
                });
            });
        });

        return {
            categories,
            activeCategory: 'all',
            items,

            filteredItems() {
                if (this.activeCategory === 'all') {
                    return this.items;
                }
                return this.items.filter(i => i.category === this.activeCategory);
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
