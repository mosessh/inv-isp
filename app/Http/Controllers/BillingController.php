<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Subscription;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        $subscriptions = Subscription::all();
        $invoices = Invoice::all();
        $payments = Payment::all();

        return view('billing.index', compact('customers', 'subscriptions', 'invoices', 'payments'));
    }
}
