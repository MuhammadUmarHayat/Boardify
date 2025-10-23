<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'column_id',
        'title',
        'description',
        'priority',
        'due_date',
        'assigned_user_id',
        'label',
        'attachment_url',
        'position',
    ];

    // Relationships
    public function column()
    {
        return $this->belongsTo(Column::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}
