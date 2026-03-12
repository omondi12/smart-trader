<?php
namespace App\Http\Controllers;
use App\Models\SubscriptionPlan;
class SubscriptionController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();
        return view('app.pricing', compact('plans'));
    }
}
