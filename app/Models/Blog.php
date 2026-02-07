<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Blog extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'image', 
        'title', 
        'status',
        'description',
       
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];
}
