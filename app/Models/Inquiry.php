<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Module 11: Contact Page API - Inquiry Model
 */
class Inquiry extends Model
{
    protected $table = 'inquiries';

    public const STATUS_NEW      = 'new';
    public const STATUS_READ     = 'read';
    public const STATUS_REPLIED  = 'replied';
    public const STATUS_ARCHIVED = 'archived';

    public const TYPE_CONTACT_INQUIRY = 'contact_inquiry';
    public const TYPE_EVENT_BOOKING   = 'event_booking';
    public const TYPE_EVENT_INQUIRY   = 'event_inquiry';

    public static array $allowedStatuses = [
        self::STATUS_NEW,
        self::STATUS_READ,
        self::STATUS_REPLIED,
        self::STATUS_ARCHIVED,
    ];

    public static array $allowedTypes = [
        self::TYPE_CONTACT_INQUIRY,
        self::TYPE_EVENT_BOOKING,
        self::TYPE_EVENT_INQUIRY,
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'serviceInterested',
        'consultationMode',
        'preferredTimeSlot',
        'inquiryType',
        'eventName',
        'message',
        'status',
        'adminNotes',
        'ipAddress',
        'userAgent',
    ];

    protected static ?bool $hasInquiryTypeCols = null;

    /**
     * Ensure 'inquiryType' and 'eventName' columns exist, attempting to add them automatically if missing.
     */
    public static function ensureInquiryTypeColumns(): bool
    {
        if (static::$hasInquiryTypeCols !== null) {
            return static::$hasInquiryTypeCols;
        }

        try {
            $hasType = Schema::hasColumn('inquiries', 'inquiryType');
            $hasEvent = Schema::hasColumn('inquiries', 'eventName');

            if (! $hasType || ! $hasEvent) {
                Schema::table('inquiries', function ($table) use ($hasType, $hasEvent) {
                    if (! $hasType) {
                        $table->string('inquiryType', 50)->nullable()->default(self::TYPE_CONTACT_INQUIRY)->after('status');
                    }
                    if (! $hasEvent) {
                        $table->string('eventName', 255)->nullable()->after('inquiryType');
                    }
                });
            }

            return static::$hasInquiryTypeCols = (
                Schema::hasColumn('inquiries', 'inquiryType')
                && Schema::hasColumn('inquiries', 'eventName')
            );
        } catch (\Throwable $e) {
            return static::$hasInquiryTypeCols = false;
        }
    }

    public function getFillable(): array
    {
        $fillable = $this->fillable;
        if (! static::ensureInquiryTypeColumns()) {
            $fillable = array_values(array_diff($fillable, ['inquiryType', 'eventName']));
        }
        return $fillable;
    }

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope for status filter.
     */
    public function scopeStatus($query, ?string $status)
    {
        if (! empty($status) && in_array(strtolower($status), static::$allowedStatuses, true)) {
            return $query->where('status', strtolower($status));
        }
        return $query;
    }

    /**
     * Scope for search term (searches name, email, phone, serviceInterested, message).
     */
    public function scopeSearch($query, ?string $term)
    {
        if (empty($term)) {
            return $query;
        }

        $term = '%' . trim($term) . '%';
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', $term)
              ->orWhere('email', 'like', $term)
              ->orWhere('phone', 'like', $term)
              ->orWhere('serviceInterested', 'like', $term)
              ->orWhere('consultationMode', 'like', $term)
              ->orWhere('preferredTimeSlot', 'like', $term)
              ->orWhere('inquiryType', 'like', $term)
              ->orWhere('eventName', 'like', $term)
              ->orWhere('message', 'like', $term);
        });
    }

    /**
     * Alias for snake_case attribute compatibility.
     */
    public function setServiceInterestedAttribute($value): void
    {
        $this->attributes['serviceInterested'] = $value;
    }

    /**
     * Return public-safe array payload (excludes admin notes and IP/user-agent).
     */
    public function toPublicPayload(): array
    {
        return [
            'id'                => $this->id,
            'name'              => (string) $this->name,
            'email'             => $this->email ? (string) $this->email : null,
            'phone'             => $this->phone ? (string) $this->phone : null,
            'serviceInterested' => $this->serviceInterested ? (string) $this->serviceInterested : null,
            'consultationMode'  => $this->consultationMode ? (string) $this->consultationMode : null,
            'preferredTimeSlot' => $this->preferredTimeSlot ? (string) $this->preferredTimeSlot : null,
            'inquiryType'       => $this->inquiryType ? (string) $this->inquiryType : self::TYPE_CONTACT_INQUIRY,
            'eventName'         => $this->eventName ? (string) $this->eventName : null,
            'message'           => $this->message ? (string) $this->message : null,
            'status'            => (string) ($this->status ?? self::STATUS_NEW),
            'createdAt'         => $this->created_at?->toISOString(),
            'updatedAt'         => $this->updated_at?->toISOString(),
        ];
    }

    /**
     * Return formatted admin array payload.
     */
    public function toPayload(): array
    {
        return [
            'id'                => $this->id,
            'name'              => (string) $this->name,
            'email'             => $this->email ? (string) $this->email : null,
            'phone'             => $this->phone ? (string) $this->phone : null,
            'serviceInterested' => $this->serviceInterested ? (string) $this->serviceInterested : null,
            'consultationMode'  => $this->consultationMode ? (string) $this->consultationMode : null,
            'preferredTimeSlot' => $this->preferredTimeSlot ? (string) $this->preferredTimeSlot : null,
            'inquiryType'       => $this->inquiryType ? (string) $this->inquiryType : self::TYPE_CONTACT_INQUIRY,
            'eventName'         => $this->eventName ? (string) $this->eventName : null,
            'message'           => $this->message ? (string) $this->message : null,
            'status'            => (string) ($this->status ?? self::STATUS_NEW),
            'adminNotes'        => $this->adminNotes ? (string) $this->adminNotes : null,
            'ipAddress'         => $this->ipAddress ? (string) $this->ipAddress : null,
            'createdAt'         => $this->created_at?->toISOString(),
            'updatedAt'         => $this->updated_at?->toISOString(),
        ];
    }
}

