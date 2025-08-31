<?php

namespace App\Http\Controllers;

use App\Models\Router;
use App\Models\Location;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Requests\StoreRouterRequest;

class RouterController extends Controller
{
    public function index(Request $request)
    {
        $q = Router::query()
            ->with(['location', 'customer', 'accessPoints'])
            ->when($request->filled('status'), fn($x) => $x->where('status', $request->status))
            ->when($request->filled('type'), fn($x) => $x->where('router_type', $request->type))
            ->when($request->filled('search'), function ($x) use ($request) {
                $s = '%' . $request->search . '%';
                $x->where(function ($w) use ($s) {
                    $w->where('kit_number', 'like', $s)
                      ->orWhere('mac_address', 'like', $s)
                      ->orWhere('model', 'like', $s)
                      ->orWhere('region', 'like', $s);
                });
            })
            ->latest('id');

        $routers = $q->paginate(15)->withQueryString();

        // Stats for dashboard
        $stats = [
            'active'     => Router::where('status', 'active')->count(),
            'inactive'   => Router::where('status', 'inactive')->count(),
            'unknown'    => Router::where('status', 'unknown')->count(),
            'total'      => Router::count(),
            'unassigned' => Router::whereNull('customer_id')->orWhereNull('location_id')->count(),
            'available'  => Router::whereNull('customer_id')->orWhereNull('location_id')->count(),
            'assigned'   => Router::whereNotNull('customer_id')->whereNotNull('location_id')->count(),
            'withAP'     => Router::has('accessPoints')->count(),
            'withoutAP'  => Router::doesntHave('accessPoints')->count(),
        ];

        return view('routers.index', compact('routers', 'stats'));
    }

    public function create()
    {
        $locations = Location::orderBy('name')->pluck('name', 'id');
        $customers = Customer::orderBy('name')->pluck('name', 'id');
        return view('routers.create', compact('locations', 'customers'));
    }

    public function store(StoreRouterRequest $request)
    {
        Router::create($request->validated());
        return redirect()->route('routers.index')->with('success', 'Router created successfully.');
    }

    public function edit(Router $router)
    {
        $locations = Location::orderBy('name')->pluck('name', 'id');
        $customers = Customer::orderBy('name')->pluck('name', 'id');
        return view('routers.edit', compact('router', 'locations', 'customers'));
    }

    public function update(StoreRouterRequest $request, Router $router)
    {
        $router->update($request->validated());
        return redirect()->route('routers.index')->with('success', 'Router updated successfully.');
    }

    public function hierarchy($id)
    {
        $router = Router::with(['location', 'customer', 'accessPoints.customer'])->findOrFail($id);

        return view('routers.hierarchy', [
            'router'          => $router,
            'location'        => $router->location,
            'customer'        => $router->customer,
            'accessPoints'    => $router->accessPoints,
            'assignedApCount' => $router->accessPoints()->whereNotNull('customer_id')->count(),
        ]);
    }

    public function destroy(Router $router)
    {
        $router->delete();
        return back()->with('success', 'Router deleted successfully.');
    }

    /**
     * Import routers from CSV
     * Detect file type based on name: MSP, Gateway, Starlink, Customer
     */
    public function import(Request $request)
    {
        $request->validate(['csv' => 'required|file|mimes:csv,txt']);

        $file = $request->file('csv');
        $filename = $file->getClientOriginalName();
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_map('trim', array_shift($rows));

        // Detect router type
        if (str_contains(strtolower($filename), 'msp')) {
            $type = 'msp_kit';
        } elseif (str_contains(strtolower($filename), 'gateway')) {
            $type = 'gateway';
        } elseif (str_contains(strtolower($filename), 'starlink')) {
            $type = 'starlink_kit';
        } else {
            $type = 'customer_kit';
        }

        foreach ($rows as $row) {
            $data = array_combine($header, $row);
            if (!$data) continue;

            $location = null;
            if (!empty($data['location']) || !empty($data['District / Dagmada'])) {
                $locName = $data['location'] ?? $data['District / Dagmada'];
                $location = Location::firstOrCreate(['name' => $locName]);
            }

            $customer = null;
            if (!empty($data['customer']) || !empty($data['Customer Name'])) {
                $custName = $data['customer'] ?? $data['Customer Name'];
                $customer = Customer::firstOrCreate(['name' => $custName]);
            }

            Router::updateOrCreate(
                ['mac_address' => $data['mac_address'] ?? $data['Asset ID'] ?? null],
                [
                    'router_type'     => $data['router_type'] ?? $type,
                    'kit_number'      => $data['kit_number'] ?? $data['Kit Number'] ?? null,
                    'model'           => $data['model'] ?? $data['Model'] ?? null,
                    'activation_date' => $data['activation_date'] ?? $data['Activation Date'] ?? null,
                    'status'          => strtolower($data['status'] ?? $data['Status'] ?? 'active'),
                    'region'          => $data['region'] ?? null,
                    'location_id'     => $location?->id,
                    'customer_id'     => $customer?->id,
                ]
            );
        }

        return back()->with('success', 'Routers imported successfully.');
    }
}
