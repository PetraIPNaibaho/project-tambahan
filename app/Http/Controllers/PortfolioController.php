<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolio = config('portfolio');

        return view('portfolio', [
            'meta' => $portfolio['meta'],
            'navigation' => $portfolio['navigation'],
            'home' => $portfolio['home'],
            'about' => $portfolio['about'],
            'learningMaterials' => $portfolio['learning_materials'],
            'projects' => $portfolio['projects'],
            'documentation' => $portfolio['documentation'],
            'reflection' => $portfolio['reflection'],
        ]);
    }
}
