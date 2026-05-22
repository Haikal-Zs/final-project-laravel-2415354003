<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'List Data Customers',
            'data'    => $customers
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|unique:customers',
            'name'        => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $customer = Customer::create([
            'customer_id' => $request->customer_id,
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'address'     => $request->address,
            'status'      => $request->status ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Customer Created Successfully',
            'data'    => $customer
        ], 201);
    }
}