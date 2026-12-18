<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="container">
        <h1><a href="{{ route('tasks.index') }}">{{ config('app.name') }}</a></h1>

        @session('status')
            <p class="alert">{{ $value }}</p>
        @endsession

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
