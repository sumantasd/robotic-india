<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Enquiry;
use App\Models\EnquiryStatusHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $enquiries = $this->filteredQuery($request)
            ->with(['product', 'assignedUser'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'products' => Product::ordered()->get(['id', 'name']),
        ]);
    }

    public function show(Enquiry $enquiry): View
    {
        $enquiry->load(['product', 'assignedUser', 'notes.user', 'statusHistories.user']);
        $admins = User::where('is_active', true)->whereHas('roles')->orderBy('name')->get(['id', 'name']);

        return view('admin.enquiries.show', compact('enquiry', 'admins'));
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Enquiry::STATUSES))],
            'assigned_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'follow_up_date' => ['nullable', 'date'],
            'follow_up_reminder' => ['nullable', 'string', 'max:255'],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $previousStatus = $enquiry->status;

        DB::transaction(function () use ($request, $enquiry, $validated, $previousStatus): void {
            $enquiry->update([
                'status' => $validated['status'],
                'assigned_user_id' => $validated['assigned_user_id'] ?? null,
                'follow_up_date' => $validated['follow_up_date'] ?? null,
                'follow_up_reminder' => $validated['follow_up_reminder'] ?? null,
                'admin_notes' => $validated['admin_notes'] ?? $enquiry->admin_notes,
            ]);

            if ($previousStatus !== $validated['status']) {
                EnquiryStatusHistory::create([
                    'enquiry_id' => $enquiry->id,
                    'user_id' => $request->user()?->id,
                    'from_status' => $previousStatus,
                    'to_status' => $validated['status'],
                    'remarks' => $validated['remarks'] ?? 'Status updated by admin.',
                ]);
            }
        });

        ActivityLog::record(
            'enquiry.updated',
            "Updated enquiry {$enquiry->enquiry_code} (Status: {$validated['status']})",
            $enquiry,
            ['from' => $previousStatus, 'to' => $validated['status']]
        );

        return redirect()->route('admin.enquiries.show', $enquiry)->with('success', 'Enquiry updated successfully.');
    }

    public function addNote(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
        ]);

        $enquiry->notes()->create([
            'user_id' => $request->user()?->id,
            'note' => $validated['note'],
        ]);

        ActivityLog::record('enquiry.note_added', "Added internal note to {$enquiry->enquiry_code}", $enquiry);

        return redirect()->route('admin.enquiries.show', $enquiry)->with('success', 'Internal note added.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)->with(['product', 'assignedUser'])->latest()->get();

        ActivityLog::record('enquiry.exported', 'Exported '.$rows->count().' enquiries to CSV');

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Enquiry Code', 'Type', 'Status', 'Customer Name', 'Phone', 'Email', 'Business Name', 'City', 'State', 'Product', 'Assigned To', 'Follow-up Date', 'Created At']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->enquiry_code,
                    Enquiry::TYPES[$row->enquiry_type] ?? $row->enquiry_type,
                    Enquiry::STATUSES[$row->status] ?? $row->status,
                    $row->customer_name,
                    $row->phone,
                    $row->email,
                    $row->business_name,
                    $row->city,
                    $row->state,
                    $row->product?->name ?? $row->product_reference,
                    $row->assignedUser?->name,
                    $row->follow_up_date?->format('Y-m-d'),
                    $row->created_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        }, 'robotic-india-enquiries-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Enquiry::query();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('enquiry_code', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%");
            });
        }

        if ($type = $request->string('type')->trim()->toString()) {
            $query->where('enquiry_type', $type);
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        if ($productId = $request->integer('product_id')) {
            $query->where('product_id', $productId);
        }

        if ($from = $request->string('date_from')->trim()->toString()) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->string('date_to')->trim()->toString()) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query;
    }
}
