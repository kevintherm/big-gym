<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\OrderProof;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'invoice_number',
        'membership',
        'status',
        'amount',
        'payload',
        'payment_method',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payload' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proof() {
        return $this->hasOne(OrderProof::class);
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(md5(uniqid()), 0, 6));
        
        return "{$prefix}-{$date}-{$random}";
    }

    public function isPaid(): bool
    {
        return $this->status === OrderStatus::Paid;
    }

    public function markAsPaid(): void
    {
        $this->update(['status' => OrderStatus::Paid]);
    }
}
