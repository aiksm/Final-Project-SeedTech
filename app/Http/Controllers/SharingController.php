<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SharingController extends Controller
{
    function index()

    {
        return view('sharing.index');
    }
}
