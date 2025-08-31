<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $q = Invoice::with('customer')
            ->when($request->filled('status'), fn($x) => $x->where('status', $request->status))
            ->when($request->filled('search'), function ($x) use ($request) {
                $s = '%'.$request->search.'%';
                $x->where('invoice_number','like',$s)
                  ->orWhereHas('customer', fn($q) => $q->where('name','like',$s));
            });

        $invoices = $q->orderByDesc('id')->paginate(15)->withQueryString();

        $stats = [
            'total'   => Invoice::count(),
            'paid'    => Invoice::where('status', 'paid')->count(),
            'pending' => Invoice::where('status', 'pending')->count(),
            'overdue' => Invoice::where('status', 'pending')
                                ->whereDate('due_date', '<', Carbon::today())->count(),
        ];

        return view('billing.invoices.index', compact('invoices','stats'));
    }

    public function create()
    {
        return view('billing.invoices.create', [
            'customers'=>Customer::pluck('name','id')
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount'      => 'required|numeric|min:0',
            'due_date'    => 'required|date',
            'status'      => 'required|in:paid,pending,overdue', // ✅ fixed
        ]);

        // invoice_number will auto-generate from model
        Invoice::create($data);

        return redirect()->route('billing.invoices.index')->with('success','Invoice created');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('customer','payments');
        return view('billing.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        return view('billing.invoices.edit', [
            'invoice'   => $invoice,
            'customers' => Customer::pluck('name','id')
        ]);
    }

    public function update(Request $r, Invoice $invoice)
    {
        $data = $r->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount'      => 'required|numeric|min:0',
            'due_date'    => 'required|date',
            'status'      => 'required|in:paid,pending,overdue', // ✅ fixed
        ]);

        $invoice->update($data);

        return redirect()->route('billing.invoices.index')->with('success','Invoice updated');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return back()->with('success','Invoice deleted');
    }
}
