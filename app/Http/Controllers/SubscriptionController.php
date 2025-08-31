<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Customer;
use App\Models\Plan;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
   public function index()
{
    $subscriptions = Subscription::with(['customer', 'plan'])->paginate(15);

    $stats = [
        'total'   => Subscription::count(),
        'active'  => Subscription::where('status', 'active')->count(),
        'expired' => Subscription::where('status', 'expired')->count(),
        'pending' => Subscription::where('status', 'pending')->count(),
    ];

    return view('billing.subscriptions.index', compact('subscriptions', 'stats'));
}


    public function create()
    {
        return view('billing.subscriptions.create', [
            'customers'=>Customer::pluck('name','id'),
            'plans'=>Plan::pluck('name','id'),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_id'=>'required|exists:customers,id',
            'plan_id'=>'required|exists:plans,id',
            'start_date'=>'required|date',
            'end_date'=>'required|date|after_or_equal:start_date',
            'status'=>'required|in:active,expired,cancelled',
        ]);
        Subscription::create($data);
        return redirect()->route('subscriptions.index')->with('success','Subscription created');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load('customer','plan');
        return view('billing.subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription)
    {
        return view('billing.subscriptions.edit', [
            'subscription'=>$subscription,
            'customers'=>Customer::pluck('name','id'),
            'plans'=>Plan::pluck('name','id'),
        ]);
    }

    public function update(Request $r, Subscription $subscription)
    {
        $data = $r->validate([
            'customer_id'=>'required|exists:customers,id',
            'plan_id'=>'required|exists:plans,id',
            'start_date'=>'required|date',
            'end_date'=>'required|date|after_or_equal:start_date',
            'status'=>'required|in:active,expired,cancelled',
        ]);
        $subscription->update($data);
        return redirect()->route('subscriptions.index')->with('success','Subscription updated');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return back()->with('success','Subscription deleted');
    }
}
