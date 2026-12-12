<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('posts/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required'],
        ]);

        $post = Post::create([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
        ]);

        return to_route('posts.show', $post);
    }

    public function edit(Post $post): Response
    {
        return Inertia::render('posts/Edit', [
            'post' => [
                ...$post->toArray(),
                'show_url' => route('posts.show', $post),
            ],
        ]);
    }

    public function update(Post $post, Request $request): RedirectResponse
    {
        $request->validate(['title' => ['required']]);

        $post->update($request->only(['title', 'content']));

        Inertia::flash('message', "<strong>{$post->title}</strong> has been updated.");

        return back();
    }

    public function show(Post $post): Response
    {
        return Inertia::render('posts/Show', [
            'post' => [
                ...$post->toArray(),
                'show_url' => route('posts.show', $post),
                'edit_url' => route('posts.edit', $post),
                'delete_url' => route('posts.destroy', $post),
            ],
        ]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        $post->delete();

        Inertia::flash('message', "<strong>{$title}</strong> has been deleted.");

        return to_route('home');
    }
}
