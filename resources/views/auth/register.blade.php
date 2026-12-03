@extends('layouts.app')
@section('title', 'Регистрация')
@section('content')
<main class="container narrow">
    <div class="page-heading"><p class="eyebrow">НОВЫЙ АККАУНТ</p><h1>Регистрация</h1><p>Заполните данные, чтобы сохранять свои рецепты.</p></div>
    @if($errors->any())<div class="errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form class="recipe-form" method="post" action="{{ route('register') }}">@csrf
        <label>Имя<input name="name" value="{{ old('name') }}" required maxlength="100"></label>
        <label>Логин<input name="username" value="{{ old('username') }}" minlength="3" maxlength="60" required></label>
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Номер телефона<input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+7 900 000-00-00" maxlength="30" required></label>
        <label>Пароль<input type="password" name="password" minlength="8" required></label>
        <label>Повторите пароль<input type="password" name="password_confirmation" minlength="8" required></label>
        <button class="button">Создать аккаунт</button>
    </form>
    <p class="under-form">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
</main>
@endsection
