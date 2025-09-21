<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandlordController extends Controller
{
    public function dashboard()
    {
        return view('landlord.dashboard');
    }

    public function settings()
    {
        return view('landlord.settings');
    }

    public function solo()
    {
        return view('landlord.solo');
    }

    public function dou()
    {
        return view('landlord.dou');
    }

    public function squad()
    {
        return view('landlord.squad');
    }

    public function alltype()
    {
        return view('landlord.alltype');
    }
}
