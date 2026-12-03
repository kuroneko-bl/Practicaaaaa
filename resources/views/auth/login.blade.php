@extends('layouts.app')
@section('title', 'Вход')
@section('content')
<main class="container narrow">
    <div class="page-heading"><p class="eyebrow">С ВОЗВРАЩЕНИЕМ</p><h1>Вход</h1><p>Войдите, чтобы управлять своими рецептами.</p></div>
    @if($errors->any())<div class="errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form class="recipe-form" method="post" action="{{ route('login') }}">@csrf
        <label>Логин или email<input name="login" value="{{ old('login') }}" autocomplete="username" required></label>
        <label>Пароль<input type="password" name="password" autocomplete="current-password" required></label>
        <button class="button">Войти</button>
    </form>
    <p class="under-form">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
</main>
@endsection
