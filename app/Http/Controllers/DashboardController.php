<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Project;
use App\Models\Contact;
use App\Models\Experience;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalUsers' => User::count(),
            'totalSkills' => Skill::count(),
            'totalExperiences' => Experience::count(),
            'totalProjects' => Project::count(),
            'totalContacts' => Contact::count(),
        ]);
    }
}