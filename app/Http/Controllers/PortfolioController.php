<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('home', [
            'p' => config('portfolio'),
        ]);
    }
    public function project(string $slug)
    {
        $projects = config('portfolio.projects');

        // Cari posisi proyek yang slug-nya cocok
        $index = collect($projects)->search(fn($item) => $item['slug'] === $slug);

        // Kalau tidak ketemu, tampilkan halaman 404
        abort_if($index === false, 404);

        return view('projects.show', [
            'p' => config('portfolio'),
            'project' => $projects[$index],
            'prev' => $projects[$index - 1] ?? null,
            'next' => $projects[$index + 1] ?? null,
        ]);
    }

    public function gallery()
    {
        return view('gallery', ['p' => config('portfolio')]);
    }
}
