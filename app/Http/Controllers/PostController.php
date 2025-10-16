<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::simplePaginate(12); // Ambil data dengan pagination
        return view('blog', compact('posts'));
    }
}
