<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;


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

    function store(Request $request)
    {
        $posts = new Post;
        $posts -> title = $request -> title;
        $posts -> body = $request -> body;
        $posts -> user_id = Auth::id();
        $posts -> genre = $request -> genre;
        // $posts -> image_at = $imagePath;
        
        return redirect()->route('home');

    }

    function show($id)

    {

        // $posts = Post::find($id);
        // return view('posts.show', ['posts'=> $posts]);

        $posts = Post::findOrFail($id);
        return view('post.show', compact('post'));
    }

    function edit($id)
    {
        $posts = Post::find($id);

        return view('posts.edit' ,['posts' =>$posts]);
    }

    function update(Request $request, $id)

    {
        $posts = Post::find($id);

        $posts -> title = $request -> title;
        $posts -> body = $request -> body;
        $posts -> locate = $request -> locate;
        $posts -> genre = $request -> genre;
        $posts -> image_at = $request -> image_at;
        $posts -> save();


        return redirect('/home');
    }

    


}
