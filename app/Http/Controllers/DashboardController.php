<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RecentActivity;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard overview.
     */
    public function index()
    {
        // Fetch all products to calculate stats
        $products = Product::all();

        // Dashboard statistics
        $totalProducts = $products->count();
        $lowStockCount = $products->where('status', 'Low Stock')->count();

        // Mock orders (temporary)
        $ordersToday = 8;

        // Get 5 most recent activity logs (if available)
        // Fetch the 5 most recent activities
$recentActivity = RecentActivity::latest()
    ->take(5)
    ->get()
    ->map(function ($activity) {
        return (object)[
            'product_name' => $activity->product_name,
            'action' => $activity->action,
            'date' => \Carbon\Carbon::parse($activity->created_at)->format('M d, Y h:i A'),
        ];
    });

        // Send data to the dashboard view
        return view('dashboard', compact(
            'totalProducts',
            'lowStockCount',
            'ordersToday',
            'recentActivity'
        ));
    }
}