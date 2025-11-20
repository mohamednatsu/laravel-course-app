<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{



    public $allposts = [
        [
            'id' => 1,
            'user_id' => 101,
            'user_name' => 'Mohamed Salih',
            'title' => 'How to Learn Laravel Fast',
            'description' => 'Laravel is one of the most powerful PHP frameworks. In this post, I explain the best way to start: learning routes, controllers, migrations, and Blade templates before moving to advanced features like APIs and queues.'
        ],
        [
            'id' => 2,
            'user_id' => 102,
            'user_name' => 'Sara Ahmed',
            'title' => 'Best Practices for Building REST APIs',
            'description' => 'REST API development requires clean routing, proper request validation, resource controllers, and consistent JSON responses. Here I share a practical checklist to build scalable APIs.'
        ],
        [
            'id' => 3,
            'user_id' => 103,
            'user_name' => 'Khaled Youssef',
            'title' => 'Tips to Improve Your Coding Skills',
            'description' => 'Improving as a developer requires consistent practice, reading clean code, learning design patterns, and contributing to open-source projects. These steps helped me improve my skills significantly.'
        ],
        [
            'id' => 4,
            'user_id' => 104,
            'user_name' => 'Nour Hassan',
            'title' => 'Why You Should Use Git Everyday',
            'description' => 'Git is not only for team projects. Even solo developers benefit from version control, branches, rollbacks, and backups. In this post, I explain how using Git daily saves time and prevents data loss.'
        ],
        [
            'id' => 5,
            'user_id' => 105,
            'user_name' => 'Ahmed Adel',
            'title' => 'Mastering JavaScript in 2025',
            'description' => 'JavaScript is evolving faster than ever. ES modules, async/await, and modern frameworks like Vue, React, and Svelte are essential. This guide explains what to focus on this year.'
        ],
    ];
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }


    public function show($id)
    {
        // Logic to retrieve a single post by its ID

        $post = Post::find($id); // single model object


        if (!$post) {
            abort(404, 'Post not found');
        }

        return view('posts.show', compact('post'));
    }

    public function create()
    {

        return view('posts.create');
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'user_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $title = $request->input('title');
        $description = $request->input('description');
        $user_name = $request->input('user_name');

        // the user_id will be random number
        $user_id = rand(100, 999);


        Post::create([
            'title' => $title,
            'description' => $description,
            'user_name' => $user_name,
            'user_id' => $user_id,
        ]);


        // In real app you would save to database
        // For now, just return success message
        return back()->with('success', 'Post created successfully!');
    }


    public function edit($id)
    {
        $post = collect($this->allposts)->firstWhere('id', $id);
        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, $id)
    {
        // Validation
        $request->validate([
            'user_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        $title = $request->input('title');
        $description = $request->input('description');


        $post = Post::find($id);
        $post->update([
            'title' => $title,
            'description' => $description,
        ]);

        // Normally you would update DB here

        return back()->with('success', 'Post updated successfully!');
    }


    public function destroy($id)
    {
        $post = Post::find($id);
        $post->delete();
        return back()->with('success', 'Post deleted successfully!');
    }


}
