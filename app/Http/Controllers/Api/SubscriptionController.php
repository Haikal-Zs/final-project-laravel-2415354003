<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Service;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with('customer')->latest()->get();
        
        $subscriptions->transform(function ($sub) {

            $service = Service::where('name', $sub->package_name)->first();
            
            $sub->service = $service ? $service : [
                'id' => null,
                'name' => $sub->package_name,
                'price' => $sub->price
            ];
            

            $sub->service_id = $service ? $service->id : '';
            return $sub;
        });

        return response()->json(['success' => true, 'data' => $subscriptions], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required',
            'service_id'  => 'required', // Tetap divalidasi dari form input frontend
            'start_date'  => 'required|date',
            'end_date'    => 'required|date',
            'status'      => 'required'
        ]);

        if ($validator->fails()) { 
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422); 
        }

        $service = Service::find($request->service_id);
        if (!$service) {
            return response()->json(['success' => false, 'message' => 'Layanan (Service) tidak valid atau tidak ditemukan!'], 404);
        }


        $insertData = [
            'customer_id'  => $request->customer_id,
            'package_name' => $service->name, 
            'price'        => $service->price ?? 0,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'status'       => $request->status,
        ];


        $subscription = Subscription::create($insertData);
        return response()->json(['success' => true, 'data' => $subscription], 201);
    }

    public function update(Request $request, $id)
    {
        $subscription = Subscription::find($id);
        if (!$subscription) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }

        $updateData = [
            'customer_id'  => $request->customer_id,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'status'       => $request->status,
        ];

        if ($request->has('service_id')) {
            $service = Service::find($request->service_id);
            if ($service) {
                $updateData['package_name'] = $service->name;
                $updateData['price']        = $service->price ?? 0;
            }
        }

        $subscription->update($updateData);
        return response()->json(['success' => true, 'message' => 'Data langganan berhasil diubah', 'data' => $subscription], 200);
    }

    public function destroy($id)
    {
        $subscription = Subscription::find($id);
        if (!$subscription) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }

        $subscription->delete();
        return response()->json(['success' => true, 'message' => 'Data langganan berhasil dihapus'], 200);
    }

    public function updateStatus(Request $request, $id)
    {
        $subscription = Subscription::find($id);
        if (!$subscription) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }

        $subscription->update(['status' => $request->status]);
        return response()->json(['success' => true, 'message' => 'Status langganan diperbarui'], 200);
    }
}