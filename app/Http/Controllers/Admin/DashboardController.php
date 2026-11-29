<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Ringkasan statistik untuk admin.
     */
    public function index(): View
    {
        $stats = [
            'menu' => MenuItem::count(),
            'menu_active' => MenuItem::where('is_active', true)->count(),
            'testimonials' => Testimonial::count(),
            'faqs' => Faq::count(),
            'orders_new' => Order::where('status', 'baru')->count(),
            'orders_total' => Order::count(),
        ];

        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
