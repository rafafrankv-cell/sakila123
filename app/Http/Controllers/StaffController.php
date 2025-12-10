<?php

namespace App\Http\Controllers;

use App\Models\Staff;

class StaffController extends Controller
{
    public function index()
    {
        return Staff::with(['store', 'address'])->get();
    }

    public function show($id)
    {
        return Staff::with(['store', 'address'])->findOrFail($id);
    }
}
