<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user() ?? User::with(['profile', 'about'])->first();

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
}