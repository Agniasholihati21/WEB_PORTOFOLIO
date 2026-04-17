<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

class PortofolioController extends Controller
{
    public function index()
    {
        return view('portofolio', [
            'profiles' => Profile::all(),
            'skills' => Skill::all(),
            'experiences' => Experience::orderBy('tanggal_mulai', 'desc')->get(),
            'projects' => Project::orderBy('tanggal_mulai', 'desc')->get(),
            'contacts' => Contact::all(),
        ]);
    }
}