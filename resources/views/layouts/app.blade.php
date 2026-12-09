<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gift Shop Calculator')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    @include('partials.navbar')
    <main class="max-w-5xl mx-auto p-6">
        @include('partials.alerts')
        @yield('content')
    </main>
</body>
</html>