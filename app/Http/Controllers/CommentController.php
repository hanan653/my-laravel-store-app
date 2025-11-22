<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'post_id' => 'required|exists:posts,id',
        'describtion' => 'required|string|max:255',
    ]);

    Comment::create([
        'post_id' => $request->post_id,
        'describtion' => $request->describtion,
    ]);

    return redirect()->back();
}
    

}
