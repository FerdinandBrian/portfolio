@php
    // Halaman error tidak lewat controller, jadi data diambil langsung dari config
    $p = config('portfolio');
    $code = '403';
    $heading = 'Access';
    $accent = 'denied.';
    $message = "You don't have permission to view this page.";
    $buttons = ['home', 'back'];
@endphp

@include('errors.page')
