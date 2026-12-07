<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'text' => 'required|string|min:5|max:1000',
        ]);

        $data['user_id'] = Auth::id();
        Review::create($data);

        return back()->with('success', 'Отзыв добавлен');
    }
}