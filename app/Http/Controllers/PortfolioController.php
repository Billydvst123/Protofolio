<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Education;
use App\Models\Project;

class PortfolioController extends Controller
{
    public function index()
    {
        // Mengambil data profile pertama (asumsi hanya ada 1 profile kamu)
        $profile = Profile::first(); 
        $educations = Education::orderBy('start_year', 'desc')->get();
        $projects = Project::latest()->get();

        return view('portfolio.index', compact('profile', 'educations', 'projects'));
    }
}