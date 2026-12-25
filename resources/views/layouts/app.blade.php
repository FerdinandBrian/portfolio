<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <script>
        document.documentElement.classList.add('js');
        try {
            if (sessionStorage.getItem('introSeen') || matchMedia('(prefers-reduced-motion: reduce)').matches) {
                document.documentElement.classList.add('intro-seen', 'is-ready');
            }
        } catch (e) {}
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $p['name'] . ' — ' . $p['role'])</title>
    <meta name="description" content="@yield('description', $p['description'])">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    {{-- Open Graph: preview saat link dibagikan (LinkedIn, WhatsApp, dll.) --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $p['name'] . ' — ' . $p['role'])">
    <meta property="og:description" content="@yield('description', $p['description'])">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="summary_large_image">

    {{-- Warna bar browser di HP --}}
    <meta name="theme-color" content="#0a0a0b">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,400i|inter:300,400,500,600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-ink font-sans text-cream antialiased">
    {{-- Intro: logo FB tergambar --}}
    <div id="intro" aria-hidden="true">
        <svg viewBox="0 0 120 120" class="h-28 w-28 sm:h-32 sm:w-32">
            <circle cx="60" cy="60" r="56" class="intro-circle" pathLength="1" />
            <text x="60" y="73" text-anchor="middle" class="intro-text">FB</text>
        </svg>
    </div>

    {{-- Tekstur grain --}}
    <div class="grain" aria-hidden="true"></div>

    {{-- Kanvas Three.js di belakang seluruh halaman --}}
    <canvas id="bg-canvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

    @include('partials.nav')

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-line">
        <div class="container-x flex flex-col items-center justify-between gap-4 py-10 text-sm text-muted sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $p['name'] }}</p>
            <div class="flex gap-5">
                <a href="{{ $p['links']['github'] }}" target="_blank" class="hover:text-gold">GitHub</a>
                <a href="{{ $p['links']['linkedin'] }}" target="_blank" class="hover:text-gold">LinkedIn</a>
            </div>
        </div>
    </footer>

    {{-- Tombol kembali ke atas --}}
    {{-- Tombol kembali ke atas --}}
    <button id="back-to-top" type="button" aria-label="Back to top"
        class="group pointer-events-none fixed right-6 bottom-6 z-40 flex h-12 translate-y-4 items-center gap-3 rounded-full border border-gold/50 bg-ink/80 px-4 text-sm text-gold opacity-0 backdrop-blur transition duration-500 hover:bg-gold hover:text-ink sm:px-5">
        <span class="hidden tracking-[0.15em] uppercase sm:inline">Back to top</span>
        <span class="transition-transform duration-300 group-hover:-translate-y-0.5">↑</span>
    </button>
</body>

</html>
