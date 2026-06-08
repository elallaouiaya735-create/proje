<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'registration_number',
        'author',
        'title',
        'material_type',
        'publication_place',
        'publisher',
        'publication_date',
        'parts',
        'total_copies'
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    // copies currently borrowed
    public function borrowedCopies()
    {
        return $this->borrowings()->whereNull('returned_at')->count();
    }

    // available copies
    public function availableCopies()
    {
        return $this->total_copies - $this->borrowedCopies();
    }
}
