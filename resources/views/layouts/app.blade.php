<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    @include('layouts.meta')
    @include('layouts.styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    @auth
    <div class="app-wrapper">
        @include('layouts.navbar')
        @include('layouts.sidebar')
        @include('layouts.content')
        @include('layouts.footer')
    </div>
    @else
    <div class="container py-5">
        @include('layouts.content')
    </div>
    @endauth
    @include('layouts.scripts')
</body>
</html>