@extends('layouts.app')

@section('title', $project['title'] . ' — ' . $p['name'])

@section('description', $project['points'][0])

@section('content')
    <article class="pt-32 pb-24">
        <div class="container-x">

            <a href="{{ route('home') }}#projects" class="text-sm text-muted hover:text-gold">← Back to projects</a>

            <header class="mt-10 max-w-4xl">
                <p class="eyebrow">{{ $project['course'] }}</p>
                <h1 class="mt-5 font-display text-4xl leading-tight font-medium sm:text-6xl">{{ $project['title'] }}</h1>
            </header>

            <div class="mt-16 grid gap-16 lg:grid-cols-[1fr_20rem]">

                {{-- Kontribusi --}}
                <div>
                    <h2 class="sub-title">What I did</h2>
                    <ul class="mt-6 space-y-4 text-lg text-cream/80">
                        @foreach ($project['points'] as $point)
                            <li class="bullet">{{ $point }}</li>
                        @endforeach
                    </ul>
                </div>

                {{-- Info samping --}}
                <aside class="card space-y-8 self-start">
                    <div>
                        <h3 class="eyebrow">Period</h3>
                        <p class="mt-2">{{ $project['period'] }}</p>
                    </div>

                    <div>
                        <h3 class="eyebrow">Tech Stack</h3>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($project['tech'] as $tech)
                                <span class="tag">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>

                    @if (!empty($project['github']))
                        <div class="flex flex-col gap-3">
                            @foreach ($project['github'] as $label => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener"
                                    class="btn-gold justify-center">
                                    {{ $label }} on GitHub ↗
                                </a>
                            @endforeach
                        </div>
                    @endif
                </aside>
            </div>

            {{-- Navigasi proyek sebelum/sesudah --}}
            <nav class="mt-24 flex items-center justify-between gap-4 border-t border-line pt-10">
                <div>
                    @if ($prev)
                        <a href="{{ route('projects.show', $prev['slug']) }}" class="btn-ghost">← Previous Project</a>
                    @endif
                </div>

                <div>
                    @if ($next)
                        <a href="{{ route('projects.show', $next['slug']) }}" class="btn-ghost">Next Project →</a>
                    @endif
                </div>
            </nav>

        </div>
    </article>
@endsection
