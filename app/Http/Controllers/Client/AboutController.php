<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function getAbout()
    {
        $teams = Team::all();

        return view('about.about-us', compact('teams'))->with('title', 'About Us | Jadeite');
    }
}
