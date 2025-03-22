<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use App\Models\Post;
use Carbon\Carbon;



class SearchController extends Controller
{

    // public function search(Request $request)
    
    // {
    //     $posts = null; // デフォルトでは何も表示しない
    
    //     if ($request->has('search') && !empty($request->search)) {
    //         $posts = Post::where('title', 'like', '%' . $request->search . '%')
    //                     ->orWhere('body', 'like', '%' . $request->search . '%')
    //                     ->orderBy('created_at', 'desc')
    //                     ->get();
    //         }
    
    //     return view('search.index', compact('posts'));
    // }


    public function search(Request $request)
    {
        $posts = collect(); // デフォルトでは空のコレクション（何も表示しない）
        $query = $request->input('search');

        if (!empty($query)) {
            $posts = Post::where('title', 'like', "%{$query}%")
                        ->orWhere('body', 'like', "%{$query}%")
                        ->orderBy('created_at', 'desc')
                        ->get();
        }

        // 🔥 直近1週間の投稿からランダムに5件取得（おすすめ投稿）
        $recommendedPosts = Post::where('created_at', '>=', Carbon::now()->subWeek())
                                ->inRandomOrder()
                                ->take(3)
                                ->get();

        return view('search.index', compact('posts', 'query', 'recommendedPosts'));
    }



}