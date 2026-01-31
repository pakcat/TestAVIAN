<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerTth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();
        $totalTths = CustomerTth::count();

        return view('dashboard', compact('totalCustomers', 'totalTths'));
    }
}
