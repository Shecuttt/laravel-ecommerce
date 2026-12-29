<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('dashboard', [
            'orders' => $request->user()->orders()->with('items')->latest()->paginate(10),
        ]);
    }

    public function show(Request $request, string $id): View
    {
        return view('storefront.confirmation', [
            'order' => $request->user()->orders()->with('items')->findOrFail($id),
        ]);
    }
}
