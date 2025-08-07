<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Jobs\ProcessOrderJob;
class OrderController extends Controller
{
   public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $order = Order::create([
                'product_name' => $request->product_name,
                'quantity' => $request->quantity,
                'price' => $request->price,
            ]);

            // Job Dispatch
            ProcessOrderJob::dispatch($order);

            DB::commit();
            return response()->json(['message' => 'Order created successfully']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
     public function createOrder(Request $request)
    {
        $order = Order::create([
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'status' => 'pending'
        ]);

        // Dispatch the job
        ProcessOrderJob::dispatch($order);

        return response()->json(['message' => 'Order created and processing started.']);
    }
}
