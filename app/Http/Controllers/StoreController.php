<?php

namespace App\Http\Controllers;

use App\Models\Store;

class StoreController extends Controller
{
    public function index()
    {
        return Store::with(['address', 'managerStaff'])->get();
    }

    public function show($id)
    {
        return Store::with(['address', 'managerStaff'])->findOrFail($id);
    }
}

