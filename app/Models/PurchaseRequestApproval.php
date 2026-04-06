<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseRequestApproval extends Model
{
    protected $fillable = [
        'purchase_request_id', 'approved_by', 'status', 'remarks', 'approved_at'
    ];
    public function purchaseRequest(){
        return $this->belongsTo(PurchaseRequest::class, 'purchase_request_id');
    }
    public function approvedBy(){
        return $this->belongsTo(User::class, 'approved_by');
    }

}
