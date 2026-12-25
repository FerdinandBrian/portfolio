@php
    // Halaman error tidak lewat controller, jadi data diambil langsung dari config
    $p = config('portfolio');
    $code = '503';
    $heading = 'Be right';
    $accent = 'back.';
    $message = "The site is under maintenance. Please check back shortly.";
    $buttons = ['reload'];
@endphp

@include('errors.page')
