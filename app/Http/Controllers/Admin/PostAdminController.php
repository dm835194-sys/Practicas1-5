<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostAdminController extends Controller
{
    public function index()
    {
        // Traemos los posts ordenados por los más recientes, de 15 en 15
        $posts = Post::with('author', 'category')->latest()->paginate(15);
        return view('admin.posts.index', compact('posts'));
    }
}