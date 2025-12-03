<?php

namespace App\Http\Controllers;

use App\Models\posts;
use Illuminate\Http\Request;

use function Pest\Laravel\post;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = posts::all();
        return view('showposts', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('createposts');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required |string | max:255',
            'discription' => 'required |string ',
        ]);

        // $post =new posts();
        // $post->title=$request->input('title');
        // $post->discription=$request->input('discription');
        // $post->save();
        posts::create($request->all(['title', 'discription']));

        return redirect()->route('showposts')->with('success', 'post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(posts $posts)
    {
        return view('showposts');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(posts $posts)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, posts $posts)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(posts $posts)
    {
        //
    }
}
