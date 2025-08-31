<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $locations = Location::with(['parent','routers','accessPoints'])
            ->when($request->filled('search'), function($q) use ($request) {
                $s = '%' . $request->search . '%';
                $q->where('name','like',$s)
                  ->orWhere('region','like',$s)
                  ->orWhere('address','like',$s);
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'            => Location::count(),
            'withParents'      => Location::has('parent')->count(),
            'withRouters'      => Location::has('routers')->count(),
            'withAccessPoints' => Location::has('accessPoints')->count(),
        ];

        return view('locations.index', compact('locations','stats'));
    }

    public function create()
    {
        return view('locations.create', [
            'parents' => Location::orderBy('name')->pluck('name','id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'region'    => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:locations,id',
            'address'   => 'nullable|string|max:500',
            'description' => 'nullable|string|max:500',
        ]);

        Location::create($data);

        return redirect()->route('locations.index')->with('success','Location created successfully.');
    }

    public function show(Location $location)
    {
        $location->load(['parent','children','routers','accessPoints']);
        return view('locations.show', compact('location'));
    }

    public function edit(Location $location)
    {
        return view('locations.edit', [
            'location' => $location,
            'parents'  => Location::where('id','!=',$location->id)->orderBy('name')->pluck('name','id'),
        ]);
    }

    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'region'    => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:locations,id',
            'address'   => 'nullable|string|max:500',
            'description' => 'nullable|string|max:500',
        ]);

        $location->update($data);

        return redirect()->route('locations.index')->with('success','Location updated successfully.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return back()->with('success','Location deleted.');
    }

    /**
     * Import locations from CSV
     */
    public function import(Request $request)
    {
        $request->validate(['csv' => 'required|file|mimes:csv,txt']);
        $rows = array_map('str_getcsv', file($request->file('csv')->getRealPath()));
        $header = array_map('trim', array_shift($rows));

        foreach ($rows as $row) {
            $d = array_combine($header, $row);
            if (!$d) continue;

            $name        = $d['name'] ?? $d['location'] ?? null;
            $region      = $d['region'] ?? null;
            $address     = $d['address'] ?? null;
            $description = $d['description'] ?? null;
            $parentId    = $d['parent_id'] ?? null;

            if ($name) {
                Location::firstOrCreate(
                    ['name' => $name],
                    [
                        'region'      => $region,
                        'address'     => $address,
                        'description' => $description,
                        'parent_id'   => $parentId,
                    ]
                );
            }
        }

        return back()->with('success','✅ Locations imported successfully!');
    }

    /**
     * Export locations to CSV
     */
    public function export()
    {
        $fileName = 'locations_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            "Content-Type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $locations = Location::with('parent')->get();

        $callback = function() use ($locations) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['id','name','region','address','description','parent','created_at']);
            foreach ($locations as $loc) {
                fputcsv($handle, [
                    $loc->id,
                    $loc->name,
                    $loc->region,
                    $loc->address,
                    $loc->description,
                    $loc->parent?->name ?? '',
                    $loc->created_at,
                ]);
            }
            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
