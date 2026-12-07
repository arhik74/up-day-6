<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('applications.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'start_date'     => 'required|date|after_or_equal:today',
            'payment_method' => 'required|in:Наличные,Банковская карта,По счёту',
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'Новая';

        Application::create($data);

        return redirect()->route('cabinet')->with('success', 'Заявка сохранена');
    }
}