<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function getStats()
    {
        try {
            $totalOrders = Order::count();
            $totalRevenue = Order::where('order_status', 'completed')->sum('total_amount');
            $totalProducts = Product::count();
            $pendingOrders = Order::where('order_status', 'pending')->count();
            
            return response()->json([
                'success' => true,
                'stats' => [
                    'total_orders' => $totalOrders,
                    'total_revenue' => $totalRevenue,
                    'total_products' => $totalProducts,
                    'pending_orders' => $pendingOrders
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get stats'
            ], 500);
        }
    }

    public function getProducts()
    {
        try {
            $products = Product::orderBy('created_at', 'desc')->get();
            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get products'
            ], 500);
        }
    }

    public function getOrders()
    {
        try {
            $orders = Order::orderBy('created_at', 'desc')->get();
            return response()->json([
                'success' => true,
                'data' => $orders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get orders'
            ], 500);
        }
    }
}