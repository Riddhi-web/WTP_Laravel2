<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IssuedBook extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'book_name',
        'author',
        'category',
        'issue_date',
        'return_date',
    ];
}
