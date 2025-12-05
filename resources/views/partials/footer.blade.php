<footer class="border-t border-neutral-200 bg-white mt-10">
    <div class="max-w-6xl mx-auto px-4 py-8 md:py-10">
        <div class="grid md:grid-cols-4 gap-6 text-xs md:text-sm text-stone-600">
            <div class="space-y-2">
                <div class="font-serif text-lg text-stone-900">
                    kopi<span class="text-brand-500">classic</span>
                </div>
                <p>
                    Kopi dan minuman non-kopi yang diracik untuk menemani kerja,
                    kuliah, dan momen santai kamu.
                </p>
            </div>

            <div class="space-y-2">
                <h3 class="font-semibold text-stone-900 text-sm">Menu</h3>
                <ul class="space-y-1">
                    <li><a href="{{ route('menu') }}" class="hover:text-brand-600">Lihat menu</a></li>
                    <li><a href="{{ route('order.index') }}" class="hover:text-brand-600">Order online</a></li>
                    <li><a href="{{ route('vip') }}" class="hover:text-brand-600">VIP Member</a></li>
                </ul>
            </div>

            <div class="space-y-2">
                <h3 class="font-semibold text-stone-900 text-sm">Perusahaan</h3>
                <ul class="space-y-1">
                    <li><a href="{{ route('about') }}" class="hover:text-brand-600">Tentang kami</a></li>
                    <li><a href="{{ route('career') }}" class="hover:text-brand-600">Karier</a></li>
                    <li><a href="#" class="hover:text-brand-600">Kebijakan privasi</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <h3 class="font-semibold text-stone-900 text-sm">Tetap terhubung</h3>
                <p>Ikuti kami di sosial media:</p>
                <div class="flex items-center gap-2">
                    <a href="#" class="h-8 w-8 rounded-full border border-neutral-300 flex items-center justify-center text-xs hover:border-brand-500 hover:text-brand-600">IG</a>
                    <a href="#" class="h-8 w-8 rounded-full border border-neutral-300 flex items-center justify-center text-xs hover:border-brand-500 hover:text-brand-600">TT</a>
                    <a href="#" class="h-8 w-8 rounded-full border border-neutral-300 flex items-center justify-center text-xs hover:border-brand-500 hover:text-brand-600">YT</a>
                </div>
                <p class="text-[11px] text-neutral-500">
                    &copy; {{ date('Y') }} Kopi Classic. Dummy website untuk latihan.
                </p>
            </div>
        </div>
    </div>
</footer>
