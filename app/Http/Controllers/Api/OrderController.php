<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Http\Requests\{StoreOrderRequest,UpdateOrderRequest};
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('orderItems.product')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();
        $user = auth()->user();

        \DB::beginTransaction();
        try {
            $totalAmount = 0;

            $order = Order::create([
                'tenant_id' => $user->tenant_id,
                'user_id' => $user->id,
                'status' => 'pending',
                'total_amount' => 0
            ]);

            foreach ($validated['products'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }

                $product->decrement('stock_quantity', $item['quantity']);
                $totalAmount += $product->price * $item['quantity'];

                $order->orderItems()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    // 'price' => $product->price,
                    'tenant_id' => $user->tenant_id,
                ]);
            }

            $order->update(['total_amount' => $totalAmount]);
            \DB::commit();

            return response()->json(['success' => true, 'data' => $order]);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order);

        return response()->json([
            'success' => true,
            'data' => $order->load('orderItems.product')
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        DB::beginTransaction();
        try {
            // If cancelling → restore stock
            if ($order->status !== 'cancelled' && $request->status === 'cancelled') {
                foreach ($order->orderItems as $item) {
                    $item->product->increment(
                        'stock_quantity',
                        $item->quantity
                    );
                }
            }

            $order->update(['status' => $request->status]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order status updated',
                'data' => $order
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Unable to update order'
            ], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $this->authorize('delete', $order);

        DB::beginTransaction();
        try {
            // Restore stock before delete
            foreach ($order->orderItems as $item) {
                $item->product->increment(
                    'stock_quantity',
                    $item->quantity
                );
            }

            $order->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Unable to delete order'
            ], 400);
        }
    }
}
