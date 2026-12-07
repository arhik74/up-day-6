<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class CabinetController extends Controller
{
    public function index()
    {
        $applications = Auth::user()->applications()->with('course')->latest()->get();
        $reviews = Auth::user()->reviews()->latest()->get();

        return view('cabinet', compact('applications', 'reviews'));
    }
}