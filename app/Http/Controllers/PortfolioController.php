<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Contact;
use App\Models\About;

class PortfolioController extends Controller
{
    public function home()
{
    $user = User::with(['profile', 'about'])->first();

    $skills = Skill::all();
    $projects = Project::all();
    $experiences = Experience::all();
    $contacts = Contact::all();

    return view('home', compact(
        'user',
        'skills',
        'projects',
        'experiences',
        'contacts'
    ));
}

    public function about()
    {
        $about = About::with('user')->first();

        return view('about', compact('about'));
    }

    public function skills()
    {
        $skills = Skill::latest()->get();

        return view('skills', compact('skills'));
    }

    public function experience()
    {
        $experiences = Experience::latest()->get();

        return view('experience', compact('experiences'));
    }

    public function projects()
    {
        $projects = Project::latest()->get();

        return view('projects', compact('projects'));
    }

    public function contact()
    {
        $contacts = Contact::where('is_public', true)->get();

        return view('contact', compact('contacts'));
    }
}