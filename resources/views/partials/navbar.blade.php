<header
    x-data="{ open: false }"
    class="sticky top-0 z-40 border-b border-neutral-200 bg-white/95 backdrop-blur-md"
>
    <nav class="max-w-6xl mx-auto flex items-center justify-between px-4 py-3 gap-4">
        {{-- Logo kiri --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="font-serif text-xl md:text-2xl font-semibold tracking-tight">
                kopi<span class="text-brand-500">classic</span>
            </span>
        </a>

        {{-- Menu tengah (desktop) --}}
        <div class="hidden md:flex flex-1 justify-center">
            <div class="flex items-center gap-8 text-sm font-medium text-neutral-800">
                <a href="{{ route('home') }}"
                   class="hover:underline underline-offset-4 {{ request()->routeIs('home') ? 'underline' : '' }}">
                    Home
                </a>
                <a href="{{ route('menu') }}"
                   class="hover:underline underline-offset-4 {{ request()->routeIs('menu') ? 'underline' : '' }}">
                    Menu
                </a>
                <a href="{{ route('order.index') }}"
                   class="hover:underline underline-offset-4 {{ request()->routeIs('order.*') ? 'underline' : '' }}">
                    Order
                </a>
                <a href="{{ route('vip') }}"
                   class="hover:underline underline-offset-4 {{ request()->routeIs('vip') ? 'underline' : '' }}">
                    VIP
                </a>
                <a href="{{ route('about') }}"
                   class="hover:underline underline-offset-4 {{ request()->routeIs('about') ? 'underline' : '' }}">
                    About
                </a>
                <a href="{{ route('career') }}"
                   class="hover:underline underline-offset-4 {{ request()->routeIs('career') ? 'underline' : '' }}">
                    Career
                </a>
                <a href="{{ route('download.app') }}"
                   class="hover:underline underline-offset-4 {{ request()->routeIs('download.app') ? 'underline' : '' }}">
                    Download App
                </a>
            </div>
        </div>

        {{-- Tagline kanan (desktop) --}}
        <div class="hidden md:flex items-center gap-2 text-right">
            <span class="font-serif text-xs leading-tight">
                kopi untuk<br>
                <span class="italic text-brand-600">setiap cerita</span>
            </span>
        </div>

        {{-- Mobile burger --}}
        <div class="flex md:hidden items-center gap-2">
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-full border border-neutral-300 bg-white px-2.5 py-2"
                @click="open = !open"
            >
                <span class="sr-only">Toggle menu</span>
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </nav>

    {{-- Dropdown mobile --}}
    <div
        class="md:hidden border-t border-neutral-200 bg-white"
        x-show="open"
        x-cloak
    >
        <div class="max-w-6xl mx-auto px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('home') }}"
               class="block px-2 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-neutral-100 font-semibold' : 'hover:bg-neutral-50' }}">
                Home
            </a>
            <a href="{{ route('menu') }}"
               class="block px-2 py-2 rounded-lg {{ request()->routeIs('menu') ? 'bg-neutral-100 font-semibold' : 'hover:bg-neutral-50' }}">
                Menu
            </a>
            <a href="{{ route('order.index') }}"
               class="block px-2 py-2 rounded-lg {{ request()->routeIs('order.*') ? 'bg-neutral-100 font-semibold' : 'hover:bg-neutral-50' }}">
                Order
            </a>
            <a href="{{ route('vip') }}"
               class="block px-2 py-2 rounded-lg {{ request()->routeIs('vip') ? 'bg-neutral-100 font-semibold' : 'hover:bg-neutral-50' }}">
                VIP
            </a>
            <a href="{{ route('about') }}"
               class="block px-2 py-2 rounded-lg {{ request()->routeIs('about') ? 'bg-neutral-100 font-semibold' : 'hover:bg-neutral-50' }}">
                About
            </a>
            <a href="{{ route('career') }}"
               class="block px-2 py-2 rounded-lg {{ request()->routeIs('career') ? 'bg-neutral-100 font-semibold' : 'hover:bg-neutral-50' }}">
                Career
            </a>
            <a href="{{ route('download.app') }}"
               class="block px-2 py-2 rounded-lg {{ request()->routeIs('download.app') ? 'bg-neutral-100 font-semibold' : 'hover:bg-neutral-50' }}">
                Download App
            </a>
        </div>
    </div>
</header>
