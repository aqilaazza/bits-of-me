<?php

namespace App\Http\Controllers;

use App\Support\DummyPortfolio;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        return view('landing', [
            'profile' => DummyPortfolio::profile(),
            'skills' => DummyPortfolio::skills(),
            'projects' => DummyPortfolio::featuredProjects(),
        ]);
    }
}