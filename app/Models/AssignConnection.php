<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignConnection extends Model
{
    protected $fillable = [
        'user_id',
        'biodata_id',
        'package_purchase_id',
        'status',

    ];

    // App\Models\AssignConnection.php তে যোগ করুন

public function purchase()
{
    return $this->belongsTo(MyPurchase::class, 'package_purchase_id');
}



public function biodata()
{
   
    return $this->belongsTo(User::class, 'biodata_id');
}
}
