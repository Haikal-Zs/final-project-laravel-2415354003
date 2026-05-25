<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function index()
    {
        return response()->json(['success' => true, 'data' => Service::latest()->get()], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'price' => 'required|numeric'
        ]);
        if ($validator->fails()) { return response()->json($validator->errors(), 422); }

        $service = Service::create($request->all());
        return response()->json(['success' => true, 'data' => $service], 201);
    }

    public function show($id)
    {
        $service = Service::find($id);
        if (!$service) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        return response()->json(['success' => true, 'data' => $service], 200);
    }

    public function update(Request $request, $id)
    {
        $service = Service::find($id);
        if (!$service) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        $service->update($request->all());
        return response()->json(['success' => true, 'message' => 'Data berhasil diubah', 'data' => $service], 200);
    }

    public function destroy($id)
    {
        $service = Service::find($id);
        if (!$service) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        $service->delete();
        return response()->json(['success' => true, 'message' => 'Data berhasil dihapus'], 200);
    }

    public function getByStatus($status)
    {
        $services = Service::where('status', $status)->get();
        return response()->json(['success' => true, 'data' => $services], 200);
    }

    public function activate($id)
    {
        $service = Service::find($id);
        if (!$service) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        
        // Disinkronkan menggunakan integer 1 agar dikenali UI secara instan
        $service->update(['status' => 1]); 
        
        return response()->json(['success' => true, 'message' => 'Status diaktifkan', 'data' => $service], 200);
    }

    public function deactivate($id)
    {
        $service = Service::find($id);
        if (!$service) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        
        $service->update(['status' => 0]); 
        
        return response()->json(['success' => true, 'message' => 'Status dinonaktifkan', 'data' => $service], 200);
    }

    public function search($name)
    {
        $services = Service::where('name', 'like', '%'.$name.'%')->get();
        return response()->json(['success' => true, 'data' => $services], 200);
    }
}