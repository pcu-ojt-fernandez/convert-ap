<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PurchaseRequest extends Model
{
    protected $fillable = [
        'requester_id', 'department', 'total_amount', 'purpose', 'status'
    ];
    public function requester(){
        return $this->belongsTo(User::class, 'requester_id');
    }
    public function items(){
        return $this->hasMany(PurchaseRequestItem::class, 'purchase_request_id');
    }

    public function scopeVisibleTo($query, $user){
        //Show all if admin
        if($user->role === 'admin'){
            return $query;
        }

        //Only what that user submitted
        if($user->role === 'user'){
            return $query->where('requester_id', $user->id);
        }

        $statusMap = [
            'treasury' => ['submitted'],
            'audit' => ['treasury_approved'],
            'president' => ['audit_approved']
        ];
        //This checks all of statusMap if one of them is the same with the user's role, it returns
        //the value associated with that role
        $allowedStatuses = $statusMap[$user->role] ?? [];

        //Then we return all request with that status
        return $query->wherein('status', $allowedStatuses);
    }
}
