<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gender;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function genders(): View
    {
        $genders = Gender::withCount('users')
            ->orderBy('id')
            ->get();

        return view('admin.sections.genders', compact('genders'));
    }
}