<?php

namespace App\Http\Controllers;

use App\Models\Column;
use Illuminate\Http\Request;
use App\Interfaces\ColumnInterface;

class ColumnController extends Controller //implements ColumnInterface
{
    // Show all columns
    public function index()
    {
        $columns = Column::all();
        return view('columns.index', compact('columns'));
    }

    // Show form to create new
    public function create()
    {
        return view('columns.create');
    }

    // Store new column
    public function store(Request $request)
    {
        $validated = $request->validate([
            'board_id' => 'required|integer|exists:boards,id',
            'title' => 'required|string|max:200',
            'position' => 'nullable|integer',
        ]);

        Column::create($validated);
        return redirect()->route('columns.index')->with('success', 'Column created successfully!');
    }

    // Show single column
    public function show($id)
    {
        $column = Column::findOrFail($id);
        return view('columns.show', compact('column'));
    }

    // Show edit form
    public function edit($id)
    {
        $column = Column::findOrFail($id);
        return view('columns.edit', compact('column'));
    }

    // Update column
    public function update(Request $request, $id)
    {
        $column = Column::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'position' => 'nullable|integer',
        ]);

        $column->update($validated);
        return redirect()->route('columns.index')->with('success', 'Column updated successfully!');
    }

    // Delete column
    public function destroy($id)
    {
        $column = Column::findOrFail($id);
        $column->delete();
        return redirect()->route('columns.index')->with('success', 'Column deleted successfully!');
    }
}
