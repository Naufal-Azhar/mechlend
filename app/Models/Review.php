<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['borrowing_id', 'equipment_id', 'user_id', 'rating', 'comment'];

    protected $casts = ['rating' => 'integer'];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
