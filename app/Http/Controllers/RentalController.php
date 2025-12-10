<?php

namespace App\Http\Controllers;

use App\Models\Rental;

class RentalController extends Controller
{
    public function index()
    {
        return Rental::with(['customer', 'inventory.film', 'staff'])
            ->limit(50)
            ->get();
    }

    public function show($id)
    {
        return Rental::with(['customer', 'inventory.film', 'staff'])
            ->findOrFail($id);
    }
}
