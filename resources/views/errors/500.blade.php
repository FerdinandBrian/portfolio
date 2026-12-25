@php
    // Halaman error tidak lewat controller, jadi data diambil langsung dari config
    $p = config('portfolio');
    $code = '500';
    $heading = 'Something';
    $accent = 'broke.';
    $message = "An unexpected error happened on the server. Please try again in a moment.";
    $buttons = ['home', 'reload'];
@endphp

@include('errors.page')
