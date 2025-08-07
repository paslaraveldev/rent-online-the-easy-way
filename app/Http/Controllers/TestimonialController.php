<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:500',
        ]);

        Testimonial::create([
            'user_id' => Auth::id(),
            'content' => $request->content,
            'is_approved' => false, // Pending admin approval
        ]);

        return redirect()->back()->with('success', 'Thank you! Your testimonial has been submitted and is pending approval.');
    }
}
