<?php

namespace App\Exports;

use App\Models\Order;
use App\Enums\OrderStatus;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $search;
    protected $statusFilter;
    protected $sortBy;
    protected $sortDirection;

    public function __construct($search = '', $statusFilter = '', $sortBy = 'created_at', $sortDirection = 'desc')
    {
        $this->search = $search;
        $this->statusFilter = $statusFilter;
        $this->sortBy = $sortBy;
        $this->sortDirection = $sortDirection;
    }

    public function query()
    {
        $query = Order::query()
            ->with('user')
            ->when($this->search, function ($q) {
                $q->where('invoice_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($query) {
                      $query->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                  });
            })
            ->when($this->statusFilter, function ($q) {
                $q->where('status', $this->statusFilter);
            });

        if ($this->sortBy === 'user.name') {
            $query->join('users', 'orders.user_id', '=', 'users.id')
                  ->select('orders.*')
                  ->orderBy('users.name', $this->sortDirection);
        } else {
            $query->orderBy($this->sortBy, $this->sortDirection);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Invoice Number',
            'Member Name',
            'Member Email',
            'Plan Name',
            'Duration',
            'Amount',
            'Status',
            'Payment Method',
            'Order Date',
        ];
    }

    public function map($order): array
    {
        return [
            $order->invoice_number,
            $order->user->name,
            $order->user->email,
            $order->payload['plan_name'] ?? 'N/A',
            $order->payload['duration'] ?? 'N/A',
            $order->amount,
            $order->status->name,
            $order->payment_method === 1 ? 'Auto' : 'Manual',
            $order->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
