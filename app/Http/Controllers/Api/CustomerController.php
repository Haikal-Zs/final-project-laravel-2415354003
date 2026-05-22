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
        return response()->json(['success' => true, 'data' => Customer::latest()->get()], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|unique:customers',
            'name' => 'required'
        ]);
        if ($validator->fails()) { return response()->json($validator->errors(), 422); }

        $customer = Customer::create($request->all());
        return response()->json(['success' => true, 'data' => $customer], 201);
    }

    public function show($id)
    {
        $customer = Customer::find($id);
        if (!$customer) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        return response()->json(['success' => true, 'data' => $customer], 200);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::find($id);
        if (!$customer) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }

        $customer->update($request->all());
        return response()->json(['success' => true, 'message' => 'Data berhasil diubah', 'data' => $customer], 200);
    }

    public function destroy($id)
    {
        $customer = Customer::find($id);
        if (!$customer) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }

        $customer->delete();
        return response()->json(['success' => true, 'message' => 'Data berhasil dihapus'], 200);
    }

    public function getByStatus($status)
    {
        $customers = Customer::where('status', $status)->get();
        return response()->json(['success' => true, 'data' => $customers], 200);
    }

    public function activate($id)
    {
        $customer = Customer::find($id);
        if (!$customer) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        $customer->update(['status' => true]);
        return response()->json(['success' => true, 'message' => 'Customer diaktifkan', 'data' => $customer], 200);
    }

    public function deactivate($id)
    {
        $customer = Customer::find($id);
        if (!$customer) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        $customer->update(['status' => false]);
        return response()->json(['success' => true, 'message' => 'Customer dinonaktifkan', 'data' => $customer], 200);
    }
}