<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    //
    function home()
    {
        $posts = Post::all();

        return view('/home');

    }

    function create()
    {
        return view('posts.create');
    }

}
