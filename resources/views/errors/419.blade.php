@php
    // Halaman error tidak lewat controller, jadi data diambil langsung dari config
    $p = config('portfolio');
    $code = '419';
    $heading = 'Page';
    $accent = 'expired.';
    $message = "Your session timed out for security reasons. Please refresh the page and try again.";
    $buttons = ['reload', 'home'];
@endphp

@include('errors.page')
