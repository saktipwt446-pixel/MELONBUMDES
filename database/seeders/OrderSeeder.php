<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'customer_name' => 'Tri Wahyudi',
                'customer_whatsapp' => '0812-3456-7890',
                'order_summary' => 'Melon Golden Aroma (3 kg), Melon Honey Globe (2 kg)',
                'total_weight_kg' => 5,
                'total_amount' => 206000,
                'delivery_method' => 'delivery',
                'shipping_cost' => 15000,
                'status' => 'pending',
                'order_date' => '2026-12-07',
            ],
            [
                'customer_name' => 'Nur Sakti',
                'customer_whatsapp' => '0813-4567-8901',
                'order_summary' => 'Melon Golden Aroma (4 kg)',
                'total_weight_kg' => 4,
                'total_amount' => 148000,
                'delivery_method' => 'pickup',
                'shipping_cost' => 0,
                'status' => 'confirmed',
                'order_date' => '2026-12-06',
            ],
            [
                'customer_name' => 'Wahyu',
                'customer_whatsapp' => '0814-5678-9012',
                'order_summary' => 'Melon Honey Globe (3 kg)',
                'total_weight_kg' => 3,
                'total_amount' => 135000,
                'delivery_method' => 'delivery',
                'shipping_cost' => 15000,
                'status' => 'shipped',
                'order_date' => '2026-12-05',
            ],
            [
                'customer_name' => 'Nur',
                'customer_whatsapp' => '0815-6789-0123',
                'order_summary' => 'Melon Golden Aroma (3 kg)',
                'total_weight_kg' => 3,
                'total_amount' => 114000,
                'delivery_method' => 'pickup',
                'shipping_cost' => 0,
                'status' => 'completed',
                'order_date' => '2026-12-04',
            ],
        ];

        $additionalStatuses = [
            ...array_fill(0, 2, 'pending'),
            ...array_fill(0, 9, 'confirmed'),
            ...array_fill(0, 1, 'shipped'),
            ...array_fill(0, 34, 'completed'),
            ...array_fill(0, 2, 'cancelled'),
        ];

        foreach ($additionalStatuses as $index => $status) {
            $number = $index + 5;
            $orders[] = [
                'customer_name' => 'Pelanggan '.$number,
                'customer_whatsapp' => '0899-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT).'-'.str_pad((string) ($number + 1000), 4, '0', STR_PAD_LEFT),
                'order_summary' => 'Melon Golden Aroma (2 kg)',
                'total_weight_kg' => 2,
                'total_amount' => 90000,
                'delivery_method' => $number % 2 === 0 ? 'delivery' : 'pickup',
                'shipping_cost' => $number % 2 === 0 ? 15000 : 0,
                'status' => $status,
                'order_date' => now()->setDate(2026, 12, 3)->subDays($index % 28)->toDateString(),
            ];
        }

        foreach ($orders as $order) {
            Order::query()->updateOrCreate(
                [
                    'customer_whatsapp' => $order['customer_whatsapp'],
                    'order_date' => $order['order_date'],
                ],
                $order,
            );
        }
    }
}
