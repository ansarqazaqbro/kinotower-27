<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'films' => Film::count(),
            'categories' => Category::count(),
            'countries' => Country::count(),
            'users' => User::count(),
            'reviews' => Review::count(),
            'ratings' => Rating::count(),
            'genders' => Gender::count(),
            'admins' => Admin::count(),
        ];

        $rootCategories = Category::with('children')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        $countries = Country::orderBy('name')->get();

        return view('admin.dashboard', compact('stats', 'rootCategories', 'countries'));
    }
}
