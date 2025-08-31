<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments with filters, stats and breakdown.
     */
    public function index(Request $request)
    {
        $q = Payment::with(['invoice.customer'])
            ->when($request->filled('status'), fn($x) => $x->where('status', $request->status))
            ->when($request->filled('method'), fn($x) => $x->where('method', $request->method))
            ->when($request->filled('search'), function ($x) use ($request) {
                $s = '%' . $request->search . '%';
                $x->where('transaction_id', 'like', $s)
                  ->orWhereHas('invoice.customer', fn($q) => $q->where('name', 'like', $s));
            })
            ->when($request->filled('from'), fn($x) => $x->whereDate('created_at', '>=', $request->from))
            ->when($request->filled('to'), fn($x) => $x->whereDate('created_at', '<=', $request->to));

        $payments = $q->orderByDesc('id')->paginate(15)->withQueryString();

        // Stats for cards
        $stats = [
            'total'      => Payment::count(),
            'successful' => Payment::where('status', 'successful')->count(),
            'pending'    => Payment::where('status', 'pending')->count(),
            'failed'     => Payment::where('status', 'failed')->count(),
            'sum'        => (float) Payment::sum('amount'),
        ];

        // Filters
        $methods  = Payment::select('method')->distinct()->pluck('method')->filter();
        $byMethod = Payment::select('method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as amount'))
                        ->groupBy('method')->orderByDesc('amount')->get();

        return view('billing.payments.index', compact('payments', 'stats', 'methods', 'byMethod'));
    }

    /**
     * Show the form for creating a payment.
     */
    public function create()
    {
        return view('billing.payments.create', [
            'invoices'  => Invoice::orderByDesc('id')->pluck('invoice_number', 'id'),
            'customers' => Customer::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    /**
     * Store a new payment.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_id'     => 'required|exists:invoices,id',
            'customer_id'    => 'required|exists:customers,id',
            'amount'         => 'required|numeric|min:0',
            'method'         => 'nullable|string|max:100',
            'transaction_id' => 'nullable|string|max:150',
            'status'         => 'required|in:successful,pending,failed',
        ]);

        $payment = Payment::create($data);

        $this->updateInvoiceStatus($payment->invoice);

        return redirect()->route('billing.payments.index')->with('success', 'Payment recorded.');
    }

    /**
     * Show the form for editing a payment.
     */
    public function edit(Payment $payment)
    {
        return view('billing.payments.edit', [
            'payment'   => $payment,
            'invoices'  => Invoice::orderByDesc('id')->pluck('invoice_number', 'id'),
            'customers' => Customer::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    /**
     * Update a payment.
     */
    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'invoice_id'     => 'required|exists:invoices,id',
            'customer_id'    => 'required|exists:customers,id',
            'amount'         => 'required|numeric|min:0',
            'method'         => 'nullable|string|max:100',
            'transaction_id' => 'nullable|string|max:150',
            'status'         => 'required|in:successful,pending,failed',
        ]);

        $payment->update($data);

        $this->updateInvoiceStatus($payment->invoice);

        return redirect()->route('billing.payments.index')->with('success', 'Payment updated.');
    }

    /**
     * Delete a payment.
     */
    public function destroy(Payment $payment)
    {
        $invoice = $payment->invoice;
        $payment->delete();

        $this->updateInvoiceStatus($invoice);

        return back()->with('success', 'Payment deleted.');
    }

    /**
     * Recalculate invoice status based on total paid.
     */
    protected function updateInvoiceStatus(?Invoice $invoice)
    {
        if (!$invoice) return;

        $paid = (float) $invoice->payments()->sum('amount');
        $invoice->update([
            'status' => $paid >= (float)$invoice->amount ? 'paid' : 'pending'
        ]);
    }
}
