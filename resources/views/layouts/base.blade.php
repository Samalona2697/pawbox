<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="PawBox — box bulanan berisi makanan, snack, mainan, dan perawatan untuk hewan kesayanganmu, dikirim otomatis setiap bulan.">
    <meta name="theme-color" content="#f8f0e2">
    <meta property="og:title" content="PawBox · Pet Monthly Box">
    <meta property="og:description" content="Semua kebutuhan hewan kesayanganmu dalam satu box setiap bulan.">
    <meta property="og:image" content="{{ asset('images/landing-hero.png') }}">
    <title>@yield('title', 'PawBox') · Pet Monthly Box</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pawbox.css') }}?v={{ filemtime(public_path('css/pawbox.css')) }}">
</head>
<body>
    <a class="skip-link" href="#konten">Lewati ke konten</a>

    @yield('body')

    @include('partials.flash')

    <script>
        // Toast hilang sendiri setelah beberapa detik
        document.querySelectorAll('[data-toast]').forEach(function (toast) {
            var close = function () { toast.classList.add('is-leaving'); setTimeout(function () { toast.remove(); }, 300); };
            toast.querySelector('button').addEventListener('click', close);
            setTimeout(close, toast.classList.contains('toast--error') ? 7000 : 4500);
        });
        // Bayangan header saat halaman discroll
        var header = document.querySelector('.site-header');
        if (header) {
            var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
            window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
        }
        // Tampilkan / sembunyikan password
        document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = btn.parentNode.querySelector('[data-password]');
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show);
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                btn.classList.toggle('is-visible', show);
                input.focus({ preventScroll: true });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
