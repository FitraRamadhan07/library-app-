<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowings extends Model
{
    protected $table = "Borrowings";
    protected $fillable = [
        "user_id",
        "book_id",
        "borrow_at",
        "return_at",
        "status"
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function borrowing(){
        return $this->belongsTo(Book::class);
    }
}
