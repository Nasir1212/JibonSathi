<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
       'name', 'email', 'provider', 'provider_id', 'gender', 'age', 'height', 
    'location', 'religion', 'mothertongue', 'occupation', 'maritalstatus', 
    'avatar', 'user_type', 'status', 'pending', 'priority', 'password', 
    'details', 'weight', 'bodytype', 'blood', 'smoke', 'complexion', 'dob', 
    'country', 'grewup', 'fatherstatus', 'motherstatus', 'brothers', 
    'sisters', 'education', 'profession', 'university', 'income', 
    'workingwith', 'userphone', 'userfacebook', 'testimonial', 
    'payment_id', 'paying_amount', 'blnc_transection', 'payment_date', 'payment_exp',
    'gimage1', 'gimage2', 'gimage3', 'gimage4','familystatus',
    'familytype','pregender', 'premaritalstatus', 'prereligion', 'preage', 
    'preeducation', 'preoccupation', 'preheight', 'preweight', 
    'presmoke', 'prebodytype', 'precomplexion', 'prediet', 'aboutpartner'

    ];
   
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function myPurchases()
{
    return $this->hasMany(MyPurchase::class, 'user_id', 'id')->orderBy('id', 'desc');
}
public function connections()
{
    return $this->hasMany(\App\Models\AssignConnection::class, 'user_id');
}

public function hasConnectedWith($biodataUserId)
{
    return $this->connections()->where('biodata_id', $biodataUserId)->exists();
}

public function ConnectedWith(){
        return $this->hasMany(\App\Models\AssignConnection::class, 'biodata_id');

}


public function getActivePurchase()
{
    return $this->myPurchases()
        ->with('package') // প্যাকেজ টেবিল থেকে views এবং valid নিয়ে আসবে
        ->get()
        ->filter(function($purchase) {
            $package = $purchase->package;
            if (!$package) return false;

       
            $expiryDate = \Carbon\Carbon::parse($purchase->created_at)->addDays($package->valid);
            $isNotExpired = now()->lte($expiryDate);

            
            $usedCount = \App\Models\AssignConnection::where('package_purchase_id', $purchase->id)->count();
            $hasViewsLeft = $usedCount < $package->views;

            return $isNotExpired && $hasViewsLeft;
        })
        ->first();
}

public function totalRemainingViews()
{
    $allPurchases = $this->myPurchases()->with('package')->get();
    $totalAvailable = 0;
    $totalUsed = 0;

    foreach ($allPurchases as $purchase) {
        $package = $purchase->package;
        if ($package) {
            $expiryDate = \Carbon\Carbon::parse($purchase->created_at)->addDays($package->valid);
            if (now()->lte($expiryDate)) {
                $totalAvailable += $package->views;
                $totalUsed += \App\Models\AssignConnection::where('package_purchase_id', $purchase->id)->count();
            }
        }
    }

    return $totalAvailable - $totalUsed;
}

}
