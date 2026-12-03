<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::published()->ordered()->get();

        return view('home', [
            'portfolios' => $portfolios,
            'categories' => $portfolios->pluck('category')->unique()->values(),
        ]);
    }
}
