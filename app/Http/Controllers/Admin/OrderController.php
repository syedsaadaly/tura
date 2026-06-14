<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BulkOrderRequest;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = BulkOrderRequest::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(BulkOrderRequest $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, BulkOrderRequest $order)
    {
        $request->validate([
            'status'      => 'required|in:new,in_review,quoted,confirmed,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $order->update($request->only('status', 'admin_notes'));

        return back()->with('success', 'Order status updated.');
    }

    public function destroy(BulkOrderRequest $order)
    {
        $order->delete();
        return back()->with('success', 'Order request deleted.');
    }
}
