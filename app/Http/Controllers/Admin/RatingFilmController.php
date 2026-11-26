<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    public function index(Request $request, ?Film $film = null): View
    {
        $selectedFilm = $film;
        if (!$selectedFilm && $request->filled('film_id')) {
            $selectedFilm = Film::find($request->input('film_id'));
        }

        $query = Rating::with([
            'film' => fn ($q) => $q->withTrashed(),
            'user' => fn ($q) => $q->withTrashed(),
        ]);

        if ($selectedFilm) {
            $query->where('film_id', $selectedFilm->id);
        } elseif ($request->filled('film_id')) {
            $query->where('film_id', (int) $request->input('film_id'));
        }

        $averageBall = (clone $query)->avg('ball');

        $ratings = $query
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $films = Film::orderBy('name')->get();

        return view('admin.ratings.index', compact('ratings', 'films', 'selectedFilm', 'averageBall'));
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return redirect()
            ->back(fallback: route('admin.ratings.index'))
            ->with('success', 'Оценка удалена');
    }
}