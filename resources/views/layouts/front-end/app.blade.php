<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8fc">
    <title>@yield('title', config('app.name', 'Store'))</title>
    @stack('css_or_js')
</head>

<body class="font-sans antialiased">
    @yield('content')

    @stack('script')
</body>

</html>
