<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Post;



class UserController extends Controller
{
    /**
     * マイページ表示
     */
    public function mypage()
    {
        $user = Auth::user();
        $posts = Post::where('user_id', $user->id)
                     ->orderBy('created_at', 'desc')
                     ->get();

        // dd(request()->url());
        // dd(session()->all());

        return view('mypage.show', compact('user', 'posts'));
    }
    /**
     * ユーザー情報の表示
     */
    public function show()
    {
        return $this->mypage(); // mypage() を再利用
    }

    /**
     * ユーザー情報の編集画面
     */
    public function edit()
    {
        $user = Auth::user();
        return view('mypage.edit', compact('user'));
    }
    /**
     * ユーザー情報の更新処理
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'avatar' => 'nullable|image|max:2048'
        ]);

        // アバター画像のアップロード処理
        if ($request->hasFile('avatar')) {
            try {
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $user->avatar = $avatarPath;
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to upload.');
            }
        }
        // ユーザー情報を更新
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        // dd(session()->all());



        return redirect()->route('mypage');
        // return to_route('mypage');
    }

    public function destroy(Request $request)
    {
    $user = Auth::user(); // 現在のログインユーザーを取得

    // ユーザーを削除
    $user->delete();

    // ログアウトしてホームへリダイレクト
    Auth::logout();

    return redirect('/')->with('status', 'Account deleted successfully.');
    }
}



    // function show()
    // {
    //     $user = Auth::user();
    //     return view('mypage.show', compact('user'));
    // }

    // function edit()
    // {
    //     $user = Auth::user();
    //     return view('mypage.edit', compact('user'));

    //     $post = Post::findOrFail($id);
    //     return view('posts.edit', compact('post'));
    // }

    // function update(Request $request)
    // {
    //     $user = Auth::user();
    //     // $user = User::findOrFail($id);

    //     $request->validate([
    //         'name' => 'required|string|max:20',
    //         'email' => 'required|email|unique:users,email,' . $user->id,
    //         'password' => 'nullable|min:6',
    //         'avatar' => 'nullable|image|max:2048' 
    //     ]);

    //     if ($request->hasFile('avatar')){
    //         try{
    //             $avatarPath = $request->file('avatar')->store('avatars', 'public');
    //             $user->avatar = $avatarPath;
    //         }catch (\Exception $e) {
    //             return redirect()->back()->with('error', 'Failed to upload.');
    //         }
    //     }

    //     $user->name = $request->name;
    //     $user->email = $request->email;

    //     if ($request->filled('password')) {
    //         $user->password = bcrypt($request->password);
    //     }

    //     $user->save();

    //     // return redirect()->route('mypage', ['id' => $user->id])->with('success', 'Complete your profile');
    //     return redirect()->route('mypage')->with('success', ' Complete your profile');
    //     // return redirect()->route('mypage.show', ['id' => Auth::id()])->with('success', '更新が完了しました');


    // }

    // function mypage()
    // {
    //     $user = Auth::user();
    //     $posts = Post::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();

    //     return view('mypage.show', compact('user', 'posts'));
    // }

    // public function index()
    // {
    //     return view('mypage'); // ビューを表示
    // }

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


// }
