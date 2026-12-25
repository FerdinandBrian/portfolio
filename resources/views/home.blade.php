@extends('layouts.app')

@section('content')
    {{-- ===== HERO ===== --}}
    <section id="top" class="flex min-h-screen items-center pt-20">
        <div class="container-x grid items-center gap-14 lg:grid-cols-[1.3fr_1fr]">

            {{-- Teks --}}
            <div>
                <p class="text-xs tracking-[0.3em] text-gold uppercase">
                    <span class="line"><span style="--d: 0.1s">{{ $p['role'] }} · {{ $p['location'] }}</span></span>
                </p>

                <h1 class="mt-6 font-display text-5xl leading-[1.05] font-medium sm:text-7xl">
                    <span class="line"><span style="--d: 0.25s">Ferdinand <span
                                class="italic text-gold">Brian</span></span></span>
                    <span class="line"><span style="--d: 0.4s">Gondosupadmo</span></span>
                </h1>

                <div class="hero-fade mt-10 flex flex-wrap gap-4" style="--d: 0.75s">
                    <a href="#projects" class="btn-gold">View Projects</a>
                    <a href="#contact" class="btn-ghost">Get in Touch</a>
                </div>
            </div>

            {{-- Foto --}}
            <div class="hero-fade mx-auto w-full max-w-xs lg:max-w-sm" style="--d: 0.5s">
                <div class="rounded-t-full border border-gold/50 p-3">
                    <div class="aspect-[4/5] overflow-hidden rounded-t-full bg-coal">
                        <img src="{{ asset('images/' . $p['photo']) }}" alt="Foto {{ $p['name'] }}"
                            class="h-full w-full object-cover object-top">
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ===== ABOUT ===== --}}
    <section id="about" class="section">
        <div class="container-x grid items-center gap-16 lg:grid-cols-[1.2fr_1fr]">
            <div>
                <div class="draw-line"></div>
                <p class="eyebrow reveal">01</p>
                <h2 class="section-title reveal">About me</h2>
                <p class="word-reveal mt-8 text-lg leading-relaxed text-cream text-justify">
                    @foreach (explode(' ', $p['about']) as $word)
                        <span class="word">{{ $word }}</span>
                    @endforeach
                </p>
            </div>

            {{-- Tempat objek 3D (diisi di Langkah 8) --}}
            <div class="relative mx-auto aspect-square w-full max-w-md reveal">
                <div class="absolute inset-8 rounded-full bg-gold/10 blur-3xl"></div>
                <canvas id="gem-canvas" class="relative h-full w-full cursor-grab touch-pan-y active:cursor-grabbing"></canvas>
                <p id="gem-hint"
                    class="pointer-events-none absolute inset-x-0 bottom-2 flex items-center justify-center gap-3 text-xs tracking-[0.25em] text-gold/80 uppercase transition-opacity duration-700">
                    <span class="animate-pulse">⟲</span>
                    Drag to rotate
                    <span class="animate-pulse">⟳</span>
                </p>
            </div>

        </div>

        {{-- Education --}}
        <div class="container-x mt-24">
            <h3 class="sub-title reveal">Education</h3>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach ($p['education'] as $edu)
                    <article class="card reveal">
                        <p class="text-sm text-gold">{{ $edu['period'] }}</p>
                        <h4 class="mt-3 font-display text-2xl">{{ $edu['school'] }}</h4>
                        <p class="mt-1 text-cream/70">{{ $edu['degree'] }}</p>
                        @if ($edu['note'])
                            <span
                                class="mt-4 inline-block rounded-full border border-gold/30 px-3 py-1 text-xs text-gold">{{ $edu['note'] }}</span>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Skills --}}
        <div class="container-x mt-24">
            <h3 class="sub-title reveal">Skills</h3>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($p['skills'] as $group => $items)
                    <article class="card reveal">
                        <h4 class="text-xs tracking-[0.2em] text-gold uppercase">{{ $group }}</h4>
                        <ul class="mt-5 space-y-2.5">
                            @foreach ($items as $item)
                                <li class="flex items-center gap-3 text-cream/85">
                                    <span class="h-px w-4 bg-gold/60"></span>{{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== PROJECTS ===== --}}
    <section id="projects" class="section">
        <div class="draw-line"></div>
        <div class="container-x">
            <p class="eyebrow reveal">02</p>
            <h2 class="section-title reveal">Projects</h2>

            <ul class="mt-14 border-t border-line">
                @foreach ($p['projects'] as $i => $project)
                    <li class="reveal">
                        <a href="{{ route('projects.show', $project['slug']) }}" class="project-row group">

                            {{-- Nomor urut: 01, 02, ... --}}
                            <span class="font-display text-2xl text-gold/70 group-hover:text-gold">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <div>
                                <h3 class="font-display text-2xl transition group-hover:text-gold sm:text-3xl">
                                    {{ $project['title'] }}</h3>
                                <p class="mt-1 text-cream/60">{{ $project['course'] }}</p>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach (array_slice($project['tech'], 0, 4) as $tech)
                                        <span class="tag">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            </div>

                            <p class="hidden text-right text-sm text-muted md:block">{{ $project['period'] }}</p>

                            <span class="arrow-circle">→</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===== EXPERIENCE ===== --}}
    <section id="experience" class="section">
        <div class="draw-line"></div>
        <div class="container-x">
            <p class="eyebrow reveal">03</p>
            <h2 class="section-title reveal">Experience</h2>

            <div class="mt-16 grid gap-16 lg:grid-cols-[1fr_20rem]">

                {{-- Kiri: timeline organisasi --}}
                <ol class="timeline">
                    @foreach ($p['organizations'] as $org)
                        <li class="timeline-item reveal">
                            <p class="text-sm text-gold">{{ $org['period'] }}</p>
                            <h3 class="mt-2 font-display text-2xl sm:text-3xl">{{ $org['role'] }}</h3>
                            <p class="mt-1 text-cream/60">{{ $org['org'] }}</p>
                            <ul class="mt-4 space-y-2 text-cream/80">
                                @foreach ($org['points'] as $point)
                                    <li class="bullet">{{ $point }}</li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ol>

                {{-- Kanan: work + other involvement --}}
                <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">

                    @foreach ($p['work'] as $job)
                        <div class="card reveal">
                            <h4 class="eyebrow">Work</h4>
                            <p class="mt-4 text-sm text-muted">{{ $job['period'] }}</p>
                            <h5 class="mt-1 font-display text-2xl">{{ $job['role'] }}</h5>
                            <p class="text-cream/60">{{ $job['org'] }}</p>
                            <ul class="mt-4 space-y-2 text-sm text-cream/75">
                                @foreach ($job['points'] as $point)
                                    <li class="bullet">{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    <div class="card reveal">
                        <h4 class="eyebrow">Other Involvement</h4>
                        <ul class="mt-4 space-y-3 text-sm text-cream/75">
                            @foreach ($p['other_involvement'] as $item)
                                <li class="bullet">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>

                </aside>
            </div>
        </div>
        <div class="reveal mt-16 text-center">
            <a href="{{ route('gallery') }}" class="btn-ghost">View event gallery →</a>
        </div>
    </section>

    {{-- ===== ACHIEVEMENTS ===== --}}
    <section id="achievements" class="section">
        <div class="draw-line"></div>
        <div class="container-x">
            <p class="eyebrow reveal">04</p>
            <h2 class="section-title reveal">Achievements</h2>

            <div class="mt-14 grid gap-6 sm:grid-cols-2">
                @foreach ($p['achievements'] as $award)
                    <article class="card hover:shadow-[0_0_60px_-20px_rgba(201,163,92,0.35)] reveal">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="font-display text-2xl leading-snug">{{ $award['title'] }}</h3>
                            <span class="text-2xl text-gold">✦</span>
                        </div>
                        <p class="mt-3 text-gold">{{ $award['detail'] }}</p>
                        <p class="mt-3 text-sm text-cream/60">{{ $award['note'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== OUTRO SINEMATIK: foto membesar saat di-scroll ===== --}}
    <section id="outro" class="outro" aria-label="{{ $p['outro']['caption'] }}">
        <div class="outro-sticky">
            @if ($p['outro']['photo'])
                {{-- Versi foto --}}
                <div class="outro-media">
                    <img src="{{ asset('images/' . $p['outro']['photo']) }}" alt="{{ $p['outro']['caption'] }}" loading="lazy">
                    <div class="outro-shade"></div>
                </div>
            @else
                {{-- Versi tanpa foto: portal emas --}}
                <div class="outro-portal" aria-hidden="true">
                    <span class="outro-portal-spin"></span>
                </div>
            @endif
            <p class="outro-word outro-left font-display">{{ $p['outro']['left'] }}</p>
            <p class="outro-word outro-right font-display italic text-gold">{{ $p['outro']['right'] }}</p>
            <p class="outro-caption">{{ $p['outro']['caption'] }}</p>
        </div>
    </section>

    {{-- ===== CONTACT ===== --}}
    <section id="contact" class="section pb-32">
        <div class="container-x grid gap-16 lg:grid-cols-2">

            {{-- Kiri: ajakan + link --}}
            <div>
                <div class="draw-line"></div>
                <p class="eyebrow reveal">05</p>
                <h2 class="section-title reveal">Let's work<br><span class="italic text-gold">together.</span></h2>
                <p class="mt-8 max-w-md text-lg text-cream/70">
                    Open to internships, collaborations, and conversations about tech.
                </p>

                <ul class="mt-10 space-y-4 text-lg reveal">
                    <li><a href="mailto:{{ $p['contact_email'] }}" class="hover:text-gold">✉
                            {{ $p['contact_email'] }}</a></li>
                    <li><a href="{{ $p['links']['linkedin'] }}" target="_blank" class="hover:text-gold">↗ LinkedIn</a>
                    </li>
                    <li><a href="{{ $p['links']['github'] }}" target="_blank" class="hover:text-gold">↗ GitHub</a></li>
                </ul>
            </div>

            {{-- Kanan: form --}}
            <form id="contact-form" method="POST" class="card reveal" action="{{ route('contact.send') }}"
                class="card space-y-6 p-8 sm:p-10" novalidate>
                @csrf

                {{-- Tempat notifikasi (diisi oleh JavaScript) --}}
                <div id="contact-status" class="hidden rounded-lg border px-4 py-3 text-sm"></div>

                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

                <div>
                    <label for="name" class="field-label">Name</label>
                    <input id="name" name="name" type="text" class="field">
                    <p class="field-error" data-error="name"></p>
                </div>

                <div>
                    <label for="email" class="field-label">Your Email</label>
                    <input id="email" name="email" type="email" class="field">
                    <p class="field-error" data-error="email"></p>
                </div>

                <div>
                    <label for="message" class="field-label">Message</label>
                    <textarea id="message" name="message" rows="5" class="field resize-none"></textarea>
                    <p class="field-error" data-error="message"></p>
                </div>

                <button type="submit" class="btn-gold w-full justify-center">Send Message</button>
            </form>
        </div>
    </section>
@endsection
