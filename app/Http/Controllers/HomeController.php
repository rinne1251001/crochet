<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $patterns = \Auth::user()->patterns()->orderBy('created_at', 'desc')->paginate(10);
        $bookmarks = \Auth::user()->bookmark_patterns()->orderBy('created_at', 'desc')->paginate(10);
        $data = [
            'patterns' => $patterns,
            'bookmarks' => $bookmarks,
        ];
        return view('home', $data);
    }
}
