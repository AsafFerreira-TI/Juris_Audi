<!DOCTYPE html>
<html lang="pt-BR">
 @stack('styles')
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">

</head>
<body class="bg-light">

    @include('partials.navbar')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')

    @include('components.notification-toast')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toast = document.getElementById('app-toast');

        if (toast) {
            setTimeout(function () {
                toast.style.transition = 'opacity .3s ease';
                toast.style.opacity = '0';

                setTimeout(function () {
                    toast.remove();
                }, 300);
            }, 5000);
        }
    });
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
