<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryOrder;
use App\Models\PoultryCustomer;
use App\Models\PoultryInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PoultryOrder::with(['customer']);

        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->has('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->has('start_date')) {
            $query->where('order_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('order_date', '<=', $request->end_date);
        }

        $orders = $query->latest('order_date')->paginate(30);
        $customers = PoultryCustomer::active()->get();

        return view('poultry.orders.index', compact('orders', 'customers'));
    }

    public function create()
    {
        $customers = PoultryCustomer::active()->get();
        $inventory = PoultryInventory::where('current_quantity', '>', 0)->get();
        
        return view('poultry.orders.create', compact('customers', 'inventory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:poultry_customers,id',
            'order_number' => 'required|string|max:50|unique:poultry_orders,order_number',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'delivery_address' => 'nullable|string',
            'payment_method' => 'required|in:cash,mpesa,bank_transfer,check,credit',
            'status' => 'required|in:pending,confirmed,processing,delivered,cancelled',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.inventory_id' => 'required|exists:poultry_inventory,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ], [
            'items.required' => 'Please add at least one item to the order.',
            'items.min' => 'Please add at least one item to the order.',
            'items.*.inventory_id.required' => 'Please select a product for each order item.',
            'items.*.quantity.required' => 'Please specify quantity for each order item.',
            'items.*.quantity.min' => 'Quantity must be greater than 0.',
            'items.*.unit_price.required' => 'Unit price is required for each item.',
        ]);

        DB::beginTransaction();
        try {
            // Map status to order_status for database
            $validated['order_status'] = $validated['status'];
            unset($validated['status']);

            // Calculate totals
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += $item['quantity'] * $item['unit_price'];
            }

            $validated['subtotal'] = $subtotal;
            $validated['tax_amount'] = $subtotal * 0.16; // 16% VAT
            $validated['total_amount'] = $subtotal + $validated['tax_amount'];
            $validated['created_by'] = Auth::id();

            $order = PoultryOrder::create($validated);

            // Create order items
            foreach ($validated['items'] as $item) {
                $order->items()->create([
                    'inventory_id' => $item['inventory_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            DB::commit();

            return redirect()->route('poultry.orders.show', $order)
                            ->with('success', 'Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create order: ' . $e->getMessage());
        }
    }

    public function show(PoultryOrder $order)
    {
        $order->load(['customer', 'items.inventory', 'invoice', 'creator']);

        return view('poultry.orders.show', compact('order'));
    }

    public function edit(PoultryOrder $order)
    {
        if ($order->order_status !== 'pending') {
            return back()->with('error', 'Only pending orders can be edited.');
        }

        $customers = PoultryCustomer::active()->get();
        $inventory = PoultryInventory::where('current_quantity', '>', 0)->get();

        return view('poultry.orders.edit', compact('order', 'customers', 'inventory'));
    }

    public function update(Request $request, PoultryOrder $order)
    {
        if ($order->order_status !== 'pending') {
            return back()->with('error', 'Only pending orders can be updated.');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:poultry_customers,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'delivery_address' => 'nullable|string',
            'payment_method' => 'required|in:cash,mpesa,bank_transfer,check,credit',
            'status' => 'required|in:pending,confirmed,processing,delivered,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Map status to order_status for database
        $validated['order_status'] = $validated['status'];
        unset($validated['status']);

        $validated['updated_by'] = Auth::id();
        $order->update($validated);

        return redirect()->route('poultry.orders.show', $order)
                        ->with('success', 'Order updated successfully.');
    }

    public function destroy(PoultryOrder $order)
    {
        if ($order->order_status !== 'pending') {
            return back()->with('error', 'Only pending orders can be deleted.');
        }

        $order->delete();

        return redirect()->route('poultry.orders.index')
                        ->with('success', 'Order deleted successfully.');
    }

    public function confirm(PoultryOrder $order)
    {
        if ($order->order_status !== 'pending') {
            return back()->with('error', 'Only pending orders can be confirmed.');
        }

        $order->order_status = 'confirmed';
        $order->save();

        return back()->with('success', 'Order confirmed successfully.');
    }

    public function deliver(Request $request, PoultryOrder $order)
    {
        $validated = $request->validate([
            'delivery_date' => 'required|date',
            'delivered_by' => 'required|string|max:255',
            'delivery_notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $order->order_status = 'delivered';
            $order->actual_delivery_date = $validated['delivery_date'];
            $order->delivered_by = $validated['delivered_by'];
            $order->delivery_notes = $validated['delivery_notes'];
            $order->save();

            // Update inventory
            foreach ($order->items as $item) {
                $inventory = $item->inventory;
                if ($inventory->current_quantity < $item->quantity) {
                    throw new \Exception("Insufficient stock for {$inventory->item_name}");
                }
                $inventory->current_quantity -= $item->quantity;
                $inventory->save();
            }

            DB::commit();

            return back()->with('success', 'Order marked as delivered.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to deliver order: ' . $e->getMessage());
        }
    }

    public function cancel(Request $request, PoultryOrder $order)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        $order->order_status = 'cancelled';
        $order->cancellation_reason = $validated['cancellation_reason'];
        $order->cancelled_by = Auth::id();
        $order->save();

        return back()->with('success', 'Order cancelled successfully.');
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());

        $orders = PoultryOrder::with(['customer', 'items'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_value' => $orders->sum('total_amount'),
            'by_status' => $orders->groupBy('order_status')->map(function($items) {
                return [
                    'count' => $items->count(),
                    'value' => $items->sum('total_amount'),
                ];
            }),
            'delivered_orders' => $orders->where('order_status', 'delivered')->count(),
            'pending_orders' => $orders->where('order_status', 'pending')->count(),
        ];

        return view('poultry.orders.report', compact('orders', 'summary', 'startDate', 'endDate'));
    }
}
