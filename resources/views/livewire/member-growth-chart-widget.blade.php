<?php

use Livewire\Volt\Component;
use App\Models\User;

new class extends Component {
    public $labels = [];
    public $data = [];

    public function mount()
    {
        $endDate = now()->endOfMonth();
        $startDate = now()->subMonths(5)->startOfMonth();

        // Count new members (users with PUBLIC role who have at least one subscription)
        $members = User::members()
            ->has('subscriptions')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($member) {
                return $member->created_at->format('Y-m');
            });

        $current = $startDate->copy();
        while ($current <= $endDate) {
            $monthKey = $current->format('Y-m');
            $count = isset($members[$monthKey]) ? $members[$monthKey]->count() : 0;

            $this->labels[] = $current->format('M');
            $this->data[] = $count;

            $current->addMonth();
        }
    }
}; ?>

<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold">Member Growth</h3>
            <p class="text-sm text-neutral-600 dark:text-neutral-400">Last 6 months</p>
        </div>
    </div>

    <!-- Chart Placeholder -->
    <div x-data="{
        init() {
            new Chart(this.$refs.canvas, {
                type: 'bar',
                data: {
                    labels: @js($labels),
                    datasets: [{
                        label: 'New Member',
                        data: @js($data),
                        backgroundColor: document.documentElement.classList.contains('dark') ? '#ffffff' : '#171717',
                        borderRadius: 4,
                        barThickness: 20,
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
                                stepSize: 1,
                                color: document.documentElement.classList.contains('dark') ? '#a3a3a3' : '#737373'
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
    }" class="h-64 w-full">
        <canvas x-ref="canvas"></canvas>
    </div>
</div>