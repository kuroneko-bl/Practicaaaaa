<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->query('q', ''));
        $filter = $request->query('owner', 'all');

        $recipes = Recipe::with(['categoryModel', 'user'])
            ->when($q, fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('ingredients', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            }))
            ->when(auth()->check() && $filter === 'mine', fn ($query) => $query->where('user_id', auth()->id()))
            ->when(auth()->check() && $filter === 'others', fn ($query) => $query->where(function ($sub) {
                $sub->where('user_id', '!=', auth()->id())->orWhereNull('user_id');
            }))
            ->latest()->get();

        return view('recipes.index', compact('recipes', 'q', 'filter'));
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['categoryModel', 'user']);
        return view('recipes.show', compact('recipe'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $recipe = new Recipe();
        return view('recipes.form', compact('categories', 'recipe'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('recipes', 'public');
        $recipe = Recipe::create($data);
        return redirect()->route('recipes.show', $recipe)->with('success', 'Рецепт добавлен.');
    }

    public function edit(Recipe $recipe)
    {
        $this->authorizeRecipe($recipe);
        $categories = Category::orderBy('name')->get();
        return view('recipes.form', compact('recipe', 'categories'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $this->authorizeRecipe($recipe);
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($recipe->image) Storage::disk('public')->delete($recipe->image);
            $data['image'] = $request->file('image')->store('recipes', 'public');
        }
        $recipe->update($data);
        return redirect()->route('recipes.show', $recipe)->with('success', 'Рецепт обновлён.');
    }

    public function destroy(Recipe $recipe)
    {
        $this->authorizeRecipe($recipe);
        if ($recipe->image) Storage::disk('public')->delete($recipe->image);
        $recipe->delete();
        return redirect()->route('home')->with('success', 'Рецепт удалён.');
    }

    private function authorizeRecipe(Recipe $recipe): void
    {
        abort_unless(auth()->user()->isAdmin() || $recipe->user_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'ingredients' => ['required', 'string'],
            'instructions' => ['required', 'string'],
            'cooking_time' => ['nullable', 'integer', 'min:1'],
            'servings' => ['nullable', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);
    }
}
