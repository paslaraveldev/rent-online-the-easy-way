<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikesController extends Controller
{
   
     public function store(Request $request, Listing $listing)
    {
        $user = Auth::user();

        if ($listing->isLikedBy($user)) {
            return response()->json([
                'message' => 'You already liked this listing',
                'like_count' => $listing->likeCount()
            ], 422);
        }

        $user->likes()->attach($listing->id);

        return response()->json([
            'message' => 'Listing liked successfully',
            'like_count' => $listing->likeCount()
        ]);
    }

    public function destroy(Request $request, Listing $listing)
    {
        $user = Auth::user();

        if (!$listing->isLikedBy($user)) {
            return response()->json([
                'message' => 'You haven\'t liked this listing',
                'like_count' => $listing->likeCount()
            ], 422);
        }

        $user->likes()->detach($listing->id);

        return response()->json([
            'message' => 'Listing unliked successfully',
            'like_count' => $listing->likeCount()
        ]);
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

        return response()->json([
            'message' => $message,
            'like_count' => $listing->likeCount()
        ]);
    }
}
