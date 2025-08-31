<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::latest('id')->paginate(15);
        $stats = [
            'total'=>Plan::count(),
            'active'=>Plan::where('status','active')->count(),
            'inactive'=>Plan::where('status','inactive')->count(),
        ];
        return view('billing.plans.index', compact('plans','stats'));
    }

    public function create()
    {
        return view('billing.plans.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'price'=>'required|numeric|min:0',
            'speed'=>'required|string|max:50',
            'status'=>'required|in:active,inactive',
        ]);
        Plan::create($data);
        return redirect()->route('plans.index')->with('success','Plan created');
    }

    public function show(Plan $plan)
    {
        return view('billing.plans.show', compact('plan'));
    }

    public function edit(Plan $plan)
    {
        return view('billing.plans.edit', compact('plan'));
    }

    public function update(Request $r, Plan $plan)
    {
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'price'=>'required|numeric|min:0',
            'speed'=>'required|string|max:50',
            'status'=>'required|in:active,inactive',
        ]);
        $plan->update($data);
        return redirect()->route('plans.index')->with('success','Plan updated');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return back()->with('success','Plan deleted');
    }
}
