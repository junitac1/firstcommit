<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'title',
        'category_id',
        'author',
        'synopsis',
        'stock',
        'book_status',
        'book_cover',
        'book_code',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id'); 
    }

    public function transaction()
    {
        return $this->hasMany(Transaction::class);
    }
}
