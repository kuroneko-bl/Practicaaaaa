@extends('layouts.app')
@section('title', 'Рецепты')
@section('content')
<main class="container">
    <section class="intro">
        <p class="eyebrow">ПРОСТО И ВКУСНО</p>
        <h1>Найдите рецепт на сегодня</h1>
        <p>Собирайте любимые блюда и делитесь своими идеями.</p>
        <form class="search" method="get" action="{{ route('home') }}">
            <input type="search" name="q" placeholder="Поиск по названию или ингредиентам" value="{{ $q }}">
            @if(auth()->check())<input type="hidden" name="owner" value="{{ $filter }}">@endif
            <button class="button">Найти</button>
            @if($q)<a class="clear" href="{{ route('home', auth()->check() ? ['owner' => $filter] : []) }}">Сбросить</a>@endif
        </form>
    </section>
    <div class="toolbar">
        <div><h2>{{ $q ? 'Результаты поиска' : 'Все рецепты' }}</h2><span class="muted">Найдено: {{ $recipes->count() }}</span></div>
        @auth
        <form method="get" action="{{ route('home') }}" class="filter-form">
            <input type="hidden" name="q" value="{{ $q }}">
            <label for="owner-filter">Показать</label>
            <select id="owner-filter" name="owner" onchange="this.form.submit()">
                <option value="all" @selected($filter === 'all')>Все рецепты</option>
                <option value="mine" @selected($filter === 'mine')>Мои рецепты</option>
                <option value="others" @selected($filter === 'others')>Чужие рецепты</option>
            </select>
        </form>
        @endauth
    </div>
    @if($recipes->isEmpty())
        <div class="empty"><div class="empty-icon">🍲</div><h3>Рецепты не найдены</h3><p>Измените фильтр или поисковый запрос.</p></div>
    @else
        <div class="grid">
        @foreach($recipes as $recipe)
            @php $categoryName = $recipe->category ?: optional($recipe->categoryModel)->name; @endphp
            <article class="recipe-card">
                <a class="card-image" href="{{ route('recipes.show', $recipe) }}">
                    @if($recipe->image)
                        <img src="{{ \Illuminate\Support\Str::startsWith($recipe->image, ['http://', 'https://', 'uploads/']) ? asset($recipe->image) : asset('storage/'.$recipe->image) }}" alt="{{ $recipe->title }}">
                    @else <span class="image-fallback">🍽</span> @endif
                    @if($categoryName)<span class="category">{{ $categoryName }}</span>@endif
                </a>
                <div class="card-content">
                    <h3><a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a></h3>
                    <div class="meta">@if($recipe->cooking_time)<span>{{ $recipe->cooking_time }} мин.</span>@endif @if($recipe->servings)<span>{{ $recipe->servings }} порций</span>@endif</div>
                    <p>{{ \Illuminate\Support\Str::limit($recipe->description ?: $recipe->ingredients, 115) }}</p>
                    <div class="recipe-owner">{{ auth()->check() && $recipe->user_id === auth()->id() ? 'Ваш рецепт' : 'Автор: '.($recipe->user->name ?? 'Неизвестен') }}</div>
                    <div class="card-actions"><a class="text-link" href="{{ route('recipes.show', $recipe) }}">Открыть рецепт</a>
                        @if(auth()->check() && (auth()->user()->isAdmin() || $recipe->user_id === auth()->id()))<a class="edit-link" href="{{ route('recipes.edit', $recipe) }}">Изменить</a>@endif
                    </div>
                </div>
            </article>
        @endforeach
        </div>
    @endif
</main>
@endsection
