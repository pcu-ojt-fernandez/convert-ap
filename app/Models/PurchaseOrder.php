<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'purchase_request_id','po_number','status','payment_status','total_price'
    ];
    public function items(){
        return $this->hasMany(PurchaseOrderItem::class, 'purchase_order_id');
    }
}
