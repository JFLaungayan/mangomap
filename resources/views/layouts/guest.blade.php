<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
     <link rel="icon" type="image/png" href="{{ asset('images/favicon.ico') }}">
     @vite(['resources/css/auth.css', 'resources/js/password-toggle.js', 'resources/js/login.js'])
     <title>@yield('title', 'MangoMap')</title>
</head>
<body>
     @yield('content')

     @stack('scripts')
</body>
</html>