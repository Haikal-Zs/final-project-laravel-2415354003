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
            'customer_id' => 'required',
            'name' => 'required'
        ]);

        if ($validator->fails()) { 
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422); 
        }

        $data = $request->all();

    
        if (isset($data['status'])) {
            $data['status'] = ($data['status'] === 'Active' || $data['status'] === '1' || $data['status'] === 1) ? 1 : 0;
        } else {
            $data['status'] = 1;
        }

        $customer = Customer::create($data);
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

        $data = $request->all();


        if (isset($data['status'])) {
            $data['status'] = ($data['status'] === 'Active' || $data['status'] === '1' || $data['status'] === 1) ? 1 : 0;
        }

        $customer->update($data);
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
        
    
        $customer->update(['status' => 1]);
        
        return response()->json(['success' => true, 'message' => 'Customer diaktifkan', 'data' => $customer], 200);
    }

    public function deactivate($id)
    {
        $customer = Customer::find($id);
        if (!$customer) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        
        $customer->update(['status' => 0]);
        
        return response()->json(['success' => true, 'message' => 'Customer dinonaktifkan', 'data' => $customer], 200);
    }
}