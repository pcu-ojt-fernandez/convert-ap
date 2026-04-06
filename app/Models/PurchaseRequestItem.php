<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class PurchaseRequestItem extends Model
{
    protected $fillable = [
        'purchase_request_id', 'item_name', 'quantity', 'unit', 'unit_price', 'total_price'
    ];

    public function purchaseRequest(){
        return $this->belongsTo(PurchaseRequest::class, 'purchase_request_id');
    }
}
