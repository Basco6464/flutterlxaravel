<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
   public function show($postId,Request $request)
{
     $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }
    $comments = Comment::with('user')
                        ->where('post_id', $postId)
                        ->latest()
                        ->get();

    return response()->json([
        'success' => true,
        'data' => $comments
    ]);
}
    public function store(Request $request, $postId)
    {
         $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }

        $validatedData = $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'text' => $validatedData['text'],
            'user_id' => $user->id,
            'post_id' => $postId,
        ]);

        return response()->json([
            'success' => true,
            'data' => $comment
        ], 201);
    }
        public function update(Request $request, $id)
    {
        $comment = Comments::findOrFail($id);

         $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }
        $validatedData = $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        $comment->text = $validatedData['text'];
        $comment->save();

        return response()->json([
            'success' => true,
            'data' => $comment
        ]);
    }
     public function destroy($id,Request $request)
    {
         $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }
        $comment = Comments::findOrFail($id);

      
         $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }

        $comment->delete();
        return response()->json(['success' => true, 'message' => 'Comment deleted successfully']);
    }
}