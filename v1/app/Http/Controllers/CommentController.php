<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['card', 'user'])->orderBy('id', 'desc')->get();
        return view('comments.index', compact('comments'));
    }

    public function create()
    {
        $cards = Card::all();
        $users = User::all();
        return view('comments.create', compact('cards', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_id' => 'required|exists:cards,id',
            'user_id' => 'nullable|exists:users,id',
            'body' => 'required|string',
        ]);

        Comment::create($validated);
        return redirect()->route('comments.index')->with('success', 'Comment added successfully.');
    }

    public function show(Comment $comment)
    {
        return view('comments.show', compact('comment'));
    }

    public function edit(Comment $comment)
    {
        $cards = Card::all();
        $users = User::all();
        return view('comments.edit', compact('comment', 'cards', 'users'));
    }

    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'card_id' => 'required|exists:cards,id',
            'user_id' => 'nullable|exists:users,id',
            'body' => 'required|string',
        ]);

        $comment->update($validated);
        return redirect()->route('comments.index')->with('success', 'Comment updated successfully.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->route('comments.index')->with('success', 'Comment deleted successfully.');
    }
}
