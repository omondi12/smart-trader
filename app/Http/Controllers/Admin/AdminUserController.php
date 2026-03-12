<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role','user')->withCount(['analyses','journal']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name','like','%'.$request->search.'%')
                  ->orWhere('email','like','%'.$request->search.'%');
            });
        }
        if ($request->plan) {
            $query->where('subscription_plan', $request->plan);
        }
        if ($request->status) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->latest()->paginate(20)->withQueryString();
        $plans = SubscriptionPlan::all();
        return view('admin.users.index', compact('users','plans'));
    }

    public function show(User $user)
    {
        $user->load(['analyses' => fn($q) => $q->latest()->take(10), 'journal' => fn($q) => $q->latest()->take(10)]);
        $plans = SubscriptionPlan::all();
        return view('admin.users.show', compact('user','plans'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:100',
            'email'             => 'required|email|unique:users,email,'.$user->id,
            'subscription_plan' => 'required|string',
            'is_active'         => 'boolean',
            'role'              => 'required|in:user,admin',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);

        return back()->with('success','User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error','You cannot delete your own account.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success','User deleted.');
    }
}
