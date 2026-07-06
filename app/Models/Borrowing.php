<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'borrow_date',
        'return_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function equipments()
    {
        return $this->belongsToMany(Equipment::class, 'borrowing_details')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function details()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
