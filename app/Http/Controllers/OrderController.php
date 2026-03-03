<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\CartServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create()
    {
        return view('/profile/appcreate');
    }
    public function store(Request $r)
    {
        $order = Order::create([
                'name' => $r->name,
                'phone' => $r->phone,
                'address' => $r->address,
                'user_id' => Auth::user()->id,
                'comment' => $r->comment,
                'status' => 0,
                'price' => CartServices::count()['sum']
        ]
        );
        $cart = Auth::user()->cart;
        foreach ($cart as $item) {
            $order->products()->attach($item, ['quantity' => $item->pivot->quantity, 'price' => $item->price] );
        }
        return redirect('/');
    }
}
