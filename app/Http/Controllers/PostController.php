<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;


class PostController extends Controller
{
    //
    // function home()

    // {
    //     // $post = Post::all();
    //     $posts = Post::orderBy('created_at', 'desc')->get();
    //     return view('home', compact('posts'));
    // }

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

        if ($request->hasFile('image')){
            $originalName = time() . '_' . $request->image->getClientOriginalName(); 
            $path = $request->image->storeAs('posts', $originalName, 'public');
            $post -> image_at = $path;
        }

        $post -> save();

        // $posts -> image_at = $imagePath;
        
        return redirect()->route('home');
    }

    function filter(Request $request)
    {
        $genre =$request->query('genre');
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
        // $posts = Post::find($id);
        // return view('posts.edit' ,['posts' =>$posts]);

        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    function update(Request $request, $id)

    {
        // $post = Post::find($id);

        // dd($request->all());
        $post = Post::findOrFail($id);


        $post -> title = $request -> title;
        $post -> body = $request -> body;
        $post -> locate = $request -> locate;
        $post -> genre = $request -> genre;
        // $post -> image_at = $request -> image_at;
        // $post -> save();


        // return redirect('home');


        if ($request->hasFile('image')) {

            if ($post->image_at) {
                Storage::delete('public/' . $post->image_at);
            }

            
            $path = $request->file('image')->store('public');
            $post->image_at = str_replace('public/', '', $path);
        }

        $post->save();

        return redirect()->route('home')->with('success', 'Post updated successfully');
    }


    

    // function mypage()
    // {
    //     $posts =Post::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
    //     return view('mypage.show', compact('posts'));
    // }


}
