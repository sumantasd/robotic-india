<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Enquiry extends Model
{
    public const TYPE_GENERAL_PRODUCT = 'general_product';
    public const TYPE_INDIVIDUAL_PRODUCT = 'individual_product';
    public const TYPE_DEALER = 'dealer';
    public const TYPE_CONTACT = 'contact';

    public const TYPES = [
        self::TYPE_GENERAL_PRODUCT => 'General Product Enquiry',
        self::TYPE_INDIVIDUAL_PRODUCT => 'Individual Product Enquiry',
        self::TYPE_DEALER => 'Dealer Enquiry',
        self::TYPE_CONTACT => 'Contact Enquiry',
    ];

    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_CONVERTED = 'converted';
    public const STATUS_CLOSED = 'closed';

    public const STATUSES = [
        self::STATUS_NEW => 'New',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_IN_PROGRESS => 'In Progress',
        self::STATUS_CONVERTED => 'Converted',
        self::STATUS_CLOSED => 'Closed',
    ];

    protected $fillable = [
        'enquiry_code',
        'product_id',
        'assigned_user_id',
        'enquiry_type',
        'customer_name',
        'phone',
        'email',
        'business_name',
        'business_type',
        'city',
        'state',
        'pin_code',
        'address',
        'interested_categories',
        'product_reference',
        'subject',
        'message',
        'source_page',
        'status',
        'admin_notes',
        'follow_up_date',
        'follow_up_reminder',
        'consent',
        'ip_address',
        'user_agent',
        'submission_hash',
    ];

    protected function casts(): array
    {
        return [
            'interested_categories' => 'array',
            'consent' => 'boolean',
            'follow_up_date' => 'date',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(EnquiryNote::class)->latest();
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(EnquiryStatusHistory::class)->latest();
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('enquiry_type', $type);
    }

    public function scopeOfStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public static function generateCode(): string
    {
        return 'ENQ-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
    }
}
