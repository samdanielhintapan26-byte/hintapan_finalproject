<?php

namespace App\Http\Controllers;

use App\Imports\StaffImport;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AdminController extends Controller
{
    public function index()
    {
        $todayOrders = Order::with('product')->whereDate('created_at', today());

        $salesByProduct = Order::query()
            ->select('product_id', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(total_price) as total_sales'))
            ->with('product')
            ->whereDate('created_at', today())
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->get();

        return view('admin.dashboard', [
            'staffCount' => User::where('role', User::ROLE_STAFF)->count(),
            'productCount' => Product::count(),
            'orderCount' => (clone $todayOrders)->count(),
            'totalSales' => (clone $todayOrders)->sum('total_price'),
            'salesByProduct' => $salesByProduct,
        ]);
    }

    public function staffIndex()
    {
        return view('admin.staffs', [
            'staffs' => User::where('role', User::ROLE_STAFF)->latest()->get(),
        ]);
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'min:8'],
        ]);

        try {
            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => User::ROLE_STAFF,
                'password' => Hash::make($data['password']),
            ]);
        } catch (Throwable $throwable) {
            return back()->with('error', 'Unable to create staff: ' . $throwable->getMessage());
        }

        return back()->with('success', 'Staff added successfully.');
    }

    public function downloadStaffTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="staff_import_template.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'email', 'password']);
            fputcsv($handle, ['Juan Dela Cruz', 'juan@example.com', 'staff12345']);
            fputcsv($handle, ['Maria Santos', 'maria@example.com', 'staff12345']);
            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    public function importStaff(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'staff_file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        try {
            Excel::import(new StaffImport(), $data['staff_file']);
        } catch (Throwable $throwable) {
            return back()->with('error', 'Unable to import staff: ' . $throwable->getMessage());
        }

        return back()->with('success', 'Staff list imported successfully.');
    }

    public function productsIndex()
    {
        return view('admin.products', [
            'products' => Product::latest()->get(),
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        try {
            $imagePath = null;

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
            }

            Product::create([
                'name' => $data['name'],
                'quantity' => $data['quantity'],
                'price' => $data['price'],
                'description' => $data['description'] ?? null,
                'image_path' => $imagePath,
            ]);
        } catch (Throwable $throwable) {
            return back()->withInput()->with('error', 'Unable to save product.');
        }

        return back()->with('success', 'Product added successfully.');
    }

    public function reportIndex()
    {
        $orders = Order::with('product', 'customer')->latest()->get();

        return view('admin.reports', [
            'orders' => $orders,
            'totalSales' => $orders->sum('total_price'),
            'salesByProduct' => $orders->groupBy('product_id')->map(function ($group) {
                return [
                    'product' => $group->first()->product,
                    'quantity' => $group->sum('quantity'),
                    'sales' => $group->sum('total_price'),
                ];
            })->values(),
        ]);
    }
}