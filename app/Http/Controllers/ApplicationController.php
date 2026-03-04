<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::all();
        return view('admin.applications', ['applications' => $applications]);
    }
    public function store(Request $request) {
        Application::create([
            'brand' => $request->brand,
            'year' => $request->year,
            'name' => $request->name,
            'phone' => $request->phone,
            'vin' => $request->vin,
            'comment' => $request->comment,
        ]);
        return back();
    }
}
