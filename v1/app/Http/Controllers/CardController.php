<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Column;
use App\Models\User;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index()
    {
        $cards = Card::with(['column', 'assignedUser'])->orderBy('id', 'desc')->get();
        return view('cards.index', compact('cards'));
    }

    public function create()
    {
        $columns = Column::all();
        $users = User::all();
        return view('cards.create', compact('columns', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'column_id' => 'required|exists:columns,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|integer',
            'due_date' => 'nullable|date',
            'assigned_user_id' => 'nullable|exists:users,id',
            'label' => 'nullable|string|max:100',
            'attachment_url' => 'nullable|string',
            'position' => 'nullable|integer',
        ]);

        Card::create($validated);

        return redirect()->route('cards.index')->with('success', 'Card created successfully.');
    }

    public function show(Card $card)
    {
        return view('cards.show', compact('card'));
    }

    public function edit(Card $card)
    {
        $columns = Column::all();
        $users = User::all();
        return view('cards.edit', compact('card', 'columns', 'users'));
    }

    public function update(Request $request, Card $card)
    {
        $validated = $request->validate([
            'column_id' => 'required|exists:columns,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|integer',
            'due_date' => 'nullable|date',
            'assigned_user_id' => 'nullable|exists:users,id',
            'label' => 'nullable|string|max:100',
            'attachment_url' => 'nullable|string',
            'position' => 'nullable|integer',
        ]);

        $card->update($validated);

        return redirect()->route('cards.index')->with('success', 'Card updated successfully.');
    }

    public function destroy(Card $card)
    {
        $card->delete();
        return redirect()->route('cards.index')->with('success', 'Card deleted successfully.');
    }
}
