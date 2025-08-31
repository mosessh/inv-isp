<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Router;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::when($request->filled('search'), function ($q) use ($request) {
                $s = '%' . $request->search . '%';
                $q->where('name','like',$s)
                  ->orWhere('email','like',$s)
                  ->orWhere('phone','like',$s)
                  ->orWhere('region','like',$s);
            })
            ->latest('id')->paginate(15);

        // Extended stats for dashboard & doughnut chart
        $stats = [
            'total' => Customer::count(),
            'withRouters' => Customer::has('routers')->count(),
            'withoutRouters' => Customer::doesntHave('routers')->count(),

            'active' => Customer::whereHas('routers', fn($q) => $q->where('status','active'))->count(),
            'inactive' => Customer::whereHas('routers', fn($q) => $q->where('status','inactive'))->count(),
            'unknown' => Customer::whereHas('routers', fn($q) => $q->where('status','unknown'))->count(),

            'assigned' => Customer::has('routers')->count(),
            'unassigned' => Customer::doesntHave('routers')->count(),
            'available' => Router::whereNull('customer_id')->count(),
        ];

        return view('customers.index', compact('customers','stats'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'region' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
        ]);

        Customer::create($data);
        return redirect()->route('customers.index')->with('success','Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['routers.location','accessPoints.router','accessPoints.location']);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'region' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
        ]);

        $customer->update($data);
        return redirect()->route('customers.index')->with('success','Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return back()->with('success','Customer deleted successfully.');
    }

    public function import(Request $request)
    {
        $request->validate(['csv'=>'required|file|mimes:csv,txt']);

        $rows = array_map('str_getcsv', file($request->file('csv')->getRealPath()));
        $header = array_map('trim', array_shift($rows));

        foreach ($rows as $row) {
            $data = array_combine($header, $row);
            if (!$data) continue;

            Customer::updateOrCreate(
                ['email' => $data['email'] ?? null],
                [
                    'name' => $data['name'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'region' => $data['region'] ?? null,
                    'address' => $data['address'] ?? null,
                ]
            );
        }

        return back()->with('success','Customers imported successfully.');
    }
}
