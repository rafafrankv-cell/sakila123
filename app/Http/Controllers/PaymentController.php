<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        return Payment::with(['customer', 'staff', 'rental'])->limit(50)->get();
    }

    public function show($id)
    {
        return Payment::with(['customer', 'staff', 'rental'])->findOrFail($id);
    }
}
