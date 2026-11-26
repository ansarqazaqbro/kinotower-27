<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $query = Film::with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews', 'ratings']);

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->input('country_id'));
        }

        if ($request->filled('category_id')) {
            $categoryId = $request->input('category_id');
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId));
        }

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $films = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $countries = Country::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.films.index', compact('films', 'countries', 'categories'));
    }

    public function create(): View
    {
        $countries = Country::orderBy('name')->get();

        return view('admin.films.form', compact('countries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFilm($request);

        Film::create($validated);

        return redirect()
            ->route('admin.films.index')
            ->with('success', 'Фильм успешно добавлен');
    }

    public function edit(Film $film): View
    {
        $countries = Country::orderBy('name')->get();

        return view('admin.films.form', compact('film', 'countries'));
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $validated = $this->validateFilm($request);

        $film->update($validated);

        return redirect()
            ->route('admin.films.index')
            ->with('success', 'Фильм успешно обновлён');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()
            ->route('admin.films.index')
            ->with('success', 'Фильм удалён');
    }

    private function validateFilm(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:2155'],
            'age' => ['required', 'integer', 'min:0', 'max:255'],
            'link_img' => ['nullable', 'string', 'max:255'],
            'link_kinopoisk' => ['nullable', 'string', 'max:255'],
            'link_video' => ['required', 'string', 'max:255'],
        ]);
    }
}
