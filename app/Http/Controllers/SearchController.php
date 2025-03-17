<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class SearchController extends Controller
{
    function index(Request $request)
    {
        $query = $request->input('query');

        $results = Genre::where('name', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%")
                        ->get();

        return view('search.index', compact('results', 'query'));                
    }
}
