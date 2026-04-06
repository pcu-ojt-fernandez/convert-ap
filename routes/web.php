<?php

use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\UserController;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestApproval;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/users', function () {
    $users = User::all();
    return view('users', compact('users'));
});
Route::get('/requests', function(){
    $requests = PurchaseRequest::with('requester')
        ->visibleTo(auth()->guard()->user())
        ->get();
    return view('requests', compact('requests'));
});

Route::get('/approvals', function () {
    $approvals = PurchaseRequestApproval::all();
    return view('approvals', compact('approvals'));
});

Route::get('/orders', function () {
    $orders = PurchaseOrder::all();
    return view('purchase-orders', compact('orders'));
});

//User Controller
Route::post('/registeruser', [UserController::class, 'registerUser']);
Route::post('/logoutuser', [UserController::class, 'logoutUser']);
Route::post('/loginuser', [UserController::class, 'loginUser']);
Route::delete('/deleteuser/{user}', [UserController::class, 'deleteUser']);
Route::get('/edituser/{user}', [UserController::class, 'editUser']);
Route::put('/edituser/{user}', [UserController::class, 'updateUser']);

//PurchaseRequestcontroller
Route::post('/createrequest', [PurchaseRequestController::class, 'createRequest']);
Route::get('/checkrequest/{purchase_request}', [PurchaseRequestController::class, 'checkRequest']);
Route::put('/createapproval/{purchase_request}', [PurchaseRequestController::class, 'createApproval']);

//PurchaseOrder Controller
Route::get('/checkorder/{purchase_order}', [PurchaseOrderController::class, 'checkOrder']);
Route::put('/poreceive/{purchase_order}', [PurchaseOrderController::class, 'receiveOrder']);
Route::put('/popaid/{purchase_order}', [PurchaseOrderController::class, 'paidOrder']);
Route::put('/pocancel/{purchase_order}', [PurchaseOrderController::class, 'cancelOrder']);