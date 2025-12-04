<?php

use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use App\Services\PaymentGatewayService;
use App\Models\Order;
use App\Enums\OrderStatus;
use App\Models\OrderProof;

new class extends Component {
    use WithFileUploads;

    public string $plan = '';
    public array $planDetails = [];
    public int $paymentMethod = 1; // 1 = automatic, 2 = manual

    public array $proof_images = [];

    public function mount(string $plan)
    {
        $this->plan = $plan;
        $this->planDetails = Subscription::getPlan($plan);

        if (empty($this->planDetails)) {
            return redirect()->route('purchase-membership');
        }

        // Check if user already has a pending order
        $existingOrder = Order::where('user_id', Auth::id())
            ->where('status', OrderStatus::Unpaid)
            ->first();

        if ($existingOrder) {
            session()->flash('message', 'Anda sudah memiliki order yang sedang diproses.');
            return redirect()->route('orders.show', $existingOrder->invoice_number);
        }
    }

    public function processPayment()
    {
        $user = Auth::user();

        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'invoice_number' => Order::generateInvoiceNumber(),
            'membership' => $this->plan,
            'status' => OrderStatus::Unpaid,
            'amount' => $this->planDetails['price'],
            'payment_method' => $this->paymentMethod,
            'payload' => [
                'plan' => $this->plan,
                'plan_name' => $this->planDetails['name'],
                'duration' => $this->planDetails['duration'],
                'description' => $this->planDetails['description'],
            ],
        ]);

        if ($this->paymentMethod === 1) {
            // Automatic payment via gateway
            $paymentGateway = new PaymentGatewayService();
            $redirectUrl = $paymentGateway->createPayment($order);
            return $this->redirect($redirectUrl);
        } else {
            // Manual payment - upload proof
            $this->validate([
                'proof_images' => 'required|array|min:1|max:3',
                'proof_images.*' => 'required|image|max:2048',
            ]);

            $imagePaths = [];
            foreach ($this->proof_images as $image) {
                $path = $image->store('payment-proofs', 'public');
                $imagePaths[] = $path;
            }

            OrderProof::create([
                'order_id' => $order->id,
                'images' => $imagePaths,
            ]);

            session()->flash('message', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
            return $this->redirect(route('orders.show', $order->invoice_number));
        }
    }
}; ?>

