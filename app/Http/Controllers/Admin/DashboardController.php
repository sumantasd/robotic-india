<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statusCounts = [];
        foreach (array_keys(Enquiry::STATUSES) as $status) {
            $statusCounts[$status] = Enquiry::where('status', $status)->count();
        }

        return view('admin.dashboard', [
            'stats' => [
                'total_products' => Product::count(),
                'active_products' => Product::where('is_active', true)->count(),
                'total_enquiries' => Enquiry::count(),
                'new_enquiries' => $statusCounts[Enquiry::STATUS_NEW] ?? 0,
                'in_progress_enquiries' => $statusCounts[Enquiry::STATUS_IN_PROGRESS] ?? 0,
                'converted_enquiries' => $statusCounts[Enquiry::STATUS_CONVERTED] ?? 0,
                'subscribers' => NewsletterSubscriber::where('status', NewsletterSubscriber::STATUS_SUBSCRIBED)->count(),
            ],
            'statusCounts' => $statusCounts,
            'recentEnquiries' => Enquiry::with('product')->latest()->limit(6)->get(),
            'recentLogs' => ActivityLog::with('user')->latest()->limit(8)->get(),
        ]);
    }
}
