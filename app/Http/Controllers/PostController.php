<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;


class PostController extends Controller
{
    /**
     * 投稿作成画面を表示
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * 新規投稿を保存
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'genre' => 'required|string',
            'locate' => 'nullable|string',
            'custom_locate' => 'nullable|string|max:255', // カスタム入力用
            'image' => 'required|image|max:2048'
        ]);

        $post = new Post();
        $post->title = $request->title;
        $post->body = $request->body;
        $post->user_id = Auth::id();
        $post->genre = $request->genre;
        // $post->locate = $request->locate;

        $location = $request->input('locate');
        if ($request->filled('custom_locate')) {
        $location = $request->input('custom_locate'); // カスタム入力の値を優先
        }
        $post->locate = $location;

        // 画像アップロード処理
        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $path = $request->file('image')->storeAs('posts', $filename, 'public');
            $post->image_at = $path;
        } 
        // else {
        //     $post->image_at = null; // 画像なしでも投稿できるように明示的に設定
        // }

        $post->save();

        return redirect()->route('home')->with('success', 'Post created successfully.');
    }

    /**
     * 特定のジャンルで投稿をフィルタリング
     */
    public function filter(Request $request)
    {
        $genre = $request->query('genre');
        $posts = Post::where('genre', $genre)->get();
        
        return response()->json($posts);
    }

    /**
     * 投稿詳細を表示
     */
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    /**
     * 投稿編集画面を表示
     */
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    /**
     * 投稿を更新
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'genre' => 'required|string',
            'locate' => 'nullable|string',
            'custom_locate' => 'nullable|string', // 手入力の location を許可
            'image' => 'nullable|image|max:2048'
        ]);

        $post = Post::findOrFail($id);
        $post->title = $request->title;
        $post->body = $request->body;
        // $post->locate = $request->locate;
        $post->genre = $request->genre;

        // 🔹 Location の処理
        $location = $request->input('locate'); // `select` の値
        if ($request->filled('custom_locate')) {
            $location = $request->input('custom_locate'); // `input` の値を優先
        }
        $post->locate = $location;



    // 画像更新処理
    if ($request->hasFile('image')) {
        if ($post->image_at) {
            Storage::delete('public/' . $post->image_at);
        }
        
        $filename = time() . '_' . $request->file('image')->getClientOriginalName();
        $path = $request->file('image')->storeAs('posts', $filename, 'public');
        $post->image_at = $path;
    }

    $post->save();

    return redirect()->route('mypage')->with('success', 'Post updated successfully.');
    }

    // 検索 home → index?
    public function index(Request $request)
    {
    $query = $request->input('query'); // 検索ワードを取得

    if (!empty($query)) {
        // 検索ワードがある場合のみ取得
        $posts = Post::where('title', 'LIKE', "%{$query}%")
                     ->orWhere('body', 'LIKE', "%{$query}%")
                     ->orderBy('created_at', 'desc')
                     ->get();
    } else {
        // 検索ワードがなければ全投稿を取得
        $posts = Post::orderBy('created_at', 'desc')->get();
    }

    return view('home', compact('posts', 'query'));
    }

    function destroy($id)
    {
        $post = Post::findOrFail($id);

        // 画像がある場合、ストレージから削除
        if ($post->image_at) {
            \Storage::delete('public/' . $post->image_at);
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Delete Completed');
    }

}

















    //
    // function home()

    // {
    //     // $post = Post::all();
    //     $posts = Post::orderBy('created_at', 'desc')->get();
    //     return view('home', compact('posts'));
    // }
