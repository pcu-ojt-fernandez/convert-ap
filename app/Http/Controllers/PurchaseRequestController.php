<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestApproval;
use App\Models\PurchaseRequestItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


class PurchaseRequestController extends Controller
{
    public function createRequest(Request $request){
        $fillables = $request->validate([
            'department' => 'required',
            'purpose' => 'required',
            'itemname.*' => 'required',
            'itemquantity.*' => 'required|numeric',
            'unit.*' => 'required',
            'unitprice.*' => 'required|numeric'
        ]);

        $purchase_request = PurchaseRequest::create([
            'requester_id' => auth()->id(),
            'department' => $fillables['department'],
            'total_amount' => 0,
            'purpose' => $fillables['purpose'],
            'status' => 'submitted'
        ]);
        $total_price = 0;
        foreach($request->itemname as $index => $name){
            $item_price = $request->itemquantity[$index] * $request->unitprice[$index];
            $total_price = $total_price + $item_price;
            PurchaseRequestItem::create([
                'purchase_request_id' => $purchase_request->id,
                'item_name' => $name,
                'quantity' => $request->itemquantity[$index],
                'unit' => $request->unit[$index],
                'unit_price' => $request->unitprice[$index],
                'total_price' => $item_price
            ]);
        }
        
        $purchase_request->update([
            'total_amount' => $total_price
        ]);

        return redirect('/requests');
    }

    public function createApproval(Request $request, PurchaseRequest $purchase_request){
        switch($purchase_request->status){
            case "submitted":
                $purchase_request->update([
                    'status' => 'treasury_approved'
                ]);
                PurchaseRequestApproval::create([
                    'purchase_request_id' => $purchase_request->id,
                    'approved_by' => auth()->id(),
                    'status' => 'approved',
                    'remarks' => 'N/A',
                    'approved_at' => Carbon::now()
                ]);
                break;
            case "treasury_approved":
                $purchase_request->update([
                    'status' => 'audit_approved'
                ]);
                PurchaseRequestApproval::create([
                    'purchase_request_id' => $purchase_request->id,
                    'approved_by' => auth()->id(),
                    'status' => 'approved',
                    'remarks' => 'N/A',
                    'approved_at' => Carbon::now()
                ]);
                break;
            case "audit_approved":
                $purchase_request->update([
                    'status' => 'president_approved'
                ]);

                PurchaseRequestApproval::create([
                    'purchase_request_id' => $purchase_request->id,
                    'approved_by' => auth()->id(),
                    'status' => 'approved',
                    'remarks' => 'N/A',
                    'approved_at' => Carbon::now()
                ]);

                //TODO: Purchase Order Creation
                $purchase_order = PurchaseOrder::create([
                    'purchase_request_id' => $purchase_request->id,
                    'po_number' => 'PO-'. now()->format('Ymd') . '-' . $purchase_request->id,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'total_price' => $purchase_request->total_amount
                ]);
                foreach($purchase_request->items as $index => $item){
                    PurchaseOrderItem::create([
                        'purchase_order_id' => $purchase_order->id,
                        'item_name' => $item->item_name,
                        'quantity' => $item->quantity,
                        'unit' => $item->unit,
                        'unit_price' => $item->unit_price,
                        'total_price' => $item->total_price
                    ]);
                }

                break;
        }
        return redirect('/requests');
    }

    public function checkRequest(PurchaseRequest $purchase_request){
        return view('editrequest', compact('purchase_request'));
    }
}
