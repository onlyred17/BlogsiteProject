<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PostService;  // ✅ import your service

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $this->postService->store($request);

        return redirect()
            ->route('posts.create')
            ->with('success', 'Post created successfully!');
    }
}
