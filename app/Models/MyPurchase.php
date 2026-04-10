<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyPurchase extends Model
{
   use HasFactory;

    protected $table = 'my_purchases';

    protected $fillable = [
        'user_id',
        'package_id',
        'payment_id',
        'paying_amount',
        'currency',
        'blnc_transection',
        'method',
        'payment_date',
        'status',
    ];

    // ইউজারের সাথে রিলেশন
    public function user()
    {
        return $this->belongsTo(User::class);
    }

       
public function package() {
    return $this->belongsTo(Package::class, 'package_id');
}

// এবং এটি AssignConnection এর সাথেও যুক্ত থাকবে
public function usedConnections() {
    return $this->hasMany(AssignConnection::class, 'package_purchase_id');
}
protected $casts = [
    'payment_date' => 'datetime',
];
}
