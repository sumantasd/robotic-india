<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\EnquiryStatusHistory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnquiryService
{
    /**
     * Persist a new enquiry with duplicate-submission protection and status history.
     *
     * @return array{enquiry: Enquiry, duplicate: bool}
     */
    public function store(array $payload, Request $request): array
    {
        $hash = hash('sha256', implode('|', [
            $payload['enquiry_type'],
            preg_replace('/\s+/', '', (string) $payload['phone']),
            strtolower((string) ($payload['email'] ?? '')),
            trim((string) ($payload['subject'] ?? '')),
            trim((string) ($payload['message'] ?? '')),
        ]));

        $existing = Enquiry::where('submission_hash', $hash)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->first();

        if ($existing) {
            return ['enquiry' => $existing, 'duplicate' => true];
        }

        $productId = $payload['product_id'] ?? null;
        $productReference = $payload['product_reference'] ?? null;

        if (! $productId && $productReference) {
            $matchedProduct = Product::where('name', $productReference)
                ->orWhere('slug', $productReference)
                ->first();
            if ($matchedProduct) {
                $productId = $matchedProduct->id;
            }
        }

        $enquiry = DB::transaction(function () use ($payload, $request, $hash, $productId, $productReference): Enquiry {
            $record = Enquiry::create([
                'enquiry_code' => Enquiry::generateCode(),
                'product_id' => $productId,
                'enquiry_type' => $payload['enquiry_type'],
                'customer_name' => $payload['customer_name'],
                'phone' => $payload['phone'],
                'email' => $payload['email'] ?? null,
                'business_name' => $payload['business_name'] ?? null,
                'business_type' => $payload['business_type'] ?? null,
                'city' => $payload['city'] ?? null,
                'state' => $payload['state'] ?? null,
                'pin_code' => $payload['pin_code'] ?? null,
                'address' => $payload['address'] ?? null,
                'interested_categories' => $payload['interested_categories'] ?? null,
                'product_reference' => $productReference,
                'subject' => $payload['subject'] ?? null,
                'message' => $payload['message'] ?? null,
                'source_page' => $request->headers->get('referer'),
                'status' => Enquiry::STATUS_NEW,
                'consent' => true,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'submission_hash' => $hash,
            ]);

            EnquiryStatusHistory::create([
                'enquiry_id' => $record->id,
                'from_status' => null,
                'to_status' => Enquiry::STATUS_NEW,
                'remarks' => 'Enquiry submitted via public website.',
            ]);

            return $record;
        });

        return ['enquiry' => $enquiry, 'duplicate' => false];
    }
}
