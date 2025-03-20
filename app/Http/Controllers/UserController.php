<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use App\Models\Post;



class UserController extends Controller
{
    function show()
    {
        $user = Auth::user();
        return view('mypage.show', compact('user'));
    }

    function edit()
    {
        $user = Auth::user();
        return view('mypage.edit', compact('user'));

        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    function update(Request $request)
    {
        $user = Auth::user();
        // $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'avatar' => 'nullable|image|max:2048' 
        ]);

        if ($request->hasFile('avatar')){
            try{
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $user->avatar = $avatarPath;
            }catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to upload.');
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        // return redirect()->route('mypage', ['id' => $user->id])->with('success', 'Complete your profile');
        return redirect()->route('mypage')->with('success', ' Complete your profile');
        // return redirect()->route('mypage.show', ['id' => Auth::id()])->with('success', '更新が完了しました');


    }

    function mypage()
    {
        $user = Auth::user();
        $posts = Post::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();

        return view('mypage.show', compact('user', 'posts'));
    }

    public function index()
    {
        return view('mypage'); // ビューを表示
    }

    // function update(Request $request, $id)
    // {
    //     $user = User::findOrFail($id);
    //     $user->update($request->all());
    // }

    // function edit($id)
    // {
    //     $post = Post::findOrFail($id);
    //     return view('posts.edit', compact('post'));
    // }


}
