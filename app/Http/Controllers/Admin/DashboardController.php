<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CountryPricing;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // إحصائيات الطلبات
        $totalOrders = Order::count();
        $todayOrders = Order::whereDate('created_at', Carbon::today())->count();
        $thisMonthOrders = Order::whereMonth('created_at', Carbon::now()->month)->count();
        $totalRevenue = Order::sum('total_amount');

        // إحصائيات البلدان
        $totalCountries = CountryPricing::count();

        // الطلبات الحديثة
        $recentOrders = Order::with('countryPricing')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'todayOrders',
            'thisMonthOrders',
            'totalRevenue',
            'totalCountries',
            'recentOrders'
        ));
    }
}
