@extends('layouts.app')
@section('title', $recipe->exists ? 'Редактировать рецепт' : 'Добавить рецепт')
@section('content')
<main class="container narrow">
    <div class="page-heading"><p class="eyebrow">КУЛИНАРНАЯ КНИГА</p><h1>{{ $recipe->exists ? 'Редактировать рецепт' : 'Новый рецепт' }}</h1><p>Заполните основные данные о блюде.</p></div>
    @if($errors->any())<div class="errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form class="recipe-form" method="post" enctype="multipart/form-data" action="{{ $recipe->exists ? route('recipes.update', $recipe) : route('recipes.store') }}">
        @csrf @if($recipe->exists) @method('PUT') @endif
        <label>Название рецепта *<input name="title" required maxlength="150" value="{{ old('title', $recipe->title) }}"></label>
        <label>Категория<select name="category_id"><option value="">Без категории</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $recipe->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
        <label>Описание<textarea name="description" rows="3">{{ old('description', $recipe->description) }}</textarea></label>
        <div class="two-cols"><label>Время приготовления, мин.<input type="number" min="1" name="cooking_time" value="{{ old('cooking_time', $recipe->cooking_time) }}"></label><label>Количество порций<input type="number" min="1" name="servings" value="{{ old('servings', $recipe->servings) }}"></label></div>
        <label>Ингредиенты *<textarea name="ingredients" rows="5" required>{{ old('ingredients', $recipe->ingredients) }}</textarea></label>
        <label>Приготовление *<textarea name="instructions" rows="7" required>{{ old('instructions', $recipe->instructions) }}</textarea></label>
        <label>Фотография<input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp"><small class="field-hint">JPG, PNG, GIF или WEBP. До 5 МБ.</small></label>
        <div class="form-actions"><button class="button">Сохранить</button><a class="back-link" href="{{ route('home') }}">Отмена</a></div>
    </form>
</main>
@endsection
