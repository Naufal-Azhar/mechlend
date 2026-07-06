<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrowing_id',
        'equipment_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
