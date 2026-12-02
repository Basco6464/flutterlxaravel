<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Post;
class PostController extends Controller
{
    public function index(Request $request){
    $user = $request->user(); // authenticated user
    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }
    $posts = Post::with([
    'user.profile',
    'comments.user.profile',
    'likes.user.profile'
])->latest()->get();
        foreach($posts as $post){
            $post->liked = $post->likes->contains('user_id', auth()->guard('api')->id());
            $post->likeCount = $post->likes->count();
            $post->commentCount = $post->comments->count();
        }
        return response()->json([
        'status'  => 200,
        'message' => 'Posts retrieved successfully',
        'data'    => $posts,
], 200);
     }
     public function store(Request $request)
{
    $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('posts', 'public');
    }

    $post = Post::create([
        'title' => $validated['title'],
        'image' => $imagePath,
        'user_id' => $user->id,
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Create success',
        'data' => $post
    ], 201);
}
 public function show($id, Request $request)
{
    $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }

    // Load the post with user, comments with user, and likes
    $post = Posts::with([
        'user:id,name,image',                 // post author
        'comments.user:id,name,image',        // comment author
        'likes'                               // likes
    ])->findOrFail($id);

    // Add dynamic fields
    $post->setAttribute('likes_count', $post->likes()->count());
    $post->setAttribute('comments_count', $post->comments()->count());
    $post->setAttribute('liked', $post->likes()->where('user_id', $user->id)->exists());

    return response()->json([
        'status' => 200,
        'message' => 'Post retrieved successfully',
        'data' => $post,
    ]);
}
        public function update(Request $request, $id)
    {
        $post = Posts::findOrFail($id);
        $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('posts', 'public');
            $post->image = $imagePath;
        }
        $post->title = $validatedData['title'];
        $post->save();
        return response()->json($post);
    }
     public function destroy($id,Request $request)
    {
        $post = Posts::findOrFail($id);
        $user = $request->user(); // authenticated user

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthenticated'
        ], 401);
    }
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();
        return response()->json(['message' => 'Post deleted successfully']);
    }
}