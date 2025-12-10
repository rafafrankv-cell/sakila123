<?php

namespace App\Http\Controllers;

use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index()
    {
        return Inventory::with(['film', 'store'])->limit(100)->get();
    }

    public function show($id)
    {
        return Inventory::with(['film', 'store'])->findOrFail($id);
    }
}
