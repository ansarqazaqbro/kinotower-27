<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryFilm;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryFilmController extends Controller
{
    public function index(Film $film): View
    {
        $categories = $film->categories()
            ->with('parent')
            ->orderBy('name')
            ->get();

        return view('admin.films.categories.index', compact('film', 'categories'));
    }

    public function create(Film $film): View
    {
        $availableCategories = Category::with('parent')
            ->whereNotIn('id', $film->categories()->pluck('categories.id'))
            ->orderBy('name')
            ->get();

        return view('admin.films.categories.create', compact('film', 'availableCategories'));
    }

    public function store(Request $request, Film $film): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ]);

        CategoryFilm::firstOrCreate([
            'film_id' => $film->id,
            'category_id' => $validated['category_id'],
        ]);

        return redirect()
            ->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр добавлен к фильму');
    }

    public function destroy(Film $film, Category $category): RedirectResponse
    {
        CategoryFilm::where('film_id', $film->id)
            ->where('category_id', $category->id)
            ->delete();

        return redirect()
            ->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр удалён у фильма');
    }
}
