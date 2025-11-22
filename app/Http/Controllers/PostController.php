<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
Use App\Models\Comment;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::with('comments')->paginate(5);
       // dd($posts->pluck('title'));
        return view('post.index', compact('posts'));
    }

    public function create()
    {
       
        return view('post.create');
    }

    public function store(Request $request) {
        $request->validate ([
            'title'=>'required|string|max:255',
            'author'=>'required|string|max:255',
        ]);
        Post::create(
            [
                'title'=>$request->title,
                'author'=>$request->author,
            ]
            );
            return redirect()->route('posts.index');
    }
    

}
