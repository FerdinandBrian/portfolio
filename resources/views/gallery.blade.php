@extends('layouts.app')

@section('title', 'Gallery — ' . $p['name'])

@php
    // Cek orientasi foto dari ukuran aslinya (true = portrait)
    $isPortrait = function ($file) {
        $path = public_path('images/' . $file);
        if (!is_file($path)) {
            return false;
        }
        [$w, $h] = getimagesize($path);
        return $h > $w;
    };
@endphp

@section('content')
    <section class="pt-32 pb-24">
        <div class="container-x">

            <a href="{{ route('home') }}#experience" class="text-sm text-muted hover:text-gold">← Back to home</a>

            <p class="eyebrow mt-10">Gallery</p>
            <h1 class="section-title">Moments in <span class="italic text-gold">organizations.</span></h1>
            <p class="mt-6 max-w-xl text-lg text-cream/70">
                A glimpse of the events and teams I've been part of.
            </p>

            <div class="mt-20 space-y-24 lg:space-y-32">
                @foreach ($p['gallery'] as $event)
                    @php $photos = $event['photos']; @endphp

                    <article class="reveal grid items-center gap-8 lg:grid-cols-2 lg:gap-16">

                        {{-- ===== Foto ===== --}}
                        <div class="{{ $loop->even ? 'lg:order-last' : '' }}">
                            @if (count($photos) === 1)
                                @php
                                    $photo = $photos[0];
                                    $portrait = $isPortrait($photo['file']);
                                @endphp
                                <button type="button"
                                    class="group block w-full overflow-hidden rounded-2xl border border-line {{ $portrait ? 'mx-auto max-w-sm aspect-[3/4]' : 'aspect-[3/2]' }}"
                                    data-full="{{ asset('images/' . $photo['file']) }}"
                                    data-caption="{{ $photo['caption'] }}">
                                    <img src="{{ asset('images/' . $photo['file']) }}"
                                        alt="{{ $photo['caption'] ?: $event['title'] }}" loading="lazy"
                                        class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                </button>
                            @else
                                <div class="grid grid-cols-2 gap-4">
                                    @foreach ($photos as $photo)
                                        @php $wide = count($photos) % 2 === 1 && $loop->first; @endphp
                                        <button type="button"
                                            class="group block overflow-hidden rounded-2xl border border-line {{ $wide ? 'col-span-2 aspect-[3/2]' : 'aspect-[4/3]' }}"
                                            data-full="{{ asset('images/' . $photo['file']) }}"
                                            data-caption="{{ $photo['caption'] }}">
                                            <img src="{{ asset('images/' . $photo['file']) }}"
                                                alt="{{ $photo['caption'] ?: $event['title'] }}" loading="lazy"
                                                class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- ===== Keterangan ===== --}}
                        <div>
                            <p class="text-sm text-gold">{{ $event['date'] }}</p>
                            <h2 class="mt-3 font-display text-4xl leading-tight sm:text-5xl">{{ $event['title'] }}</h2>
                            <p class="mt-3 text-lg text-cream/60">{{ $event['org'] }}</p>

                            @php $captions = array_filter(array_column($photos, 'caption')); @endphp
                            @if ($captions)
                                <ul class="mt-6 space-y-2 text-cream/75">
                                    @foreach ($captions as $caption)
                                        <li class="bullet">{{ $caption }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <p class="mt-8 text-xs tracking-[0.25em] text-muted uppercase">
                                {{ count($photos) }} {{ count($photos) > 1 ? 'photos' : 'photo' }} · click to enlarge
                            </p>
                        </div>

                    </article>
                @endforeach
            </div>

        </div>
    </section>

    {{-- Lightbox: tampilan foto besar --}}
    <div id="lightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-ink/95 p-6 backdrop-blur-sm">
        <button id="lightbox-close" class="absolute top-6 right-6 text-3xl text-cream/70 hover:text-gold"
            aria-label="Close">×</button>
        <figure class="max-h-full max-w-5xl">
            <img id="lightbox-img" src="" alt="" class="max-h-[80vh] w-auto rounded-xl">
            <figcaption id="lightbox-caption" class="mt-4 text-center text-cream/70"></figcaption>
        </figure>
    </div>
@endsection
