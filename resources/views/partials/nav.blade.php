@php
    $menu = [
        'about' => 'About',
        'projects' => 'Projects',
        'experience' => 'Experience',
        'achievements' => 'Achievements',
        'contact' => 'Contact',
    ];
@endphp

<header id="navbar" class="fixed inset-x-0 top-0 z-50 transition duration-300">
    <nav class="container-x flex h-20 items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <span
                class="grid h-10 w-10 place-items-center rounded-full border border-gold/50 font-display text-lg text-gold">FB</span>
        </a>

        {{-- Menu desktop --}}
        <ul class="hidden gap-9 md:flex">
            @foreach ($menu as $id => $label)
                <li><a href="{{ url('/') }}#{{ $id }}" class="nav-link"
                        data-section="{{ $id }}">{{ $label }}</a></li>
            @endforeach
            <li><a href="{{ route('gallery') }}"
                    class="nav-link {{ request()->routeIs('gallery') ? 'is-active' : '' }}">Gallery</a></li>
        </ul>

        {{-- Tombol menu HP --}}
        <button id="menu-btn" class="text-2xl text-cream md:hidden" aria-label="Menu">☰</button>
    </nav>

    {{-- Menu HP --}}
    <div id="mobile-menu" class="hidden border-t border-line bg-ink/95 md:hidden">
        <ul class="container-x py-4">
            @foreach ($menu as $id => $label)
                <li><a href="{{ route('gallery') }}"
                        class="block py-3 font-display text-2xl hover:text-gold">Gallery</a></li>
                <li><a href="{{ url('/') }}#{{ $id }}"
                        class="block py-3 font-display text-2xl hover:text-gold">{{ $label }}</a></li>
            @endforeach
        </ul>
    </div>
</header>
