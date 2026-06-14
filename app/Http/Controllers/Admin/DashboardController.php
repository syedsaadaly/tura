<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BulkOrderRequest;
use App\Models\ContactInquiry;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_inquiries'      => ContactInquiry::count(),
            'unread_inquiries'     => ContactInquiry::where('is_read', false)->count(),
            'total_orders'         => BulkOrderRequest::count(),
            'new_orders'           => BulkOrderRequest::where('status', 'new')->count(),
            'total_services'       => Service::count(),
            'active_services'      => Service::where('is_active', true)->count(),
        ];

        $recentInquiries = ContactInquiry::latest()->take(5)->get();
        $recentOrders    = BulkOrderRequest::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentOrders'));
    }
}
