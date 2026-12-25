@php
    // Halaman error tidak lewat controller, jadi data diambil langsung dari config
    $p = config('portfolio');
    $code = '429';
    $heading = 'Slow down a';
    $accent = 'little.';
    $message = "Too many requests in a short time. Please wait a minute, then try again.";
    $buttons = ['home', 'back'];
@endphp

@include('errors.page')
