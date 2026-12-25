@php
    // Halaman error tidak lewat controller, jadi data diambil langsung dari config
    $p = config('portfolio');
    $code = '404';
    $heading = 'This page got';
    $accent = 'lost.';
    $message = "The page you're looking for doesn't exist or has been moved.";
    $buttons = ['home', 'projects'];
@endphp

@include('errors.page')
