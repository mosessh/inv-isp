<?php

namespace App\Http\Controllers;

use App\Models\AccessPoint;
use App\Models\Router;
use App\Models\Location;
use App\Models\Customer;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccessPointController extends Controller
{
    public function index(Request $request)
    {
        $q = AccessPoint::with(['router','location','customer'])
            ->when($request->filled('status'), fn($x)=>$x->where('status',$request->status))
            ->when($request->filled('search'), function($x) use($request){
                $s = "%{$request->search}%";
                $x->where(function($w) use ($s) {
                    $w->where('ap_code','like',$s)
                      ->orWhere('model','like',$s)
                      ->orWhere('mac_address','like',$s);
                });
            })
            ->latest('id');

        $aps = $q->paginate(15)->withQueryString();
   $customers = Customer::orderBy('name')->get();
        // Stats
        $stats = [
            'active'     => AccessPoint::where('status','active')->count(),
            'inactive'   => AccessPoint::where('status','inactive')->count(),
            'unknown'    => AccessPoint::where('status','unknown')->count(),
            'assigned'   => AccessPoint::whereNotNull('customer_id')->count(),
            'unassigned' => AccessPoint::whereNull('customer_id')->count(),
            'total'      => AccessPoint::count(),
        ];

        return view('access-points.index', compact('aps','stats','customers'));

    }

    public function create()
    {
        return view('access-points.create', [
            'routers'=>Router::orderBy('id','desc')->pluck('kit_number','id'),
            'locations'=>Location::orderBy('name')->pluck('name','id'),
            'customers'=>Customer::orderBy('name')->pluck('name','id'),
        ]);
    }

    public function store(Request $r)
    {
        $r->validate([
            'router_id'=>'nullable|exists:routers,id',
            'location_id'=>'nullable|exists:locations,id',
            'customer_id'=>'nullable|exists:customers,id',
            'ap_code'=>'nullable|string|max:255',
            'model'=>'nullable|string|max:255',
            'mac_address'=>'nullable|string|max:255',
            'installation_date'=>'nullable|date',
            'status'=>'required|in:active,inactive,unknown',
            'gis_code'=>'nullable|string|max:255',
            'photo_url'=>'nullable|url',
        ]);
        AccessPoint::create($r->all());
        return redirect()->route('access-points.index')->with('success','Access Point created');
    }

    public function show(AccessPoint $access_point)
    {
        return view('access-points.view', compact('access_point'));
    }

    public function edit(AccessPoint $access_point)
    {
        return view('access-points.edit', [
            'ap'=>$access_point,
            'routers'=>Router::orderBy('id','desc')->pluck('kit_number','id'),
            'locations'=>Location::orderBy('name')->pluck('name','id'),
            'customers'=>Customer::orderBy('name')->pluck('name','id'),
        ]);
    }

    public function update(Request $r, AccessPoint $access_point)
    {
        $r->validate([
            'router_id'=>'nullable|exists:routers,id',
            'location_id'=>'nullable|exists:locations,id',
            'customer_id'=>'nullable|exists:customers,id',
            'ap_code'=>'nullable|string|max:255',
            'model'=>'nullable|string|max:255',
            'mac_address'=>'nullable|string|max:255',
            'installation_date'=>'nullable|date',
            'status'=>'required|in:active,inactive,unknown',
            'gis_code'=>'nullable|string|max:255',
            'photo_url'=>'nullable|url',
        ]);
        $access_point->update($r->all());
        return redirect()->route('access-points.index')->with('success','Access Point updated');
    }

    public function destroy(AccessPoint $access_point)
    {
        $access_point->delete();
        return back()->with('success','Access Point deleted');
    }

    /**
     * Import APs from CSV and auto-assign Router, Location, Customer
     */
    public function import(Request $request)
    {
        $request->validate(['csv'=>'required|file|mimes:csv,txt']);
        $rows = array_map('str_getcsv', file($request->file('csv')->getRealPath()));
        $header = array_map('trim', array_shift($rows));

        foreach ($rows as $row) {
            $d = array_combine($header, $row);
            if (!$d) continue;

            // Auto-detect relations
            $router = null;
            if (!empty($d['router_id']) || !empty($d['Router Kit']) || !empty($d['kit_number'])) {
                $router = Router::where('kit_number',$d['router_id'] ?? $d['Router Kit'] ?? $d['kit_number'])->first();
            }

            $location = null;
            if (!empty($d['location_id']) || !empty($d['location']) || !empty($d['District / Dagmada'])) {
                $locName = $d['location'] ?? $d['District / Dagmada'] ?? $d['location_id'];
                $location = Location::firstOrCreate(['name'=>$locName]);
            }

            $customer = null;
            if (!empty($d['customer_id']) || !empty($d['customer']) || !empty($d['Customer Name'])) {
                $custName = $d['customer'] ?? $d['Customer Name'] ?? $d['customer_id'];
                $customer = Customer::firstOrCreate(['name'=>$custName]);
            }

            AccessPoint::updateOrCreate(
                ['mac_address'=>$d['mac_address'] ?? null],
                [
                    'router_id' => $router?->id,
                    'location_id'=>$location?->id,
                    'customer_id'=>$customer?->id,
                    'ap_code'   => $d['ap_code'] ?? null,
                    'model'     => $d['model'] ?? null,
                    'installation_date'=>$d['installation_date'] ?? null,
                    'status'    => strtolower($d['status'] ?? 'active'),
                    'gis_code'  => $d['gis_code'] ?? null,
                    'photo_url' => $d['photo_url'] ?? null,
                ]
            );
        }
        return back()->with('success','Access Points imported & assigned');
    }

    public function assign(AccessPoint $access_point)
    {
        return view('access-points.assign', [
            'ap'        => $access_point,
            'routers'   => Router::with('customer','location')->orderBy('id','desc')->get(),
            'locations' => Location::orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function storeAssign(Request $r, AccessPoint $access_point)
    {
        $r->validate([
            'router_id'   => 'nullable|exists:routers,id',
            'location_id' => 'nullable|exists:locations,id',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $access_point->update([
            'router_id'   => $r->router_id,
            'location_id' => $r->location_id,
            'customer_id' => $r->customer_id,
        ]);

        return redirect()->route('access-points.index')
            ->with('success','Access Point assigned successfully');
    }

    public function export(Request $request)
    {
        $fileName = 'access-points_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            "Content-Type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $aps = AccessPoint::with(['router','location','customer'])->get();

        $callback = function() use($aps) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'id','ap_code','model','mac_address','status','installation_date',
                'router','location','customer','gis_code','photo_url','created_at'
            ]);
            foreach ($aps as $ap) {
                fputcsv($handle, [
                    $ap->id,
                    $ap->ap_code,
                    $ap->model,
                    $ap->mac_address,
                    $ap->status,
                    $ap->installation_date,
                    $ap->router?->kit_number,
                    $ap->location?->name,
                    $ap->customer?->name,
                    $ap->gis_code,
                    $ap->photo_url,
                    $ap->created_at,
                ]);
            }
            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
