<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use ApiResponseTrait;

    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderDetails.product'])->latest();

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $orders = $query->get();

        return $this->successResponse($orders, 'Orders retrieved successfully.');
    }

    /**
     * Store a newly created order with order details.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'note' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,_id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $order = Order::create([
            'user_id' => $request->user()->id,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'total_amount' => 0,
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        $totalAmount = 0;

        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $qty = $item['qty'];
            $price = $product->price;
            $discount = $product->discount ?? 0;
            $subtotal = ($price - $discount) * $qty;

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'qty' => $qty,
                'price' => $price,
                'discount' => $discount,
                'subtotal' => $subtotal,
            ]);

            $totalAmount += $subtotal;
        }

        $order->update(['total_amount' => $totalAmount]);

        return $this->successResponse(
            $order->load(['user', 'orderDetails.product']),
            'Order created successfully.',
            201
        );
    }

    /**
     * Display the specified order.
     */
    public function show(Request $request, string $id)
    {
        $order = Order::with(['user', 'orderDetails.product'])->find($id);

        if (! $order) {
            return $this->notFoundResponse('Order not found.');
        }

        if ($request->user()->role !== 'admin' && $order->user_id !== $request->user()->id) {
            return $this->errorResponse('Unauthorized.', 403);
        }

        return $this->successResponse($order, 'Order retrieved successfully.');
    }

    /**
     * Update the specified order status or note.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::find($id);

        if (! $order) {
            return $this->notFoundResponse('Order not found.');
        }

        $validated = $request->validate([
            'status' => 'sometimes|required|in:pending,processing,completed,cancelled',
            'note' => 'nullable|string|max:500',
        ]);

        $order->update($validated);

        return $this->successResponse(
            $order->fresh()->load(['user', 'orderDetails.product']),
            'Order updated successfully.'
        );
    }

    /**
     * Remove the specified order and its details.
     */
    public function destroy(string $id)
    {
        $order = Order::find($id);

        if (! $order) {
            return $this->notFoundResponse('Order not found.');
        }

        $order->orderDetails()->delete();
        $order->delete();

        return $this->successResponse(null, 'Order deleted successfully.');
    }
}
