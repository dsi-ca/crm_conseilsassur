<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function listUser()
    {
        return view('user.list');
    }

    public function listTeam()
    {
        return view('user.team');
    }

    public function addNewUser(Request $request)
    {
        return view('user.add');
    }
}
