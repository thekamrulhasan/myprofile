<?php

namespace App\Http\Controllers;

use App\Models\PersonalInformation;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Show the application public portfolio.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $personalInformation = PersonalInformation::first();
        $experiences = Experience::all();
        $educations = Education::all();
        $skills = Skill::all();
        $portfolios = Portfolio::all();
        $services = Service::all();
        $siteSettings = SiteSetting::pluck('value', 'key')->toArray();

        return view('index', compact(
            'personalInformation',
            'experiences',
            'educations',
            'skills',
            'portfolios',
            'services',
            'siteSettings'
        ));
    }
}