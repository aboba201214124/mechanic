<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\orderProducts;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $orders = Order::all();
        return view('admin.index', ['orders' => $orders]);
    }
    public function changeStatus(Request $request)
    {
        Order::where('id', $request->orderId)->update(['status' => $request->status]);
        return back();
    }
}
