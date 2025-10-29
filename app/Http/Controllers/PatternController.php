<?php

namespace App\Http\Controllers;

use App\Models\Pattern;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PatternController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $popular_patterns = Pattern::withCount('bookmarks') 
            ->orderBy('bookmarks_count', 'desc') 
            ->paginate(10);
        $newest_patterns = Pattern::orderBy('created_at', 'desc')
            ->paginate(10);
        return view('patterns.index', [
            'popular_patterns' => $popular_patterns,
            'newest_patterns' => $newest_patterns,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pattern = new Pattern();
        $data = session('making_data', null);

        return view('patterns.create', [
            'pattern' => $pattern,
            'data' => $data,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|max:255',
            'body' => 'required'
        ]);
        $pattern = new Pattern();
        $pattern->user_id = \Auth::id();
        $pattern->title = $request->title;
        $pattern->body = $request->body;
        $pattern->data = session('making_data');
        $pattern->save();

        session()->forget('making_data');

        return redirect(route('patterns.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pattern  $pattern
     * @return \Illuminate\Http\Response
     */
    public function show(Pattern $pattern)
    {
        $data = $pattern->data;
        return view('patterns.show', compact('pattern', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pattern  $pattern
     * @return \Illuminate\Http\Response
     */
    public function edit(Pattern $pattern)
    {
        $this->authorize($pattern);
        $data = ['pattern' => $pattern];
        return view('patterns.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pattern  $pattern
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pattern $pattern)
    {
        $this->authorize($pattern);
        $this->validate($request, [
            'title' => 'required|max:255',
            'body' => 'required'
        ]);
        $pattern->title = $request->title;
        $pattern->body = $request->body;
        $pattern->save();
        return redirect(route('patterns.show', $pattern));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pattern  $pattern
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pattern $pattern)
    {
        $this->authorize($pattern);
        $pattern->delete();
        return redirect(route('patterns.index'));
    }

    public function bookmark_patterns()
    {
        $patterns = \Auth::user()->bookmark_patterns()->orderBy('created_at', 'desc')->paginate(10);
        $data = [
            'patterns' => $patterns,
        ];
        return view('patterns.bookmarks', $data);
    }

    public function makingCreate()
    {
        $edit = false;
        return view('making', compact('edit'));
    }

    public function storeFromMaking(Request $request)
    {
        $data = $request->input('data');
        session(['making_data' => $data]);
        return redirect()->route('patterns.create');
    }

    public function makingEdit(Pattern $pattern)
    {
        $edit = true;
        $data = $pattern->data ?? null;
        return view('making', compact('edit', 'pattern', 'data'));
    }

}


