<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recipe extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'description', 'ingredients', 'instructions', 'image', 'cooking_time', 'servings'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    // В старой базе category — текстовое поле, поэтому связь называется отдельно.
    public function categoryModel(): BelongsTo { return $this->belongsTo(Category::class, 'category_id'); }
}
