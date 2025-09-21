<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function dashboard()
    {
        return view('student.dashboard');
    }

    public function settings()
    {
        return view('student.settings');
    }

    // add other pages if you want
    public function solo()
    {
        return view('student.solo');
    }

    public function dou()
    {
        return view('student.duo');
    }

    public function squad()
    {
        return view('student.squad');
    }

    public function alltype()
    {
        return view('student.alltype');
    }
}
