<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function store($patternId) {
        $user = \Auth::user();
        if (!$user->is_bookmark($patternId)) {
            $user->bookmark_patterns()->attach($patternId);
        }
        return back();
    }
    public function destroy($patternId) {
        $user = \Auth::user();
        if ($user->is_bookmark($patternId)) {
            $user->bookmark_patterns()->detach($patternId);
        }
        return back();
    }
}
