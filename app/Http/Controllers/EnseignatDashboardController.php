<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnseignatDashboardController extends Controller
{
    public function dashboard(){
        return view('Backend.Enseignants.dashboard');
    }
}
