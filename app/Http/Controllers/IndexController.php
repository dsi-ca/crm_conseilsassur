<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    //
    public function login()
    { 
        return view('auth.login');
    }

    public function dashboardConsole()
    { 
        return view('dashboard.console');
    }



}
