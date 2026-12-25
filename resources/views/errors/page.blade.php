{{--
    Template bersama untuk semua halaman error.
    Dipanggil dari 403/404/419/429/500/503.blade.php dengan variabel:
    $code, $heading, $accent, $message, $buttons
--}}
@extends('layouts.app')

@section('title', $code . ' — ' . $p['name'])

@section('content')
    <section class="flex min-h-screen items-center pt-20">
        <div class="container-x text-center">

            <p class="eyebrow">Error {{ $code }}</p>

            {{-- Angka besar, digit tengah miring emas --}}
            <h1 class="mt-6 font-display text-[7rem] leading-none font-medium text-gold sm:text-[11rem]">
                {{ substr($code, 0, 1) }}<span class="italic text-gold-light">{{ substr($code, 1, 1) }}</span>{{ substr($code, 2) }}
            </h1>

            <div class="mx-auto mt-8 h-px w-24" style="background: linear-gradient(90deg, transparent, var(--color-gold), transparent)"></div>

            <h2 class="mt-8 font-display text-3xl sm:text-5xl">
                {{ $heading }} <span class="italic text-gold">{{ $accent }}</span>
            </h2>

            <p class="mx-auto mt-6 max-w-md text-lg text-cream/70">{{ $message }}</p>

            <div class="mt-12 flex flex-wrap justify-center gap-4">
                @foreach ($buttons as $button)
                    @if ($button === 'home')
                        <a href="{{ url('/') }}" class="btn-gold">Back to Home</a>
                    @elseif ($button === 'projects')
                        <a href="{{ url('/') }}#projects" class="btn-ghost">View Projects</a>
                    @elseif ($button === 'back')
                        <button type="button" onclick="history.back()" class="btn-ghost">Go Back</button>
                    @elseif ($button === 'reload')
                        <button type="button" onclick="location.reload()" class="btn-ghost">Try Again</button>
                    @endif
                @endforeach
            </div>

        </div>
    </section>
@endsection
