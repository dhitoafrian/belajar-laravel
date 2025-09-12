<?php
// app/Http/Controllers/Api/PostController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post; // ← PAKE MODEL YANG SAMA
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        // API: cuma posts milik user yang login
        $posts = Post::where('user_id', auth()->id())
                    ->select('id', 'title', 'content', 'image', 'is_published', 'created_at')
                    ->get();

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|string', // URL image
            'is_published' => 'boolean',
        ]);

        $post = Post::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $validated['image'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
            'user_id' => auth()->id(), // ← AUTO SET untuk API
        ]);

        return response()->json([
            'success' => true,
            'data' => $post,
        ], 201);
    }

    public function show($id)
    {
        $post = Post::where('id', $id)
                   ->where('user_id', auth()->id())
                   ->first();

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $post,
        ]);
    }

    public function update(Request $request, $id)
    {
        $post = Post::where('id', $id)
                   ->where('user_id', auth()->id())
                   ->first();

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'image' => 'sometimes|nullable|string',
            'is_published' => 'sometimes|boolean',
        ]);

        $post->update($validated);

        return response()->json([
            'success' => true,
            'data' => $post,
        ]);
    }

    public function destroy($id)
    {
        $post = Post::where('id', $id)
                   ->where('user_id', auth()->id())
                   ->first();

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 404);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully'
        ]);
    }
}
