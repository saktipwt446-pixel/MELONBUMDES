<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'pending',
        'confirmed',
        'shipped',
        'completed',
        'cancelled',
    ];

    protected $fillable = [
        'customer_name',
        'customer_whatsapp',
        'order_summary',
        'total_weight_kg',
        'total_amount',
        'delivery_method',
        'shipping_cost',
        'status',
        'order_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'total_weight_kg' => 'decimal:2',
            'total_amount' => 'integer',
            'shipping_cost' => 'integer',
        ];
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        return $status && $status !== 'all'
            ? $query->where('status', $status)
            : $query;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $search = trim((string) $search);

        if ($search === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search): void {
            $query->where('customer_name', 'like', "%{$search}%")
                ->orWhere('customer_whatsapp', 'like', "%{$search}%")
                ->orWhere('order_summary', 'like', "%{$search}%");
        });
    }

    public function scopeFilterDeliveryMethod(Builder $query, ?string $deliveryMethod): Builder
    {
        return $deliveryMethod && $deliveryMethod !== 'all'
            ? $query->where('delivery_method', $deliveryMethod)
            : $query;
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->order_date->locale('id')->translatedFormat('d M Y');
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp'.number_format($this->total_amount, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-[#FEF08A] text-[#92400E]',
            'confirmed' => 'bg-[#2E5A2C] text-white',
            'shipped' => 'bg-[#DBEAFE] text-[#1D4ED8]',
            'completed' => 'bg-[#DCFCE7] text-[#15803D]',
            'cancelled' => 'bg-[#FEE2E2] text-[#B91C1C]',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function getDeliveryLabelAttribute(): string
    {
        return $this->delivery_method === 'delivery'
            ? 'Kirim ke Alamat'
            : 'Ambil di Greenhouse';
    }
}
