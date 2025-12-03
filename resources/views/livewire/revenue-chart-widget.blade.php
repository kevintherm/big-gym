<?php

use Livewire\Volt\Component;
use App\Models\Order;
use App\Enums\OrderStatus;

new class extends Component {
    public $labels = [];
    public $data = [];

    public function mount()
    {
        $endDate = now()->endOfMonth();
        $startDate = now()->subMonths(5)->startOfMonth();

        // Calculate revenue per month
        $orders = Order::where('status', OrderStatus::Paid)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($order) {
                return $order->created_at->format('Y-m');
            });

        $current = $startDate->copy();
        while ($current <= $endDate) {
            $monthKey = $current->format('Y-m');
            $revenue = isset($orders[$monthKey]) ? $orders[$monthKey]->sum('amount') : 0;

            $this->labels[] = $current->format('M');
            $this->data[] = $revenue / 1000; // Convert to thousands

            $current->addMonth();
        }
    }
}; ?>

<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Revenue</h3>
            <p class="text-sm text-neutral-500 dark:text-neutral-400">Last 6 months (in thousands)</p>
        </div>
    </div>

    <div 
        x-data="{
            init() {
                new Chart(this.$refs.canvas, {
                    type: 'line',
                    data: {
                        labels: @js($labels),
                        datasets: [{
                            label: 'Revenue (Rp)',
                            data: @js($data),
                            borderColor: document.documentElement.classList.contains('dark') ? '#ffffff' : '#171717',
                            backgroundColor: document.documentElement.classList.contains('dark') ? 'rgba(255, 255, 255, 0.1)' : 'rgba(23, 23, 23, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: document.documentElement.classList.contains('dark') ? '#a3a3a3' : '#737373',
                                    callback: function(value) {
                                        return 'Rp ' + value + 'k';
                                    }
                                },
                                grid: {
                                    color: document.documentElement.classList.contains('dark') ? '#404040' : '#e5e5e5'
                                }
                            },
                            x: {
                                ticks: {
                                    color: document.documentElement.classList.contains('dark') ? '#a3a3a3' : '#737373'
                                },
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }
        }"
        class="h-64 w-full"
    >
        <canvas x-ref="canvas"></canvas>
    </div>
</div>
