<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
class LikeController extends Controller
{
    public function getLikes($postId)
    {
        $likes = Like::where('post_id', $postId)->with('user')->get();
        return response()->json($likes);
    }
  public function toggleLike($postId){
    $user = Auth::user(); // current logged-in user
    $post = Post::find($postId);

    if ($post == null) {
        return response()->json([
            'message' => 'Post not found',
            'liked' => false,
        ], 404);
    }

    $like = Like::where('user_id', $user->id)
                 ->where('post_id', $post->id)
                 ->first();

    if ($like) {
        $like->delete();
        $liked = false;
    } else {
        Like::create([
            'user_id' => $user->id,
            'post_id' => $post->id
        ]);
        $liked = true;
    }

    // Return consistent response
    return response()->json([
        'message' => $liked ? 'Post liked successfully' : 'Post unliked successfully',
        'liked' => $liked,
        'like_count' => Like::where('post_id', $post->id)->count()
    ], 200);
}
}