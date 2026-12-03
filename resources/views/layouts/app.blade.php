<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Кулинарная книга')</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}">Кулинарная книга</a>
    <nav class="user-nav">
        @if(auth()->check())
            <span class="nav-user">{{ auth()->user()->name }}@if(auth()->user()->isAdmin()) · администратор @endif</span>
            <a class="button" href="{{ route('recipes.create') }}">Добавить рецепт</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="text-button">Выйти</button></form>
        @else
            <a class="text-link" href="{{ route('login') }}">Войти</a>
            <a class="button" href="{{ route('register') }}">Регистрация</a>
        @endif
    </nav>
</header>
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
@yield('content')
</body></html>
