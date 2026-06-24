<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $orders = Order::with('product', 'customer');

        return view('staff.dashboard', [
            'totalOrders' => (clone $orders)->count(),
            'pendingOrders' => (clone $orders)->where('status', 'pending')->count(),
            'preparingOrders' => (clone $orders)->where('status', 'preparing')->count(),
            'ongoingOrders' => (clone $orders)->where('status', 'ongoing')->count(),
            'recentOrders' => (clone $orders)->latest()->take(5)->get(),
        ]);
    }

    public function ordersIndex()
    {
        return view('staff.orders', [
            'orders' => Order::with('product', 'customer')->whereNot('status', 'delivered')->latest()->get(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:preparing,ongoing,delivered'],
        ]);

        $allowed = [
            'pending' => ['preparing'],
            'preparing' => ['ongoing'],
            'ongoing' => ['delivered'],
        ];

        $next = $allowed[$order->status] ?? [];

        if (!in_array($data['status'], $next)) {
            return back()->with('error', 'Cannot skip status steps.');
        }

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Order status updated to ' . $data['status'] . '.');
    }

    public function transactionsIndex()
    {
        return view('staff.transactions', [
            'customerOrders' => Order::with('product', 'customer')->where('status', 'delivered')->where('walk_in', false)->latest()->get(),
            'walkinOrders' => Order::with('product')->where('walk_in', true)->latest()->get(),
        ]);
    }

    public function productsIndex()
    {
        return view('staff.products', [
            'products' => Product::latest()->get(),
        ]);
    }

    public function refillForm()
    {
        return view('staff.refill', [
            'products' => Product::latest()->get(),
        ]);
    }

    public function storeRefill(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'refill_type' => ['nullable', 'in:small,regular'],
            'product_id' => ['nullable', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if (!$data['refill_type'] && !$data['product_id']) {
            return back()->with('error', 'Please select either a refill type or a product.')->withInput();
        }

        if ($data['refill_type'] === 'small') {
            $totalPrice = 25 * $data['quantity'];
            $unitPrice = 25;
            $productId = null;
            $orderType = 'refill';
        } elseif ($data['refill_type'] === 'regular') {
            $totalPrice = 30 * $data['quantity'];
            $unitPrice = 30;
            $productId = null;
            $orderType = 'refill';
        } else {
            $product = Product::findOrFail($data['product_id']);
            $productId = $product->id;
            $unitPrice = $product->price;
            $totalPrice = $product->price * $data['quantity'];
            $orderType = 'order';
        }

        Order::create([
            'user_id' => null,
            'product_id' => $productId,
            'customer_name' => 'Walk-in',
            'customer_phone' => 'N/A',
            'address' => 'Walk-in',
            'note' => null,
            'order_type' => $orderType,
            'status' => Order::STATUS_DELIVERED,
            'quantity' => $data['quantity'],
            'unit_price' => $unitPrice,
            'total_price' => $totalPrice,
            'payment_method' => 'cash',
            'reference_number' => null,
            'proof_of_payment' => null,
            'walk_in' => true,
        ]);

        return redirect()->route('staff.transactions')->with('success', 'Walk-in sale recorded.');
    }
}
