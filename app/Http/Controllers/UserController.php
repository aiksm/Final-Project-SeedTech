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
    }

    function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
            'avatar' => 'nullable|image|max:2048' 
        ]);

        if ($request->hasFile('avatar')){
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypy($request->password);
        }

        $user->save();

        return redirect()->route('mypage')->with('success', 'Complete your profile');
    }

    public function mypage()
{
    $user = Auth::user();
    $posts = Post::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();

    return view('mypage.show', compact('user', 'posts'));
}


}
