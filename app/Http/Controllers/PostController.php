<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = \App\Models\Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        try {
            \App\Models\Post::create($validatedData);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Failed to create post: ' . $e->getMessage()]);
        }
        return redirect()->route('posts.list')->with('success', 'Post created successfully.');
    }

    public function show($id)
    {
        $post = \App\Models\Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = \App\Models\Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        try {
            $post = \App\Models\Post::findOrFail($id);
            $post->update($validatedData);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Failed to update post: ' . $e->getMessage()]);
        }
        return redirect()->route('posts.list')->with('success', 'Post updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $post = \App\Models\Post::findOrFail($id);
            $post->delete();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to delete post: ' . $e->getMessage()]);
        }
        return redirect()->route('posts.list')->with('success', 'Post deleted successfully.');
    }
}
