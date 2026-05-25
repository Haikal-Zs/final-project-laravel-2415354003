<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    public function index()
    {
        return response()->json(['success' => true, 'data' => Subscription::latest()->get()], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id'  => 'required',
            'package_name' => 'required',
            'price'        => 'required|numeric',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date',
        ]);
        if ($validator->fails()) { return response()->json($validator->errors(), 422); }

        $subscription = Subscription::create($request->all());
        return response()->json(['success' => true, 'data' => $subscription], 201);
    }

    public function show($id)
    {
        $subscription = Subscription::find($id);
        if (!$subscription) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        return response()->json(['success' => true, 'data' => $subscription], 200);
    }

    public function getByStatus($status)
    {
        $subscriptions = Subscription::where('status', $status)->get();
        return response()->json(['success' => true, 'data' => $subscriptions], 200);
    }

    public function activate($id)
    {
        $subscription = Subscription::find($id);
        if (!$subscription) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        $subscription->update(['status' => 'active']);
        return response()->json(['success' => true, 'message' => 'Subscription diaktifkan', 'data' => $subscription], 200);
    }

    public function deactivate($id)
    {
        $subscription = Subscription::find($id);
        if (!$subscription) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        $subscription->update(['status' => 'expired']);
        return response()->json(['success' => true, 'message' => 'Subscription dinonaktifkan', 'data' => $subscription], 200);
    }
}