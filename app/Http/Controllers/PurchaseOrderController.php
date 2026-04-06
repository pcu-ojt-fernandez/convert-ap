<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function checkOrder(PurchaseOrder $purchase_order){
        return view('purchase-order-items', compact('purchase_order'));
    }
    public function receiveOrder(PurchaseOrder $purchase_order){
        $purchase_order->update([
            'status' => 'received'
        ]);
        return redirect('/orders');
    }

    public function paidOrder(PurchaseOrder $purchase_order){
        $purchase_order->update([
            'payment_status' => 'paid'
        ]);
        return redirect('/orders');
    }

    public function cancelOrder(PurchaseOrder $purchase_order){
        $purchase_order->update([
            'status' => 'cancelled',
            'payment_status' => 'cancelled'
        ]);
    }
}
