<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Carbon\Carbon;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function home()
    {
        // $posts =Post::all();
        // return view('home', compact('posts'));
        // $posts = Post::orderBy('created_at', 'desc')->get();
        // return view('home', compact('posts'));

         // 6ヶ月以上前の投稿を非表示にする
         $threshold = Carbon::now()->subMonths(6);
         Post::where('created_at', '<', $threshold)->update(['is_visible' => false]);
 
         // 非表示でない投稿のみ取得
         $posts = Post::where('is_visible', true)->orderBy('created_at', 'desc')->get();
         
         return view('home', compact('posts'));

    }
    public function index()
    {
        return view('home'); // home.blade.php を表示
    }
}
