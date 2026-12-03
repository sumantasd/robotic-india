<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterController extends Controller
{
    public function index(Request $request): View
    {
        $query = NewsletterSubscriber::latest('subscribed_at');

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $subscribers = $query->paginate(20)->withQueryString();

        return view('admin.newsletter.index', compact('subscribers'));
    }

    public function toggleStatus(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $next = $subscriber->status === NewsletterSubscriber::STATUS_SUBSCRIBED
            ? NewsletterSubscriber::STATUS_UNSUBSCRIBED
            : NewsletterSubscriber::STATUS_SUBSCRIBED;

        $subscriber->update(['status' => $next]);

        ActivityLog::record('newsletter.status_updated', "Updated subscriber {$subscriber->email} to {$next}", $subscriber);

        return back()->with('success', 'Subscriber status updated.');
    }

    public function exportCsv(): StreamedResponse
    {
        $rows = NewsletterSubscriber::latest('subscribed_at')->get();

        ActivityLog::record('newsletter.exported', 'Exported '.$rows->count().' newsletter subscribers to CSV');

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Name', 'Status', 'Subscribed At']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->email,
                    $row->name,
                    $row->status,
                    $row->subscribed_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        }, 'robotic-india-newsletter-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
