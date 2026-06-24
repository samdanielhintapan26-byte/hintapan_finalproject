<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    public function index()
    {
        $user = request()->user();

        return view('customer.dashboard', [
            'totalOrders' => Order::where('user_id', $user?->id)->count(),
            'recentOrders' => Order::with('product')->where('user_id', $user?->id)->latest()->take(5)->get(),
        ]);
    }

    public function productsIndex()
    {
        return view('customer.products', [
            'products' => Product::latest()->get(),
        ]);
    }

    public function ordersIndex()
    {
        $user = request()->user();

        return view('customer.orders', [
            'orders' => Order::with('product')->where('user_id', $user?->id)->whereNot('status', 'delivered')->latest()->get(),
        ]);
    }

    public function transactionsIndex()
    {
        $user = request()->user();

        return view('customer.transactions', [
            'orders' => Order::with('product')->where('user_id', $user?->id)->where('status', 'delivered')->latest()->get(),
        ]);
    }

    public function markReceived(Order $order): RedirectResponse
    {
        $user = request()->user();

        if ($order->user_id !== $user?->id) {
            abort(403);
        }

        if ($order->status !== Order::STATUS_ONGOING) {
            return back()->with('error', 'This order cannot be marked as received yet.');
        }

        $order->update(['status' => Order::STATUS_DELIVERED]);

        return redirect()->route('customer.orders')->with('success', 'Order marked as received.');
    }

    public function orderForm(Product $product)
    {
        return view('customer.form', [
            'product' => $product,
            'orderType' => Order::TYPE_ORDER,
            'pageTitle' => 'Order Now',
        ]);
    }

    public function refillForm(Product $product)
    {
        return view('customer.form', [
            'product' => $product,
            'orderType' => Order::TYPE_REFILL,
            'pageTitle' => 'Refill Now',
        ]);
    }

    public function storeOrder(Request $request, Product $product): RedirectResponse
    {
        return $this->storePurchase($request, $product, Order::TYPE_ORDER);
    }

    public function storeRefill(Request $request, Product $product): RedirectResponse
    {
        return $this->storePurchase($request, $product, Order::TYPE_REFILL);
    }

    private function storePurchase(Request $request, Product $product, string $type): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'note' => ['nullable', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:cash,gcash'],
            'reference_number' => ['nullable', 'required_if:payment_method,gcash', 'string', 'max:255'],
            'proof_of_payment' => ['nullable', 'required_if:payment_method,gcash', 'image', 'max:2048'],
        ]);

        try {
            DB::transaction(function () use ($data, $product, $type, $user, $request) {
                $lockedProduct = Product::lockForUpdate()->findOrFail($product->id);

                if ($lockedProduct->quantity < $data['quantity']) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Not enough stock for this product.',
                    ]);
                }

                $lockedProduct->decrement('quantity', $data['quantity']);

                $proofPath = null;
                if ($request->hasFile('proof_of_payment')) {
                    $proofPath = $request->file('proof_of_payment')->store('proofs', 'public');
                }

                Order::create([
                    'user_id' => $user?->id,
                    'product_id' => $lockedProduct->id,
                    'customer_name' => $data['customer_name'],
                    'customer_phone' => $data['customer_phone'],
                    'address' => $data['address'],
                    'note' => $data['note'] ?? null,
                    'order_type' => $type,
                    'status' => Order::STATUS_PENDING,
                    'quantity' => $data['quantity'],
                    'unit_price' => $lockedProduct->price,
                    'total_price' => $lockedProduct->price * $data['quantity'],
                    'payment_method' => $data['payment_method'],
                    'reference_number' => $data['reference_number'] ?? null,
                    'proof_of_payment' => $proofPath,
                ]);
            });
        } catch (ValidationException $exception) {
            throw $exception;
        }

        return redirect()->route('customer.orders')->with('success', 'Your order has been submitted.');
    }
}