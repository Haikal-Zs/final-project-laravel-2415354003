<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    // 1. Ambil Semua Data Subscription (GET)
    public function index()
    {
        $subscriptions = Subscription::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'List Data Subscriptions',
            'data'    => $subscriptions
        ], 200);
    }

    // 2. Simpan Data Subscription Baru (POST)
    public function store(Request $request)
    {
        // Validasi input data
        $validator = Validator::make($request->all(), [
            'customer_id'  => 'required|exists:customers,id', // Harus ada di tabel customers
            'package_name' => 'required',
            'price'        => 'required|numeric',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Insert ke database
        $subscription = Subscription::create([
            'customer_id'  => $request->customer_id,
            'package_name' => $request->package_name,
            'price'        => $request->price,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'status'       => $request->status ?? 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subscription Berhasil Dibuat',
            'data'    => $subscription
        ], 201);
    }
}