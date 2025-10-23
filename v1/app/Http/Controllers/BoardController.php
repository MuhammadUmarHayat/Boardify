<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BoardController extends Controller
{
    // Display all boards
    public function index()
    {
        $boards = Board::with('owner')->latest()->get();
        return view('boards.index', compact('boards'));
    }

    // Show create form
    public function create()
    {
        return view('boards.create');
    }

    // Store new board
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
        ]);

        Board::create([
            'title' => $request->title,
            'description' => $request->description,
            'owner_id' => Auth::id() ?? 1, // fallback for testing
        ]);

        return redirect()->route('boards.index')->with('success', 'Board created successfully!');
    }

    // Show a single board
    public function show(Board $board)
    {
        return view('boards.show', compact('board'));
    }

    // Show edit form
    public function edit(Board $board)
    {
        return view('boards.edit', compact('board'));
    }

    // Update board
    public function update(Request $request, Board $board)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
        ]);

        $board->update($request->only('title', 'description'));

        return redirect()->route('boards.index')->with('success', 'Board updated successfully!');
    }

    // Delete board
    public function destroy(Board $board)
    {
        $board->delete();
        return redirect()->route('boards.index')->with('success', 'Board deleted successfully!');
    }
}
