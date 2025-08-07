<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantLikesController extends Controller
{
      public function __construct()
    {
        $this->middleware('auth'); // This should work if Controller is properly loaded
    }

    public function toggle(Request $request, Listing $listing)
    {
        $user = Auth::user();

        if ($listing->isLikedBy($user)) {
            $user->likes()->detach($listing->id);
            $message = 'Listing unliked successfully';
        } else {
            $user->likes()->attach($listing->id);
            $message = 'Listing liked successfully';
        }

        return redirect()->back()->with('success', $message);
    }
}
