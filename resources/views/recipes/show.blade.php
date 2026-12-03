@extends('layouts.app')
@section('title', $recipe->title)
@section('content')
<main class="container narrow">
    <a class="back-link" href="{{ route('home') }}">← К списку рецептов</a>
    <article class="detail">
        @if($recipe->image)<img class="detail-image" src="{{ \Illuminate\Support\Str::startsWith($recipe->image, ['http://', 'https://', 'uploads/']) ? asset($recipe->image) : asset('storage/'.$recipe->image) }}" alt="{{ $recipe->title }}">@endif
        @php $categoryName = $recipe->category ?: optional($recipe->categoryModel)->name; @endphp
        @if($categoryName)<p class="eyebrow">{{ $categoryName }}</p>@endif
        <h1>{{ $recipe->title }}</h1>
        <p class="recipe-owner">Автор: {{ $recipe->user->name ?? 'Неизвестен' }}</p>
        <div class="meta large">@if($recipe->cooking_time)<span>{{ $recipe->cooking_time }} минут</span>@endif @if($recipe->servings)<span>{{ $recipe->servings }} порций</span>@endif</div>
        @if($recipe->description)<p class="description">{{ $recipe->description }}</p>@endif
        <h2>Ингредиенты</h2><div class="recipe-text">{!! nl2br(e($recipe->ingredients)) !!}</div>
        <h2>Приготовление</h2><div class="recipe-text">{!! nl2br(e($recipe->instructions)) !!}</div>
        @if(auth()->check() && (auth()->user()->isAdmin() || $recipe->user_id === auth()->id()))
        <div class="form-actions"><a class="button" href="{{ route('recipes.edit', $recipe) }}">Редактировать</a><form method="post" action="{{ route('recipes.destroy', $recipe) }}" onsubmit="return confirm('Удалить рецепт?')">@csrf @method('DELETE')<button class="button danger">Удалить</button></form></div>
        @endif
    </article>
</main>
@endsection
