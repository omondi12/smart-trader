<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\Request;

class AdminSubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with(['user', 'plan']);

        if ($request->search) {
            $query->whereHas('user', fn($q) =>
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%')
            );
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->plan) {
            $query->whereHas('plan', fn($q) => $q->where('slug', $request->plan));
        }

        $subscriptions = $query->latest()->paginate(20)->withQueryString();
        $plans         = SubscriptionPlan::all();

        $stats = [
            'total'    => Subscription::count(),
            'active'   => Subscription::where('status', 'active')->count(),
            'expired'  => Subscription::where('status', 'expired')->count(),
            'revenue'  => Subscription::where('status', 'active')->sum('amount_paid'),
        ];

        return view('admin.subscriptions.index', compact('subscriptions', 'plans', 'stats'));
    }


    public function create()
    {
        $users = \App\Models\User::where("role","user")->orderBy("name")->get();
        $plans = SubscriptionPlan::where("is_active",true)->get();
        return view("admin.subscriptions.create", compact("users","plans"));
    }
    public function show($id)
    {
        $subscription = Subscription::with(['user', 'plan'])->findOrFail($id);
        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function edit($id)
    {
        $subscription = Subscription::with(['user', 'plan'])->findOrFail($id);
        $plans        = SubscriptionPlan::all();
        return view('admin.subscriptions.edit', compact('subscription', 'plans'));
    }

    public function update(Request $request, $id)
    {
        $subscription = Subscription::findOrFail($id);

        $data = $request->validate([
            'status'           => 'required|in:active,expired,cancelled,pending',
            'billing_cycle'    => 'required|in:monthly,yearly',
            'amount_paid'      => 'required|numeric|min:0',
            'payment_method'   => 'nullable|string|max:50',
            'payment_reference'=> 'nullable|string|max:100',
            'starts_at'        => 'nullable|date',
            'expires_at'       => 'nullable|date',
        ]);

        $subscription->update($data);

        // Sync user's plan if subscription is now active
        if ($data['status'] === 'active') {
            $subscription->user->update([
                'subscription_plan'       => $subscription->plan->slug,
                'subscription_expires_at' => $data['expires_at'],
            ]);
        }

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription updated.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'          => 'required|exists:users,id',
            'plan_id'          => 'required|exists:subscription_plans,id',
            'status'           => 'required|in:active,expired,cancelled,pending',
            'billing_cycle'    => 'required|in:monthly,yearly',
            'amount_paid'      => 'required|numeric|min:0',
            'payment_method'   => 'nullable|string|max:50',
            'payment_reference'=> 'nullable|string|max:100',
            'starts_at'        => 'nullable|date',
            'expires_at'       => 'nullable|date',
        ]);

        $sub = Subscription::create($data);

        // Sync user plan
        if ($data['status'] === 'active') {
            $plan = SubscriptionPlan::find($data['plan_id']);
            User::find($data['user_id'])->update([
                'subscription_plan'       => $plan->slug,
                'subscription_expires_at' => $data['expires_at'],
            ]);
        }

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription created.');
    }
}
