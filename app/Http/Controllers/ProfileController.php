<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function profile()
    {
        return view('/profile/index');
    }
    public function history()
    {
        return view('/profile/orderhistory');
    }

}
