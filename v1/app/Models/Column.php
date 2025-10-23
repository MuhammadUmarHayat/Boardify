<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Column extends Model
{
    use HasFactory;

    protected $table = 'columns';

    protected $fillable = [
        'board_id',
        'title',
        'position',
    ];

    // Relationship: Column belongs to a Board
    public function board()
    {
        return $this->belongsTo(Board::class, 'board_id');
    }

    // Optional: If you have tasks related to columns
    public function tasks()
    {
        return $this->hasMany(Task::class, 'column_id');
    }
}
