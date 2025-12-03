<?php

use Livewire\Volt\Component;
use App\Models\CheckIn;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

new class extends Component {
    public $labels = [];
    public $data = [];

    public function mount()
    {
        $user = Auth::user();
        
        // Show last 6 months
        $endDate = now()->endOfMonth();
        $startDate = now()->subMonths(5)->startOfMonth();

        $checkins = CheckIn::where('user_id', $user->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy(function($checkin) {
                return $checkin->date->format('Y-m');
            });

        $current = $startDate->copy();
        while ($current <= $endDate) {
            $monthKey = $current->format('Y-m');
            $count = isset($checkins[$monthKey]) ? $checkins[$monthKey]->count() : 0;
            
            $this->labels[] = $current->format('M');
            $this->data[] = $count;
            
            $current->addMonth();
        }
    }
}; ?>

<div class="rounded-lg border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Monthly Activity</h3>
            <p class="text-sm text-neutral-500 dark:text-neutral-400">Your check-in frequency over the last 6 months.</p>
        </div>
    </div>

    <div 
        x-data="{
            init() {
                new Chart(this.$refs.canvas, {
                    type: 'bar',
                    data: {
                        labels: @js($labels),
                        datasets: [{
                            label: 'Check-ins',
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
        }"
        class="h-64 w-full"
    >
        <canvas x-ref="canvas"></canvas>
    </div>
</div>