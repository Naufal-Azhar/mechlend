<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments';

    protected $fillable = [
        'category_id',
        'name',
        'serial_number',
        'image',
        'total_stock',
        'available_stock',
    ];

    protected $casts = [
        'total_stock' => 'integer',
        'available_stock' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->belongsToMany(Borrowing::class, 'borrowing_details')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/equipments/' . $this->image) : null;
    }
}
