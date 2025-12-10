<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Address;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return Customer::with('address')->limit(50)->get();
    }

    public function show($id)
    {
        return Customer::with(['address'])->findOrFail($id);
    }
}