@assets
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env("MIDTRANS_CLIENT_KEY") }}"></script>
@endassets

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">{{ __('Checkout') }}</h1>
        <p class="mt-2 text-zinc-600 dark:text-zinc-400">{{ __('Review pesanan anda sebelum melakukan pembayaran.') }}
        </p>
    </div>

    <div
        class="bg-white dark:bg-zinc-900 shadow rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-800">
        <div class="p-6 space-y-6">
            <!-- Order Summary -->
            <div>
                <h2 class="text-lg font-medium text-zinc-900 dark:text-white mb-4">{{ __('Ringkasan Pesanan') }}</h2>
                <div class="flex justify-between items-center py-4 border-b border-zinc-200 dark:border-zinc-800">
                    <div>
                        <h3 class="font-medium text-zinc-900 dark:text-white">{{ $planDetails['name'] }} Membership</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $planDetails['description'] }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium text-zinc-900 dark:text-white">Rp
                            {{ number_format($planDetails['price'], 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $planDetails['duration'] }}</p>
                    </div>
                </div>
                <div class="flex justify-between items-center py-4">
                    <span class="font-bold text-lg text-zinc-900 dark:text-white">{{ __('Total') }}</span>
                    <span class="font-bold text-lg text-red-600">Rp
                        {{ number_format($planDetails['price'], 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Method -->
            <div>
                <h2 class="text-lg font-medium text-zinc-900 dark:text-white mb-4">{{ __('Metode Pembayaran') }}</h2>

                <div class="space-y-3">
                    <!-- Automatic Payment -->
                    <label
                        class="relative flex cursor-pointer items-center gap-4 rounded-lg border p-4 transition-colors
                        {{ $paymentMethod === 1 ? 'border-red-500 bg-red-50 dark:bg-red-950/20' : 'border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 dark:hover:border-zinc-700' }}">
                        <input type="radio" wire:model.live="paymentMethod" value="1" class="sr-only">
                        <div class="flex size-5 shrink-0 items-center justify-center rounded-full border-2
                            {{ $paymentMethod === 1 ? 'border-red-500' : 'border-zinc-300 dark:border-zinc-700' }}">
                            @if($paymentMethod === 1)
                                <div class="size-2.5 rounded-full bg-red-500"></div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <img class="h-6 w-auto object-contain"
                                    src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Logo_QRIS.svg/1200px-Logo_QRIS.svg.png"
                                    alt="QRIS">
                                <p class="font-medium text-zinc-900 dark:text-white">Otomatis (Payment Gateway)</p>
                            </div>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Bayar langsung via QRIS, Transfer
                                Bank, E-wallet</p>
                        </div>
                        @if($paymentMethod === 1)
                            <div class="text-red-500">
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        @endif
                    </label>

                    <!-- Manual Payment -->
                    <label
                        class="relative flex cursor-pointer items-center gap-4 rounded-lg border p-4 transition-colors
                        {{ $paymentMethod === 2 ? 'border-red-500 bg-red-50 dark:bg-red-950/20' : 'border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 dark:hover:border-zinc-700' }}">
                        <input type="radio" wire:model.live="paymentMethod" value="2" class="sr-only">
                        <div class="flex size-5 shrink-0 items-center justify-center rounded-full border-2
                            {{ $paymentMethod === 2 ? 'border-red-500' : 'border-zinc-300 dark:border-zinc-700' }}">
                            @if($paymentMethod === 2)
                                <div class="size-2.5 rounded-full bg-red-500"></div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-zinc-900 dark:text-white">Manual (Transfer Bank)</p>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Upload bukti pembayaran untuk
                                verifikasi admin</p>
                        </div>
                        @if($paymentMethod === 2)
                            <div class="text-red-500">
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        @endif
                    </label>
                </div>

                <!-- Manual Payment Details -->
                @if($paymentMethod === 2)
                    <div
                        class="mt-4 rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800/50">
                        <h3 class="mb-3 font-medium text-zinc-900 dark:text-white">Informasi Transfer Bank</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-zinc-600 dark:text-zinc-400">Bank</span>
                                <span class="font-medium text-zinc-900 dark:text-white">BCA</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-600 dark:text-zinc-400">Nomor Rekening</span>
                                <span class="font-mono font-medium text-zinc-900 dark:text-white">1234567890</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-600 dark:text-zinc-400">Atas Nama</span>
                                <span class="font-medium text-zinc-900 dark:text-white">Big Gym</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                            <label class="block text-sm font-medium text-zinc-900 dark:text-white mb-2">
                                Upload Bukti Pembayaran (Max 3 gambar)
                            </label>
                            <input type="file" wire:model="proof_images" multiple accept="image/*"
                                class="block w-full text-sm text-zinc-900 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 dark:file:bg-red-950 dark:file:text-red-400">
                            @error('proof_images') <span class="mt-1 text-xs text-red-600">{{ $message }}</span> @enderror
                            @error('proof_images.*') <span class="mt-1 text-xs text-red-600">{{ $message }}</span> @enderror

                            @if($proof_images)
                                <div class="mt-3 grid grid-cols-3 gap-2">
                                    @foreach($proof_images as $image)
                                        <div
                                            class="relative aspect-square rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700">
                                            <img src="{{ $image->temporaryUrl() }}" class="h-full w-full object-cover">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div
            class="bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4 flex items-center justify-between border-t border-zinc-200 dark:border-zinc-800">
            <a href="{{ route('purchase-membership') }}"
                class="text-sm font-medium text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">
                {{ __('Kembali') }}
            </a>
            <flux:button wire:click="processPayment" variant="primary"
                :disabled="$paymentMethod === 2 && empty($proof_images)">
                {{ $paymentMethod === 1 ? __('Bayar Sekarang') : __('Upload Bukti & Lanjutkan') }}
            </flux:button>
        </div>
    </div>
</div>