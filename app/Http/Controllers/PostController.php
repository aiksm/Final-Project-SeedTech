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
        $post = Post::all();
        return view('home', compact('posts'));
    }

    function create()

    {
        return view('posts.create');
    }

    function store(Request $request)
    {
        $post = new Post;
        $post -> title = $request -> title;
        $post -> body = $request -> body;
        $post -> user_id = Auth::id();
        $post -> genre = $request -> genre;
        $post -> locate = $request -> locate;
        // dd($request);
        $path = $request->file('image')->store('public/posts/');
        $post -> image_at = $request -> image_at;

        // if ($request->hasFile('image')){
        //     $path = $request->file('image')->store('posts', 'public');
        //     $post->image_at = $path;
        // }

        $post -> save();

        // $posts -> image_at = $imagePath;
        
        return redirect()->route('home');
    }

    function filter(Request $request)
    {
        $genre =$request->genre;
        $posts = Post::where('genre', $genre)->get();

        return response()->json($posts);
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
        // $posts -> image_at = $request -> image_at;
        $posts -> save();


        return redirect('home');
    }

    // function mypage()
    // {
    //     $posts =Post::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
    //     return view('mypage.show', compact('posts'));
    // }


}
