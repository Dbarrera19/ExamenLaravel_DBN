<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogDBN_Controller extends Controller
{
    /**
     * Mostrar todos los posts con sus comentarios y autores usando eager loading
     */
    public function index()
    {
        // Eager loading: cargamos los posts con sus usuarios y comentarios
        $posts = Post::with(['user', 'comments.user'])->get();

        return view('posts_DBN', compact('posts'));
    }

    /**
     * Mostrar un post específico con sus comentarios
     */
    public function show(Post $post)
    {
        // Eager loading para un post específico
        $post->load(['user', 'comments.user']);

        return view('post_detail_DBN', compact('post'));
    }
}
