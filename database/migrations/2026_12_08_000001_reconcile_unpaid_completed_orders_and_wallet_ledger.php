<?php

use App\Models\NurseProfile;
use App\Models\NurseWallet;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\OrderPaymentService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sinkronisasi & rekonsiliasi ledger wallet, payments, dan transaksi yang terdampak
     * oleh bug NurseEReportController (amount gross vs net_amount & type admin_fee).
     */
    public function up(): void
    {
        DB::transaction(function () {
            $paymentService = app(OrderPaymentService::class);
            $adminUser = User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))->first();
            $adminWallet = $adminUser ? Wallet::where('user_id', $adminUser->id)->first() : null;

            // 1. Pastikan setiap order yang sudah 'paid' atau 'selesai' memiliki record Payment yang valid
            $paidOrCompletedOrders = Order::where(function ($q) {
                $q->where('payment_status', 'paid')
                  ->orWhereIn('status', ['selesai', 'completed']);
            })->get();

            foreach ($paidOrCompletedOrders as $order) {
                $breakdown = $paymentService->calculateBreakdown($order);
                $payment = Payment::where('order_id', $order->id)->first();

                if (!$payment) {
                    $payment = Payment::create([
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'transaction_id' => 'PAY-' . $order->order_number . '-RECON',
                        'gross_amount' => $breakdown['total_amount'],
                        'total_amount' => $breakdown['total_amount'],
                        'admin_fee' => $breakdown['admin_fee'],
                        'nurse_earning' => $breakdown['nurse_earning'],
                        'fee_percent' => $breakdown['fee_percent'],
                        'payment_method' => 'direct_payment',
                        'payment_type' => 'direct',
                        'payment_status' => 'paid',
                        'status' => 'paid',
                        'escrow_status' => in_array($order->status, ['selesai', 'completed']) ? 'released' : 'held',
                        'paid_at' => $order->updated_at ?? now(),
                        'settlement_time' => $order->updated_at ?? now(),
                    ]);
                }

                // 2. Perbaiki mutasi perawat yang sebelumnya mencatat gross total_amount alih-alih net_amount
                if ($order->nurse_id) {
                    $nurseWallet = Wallet::where('user_id', $order->nurse_id)->first();
                    if ($nurseWallet) {
                        $nurseTx = WalletTransaction::where('order_id', $order->id)
                            ->where('wallet_id', $nurseWallet->id)
                            ->where('type', 'order_income')
                            ->first();

                        if ($nurseTx && (int) $nurseTx->amount !== (int) $breakdown['nurse_earning'] && (int) $nurseTx->net_amount === (int) $breakdown['nurse_earning']) {
                            DB::table('wallet_transactions')
                                ->where('id', $nurseTx->id)
                                ->update([
                                    'amount' => (int) $breakdown['nurse_earning'],
                                    'platform_fee' => (int) $breakdown['admin_fee'],
                                    'payment_id' => $nurseTx->payment_id ?: $payment->id,
                                    'updated_at' => now(),
                                ]);
                        }
                    }
                }

                // 3. Perbaiki mutasi admin bertipe 'admin_fee' -> 'order_income' & selaraskan nominal admin_fee
                if ($adminWallet) {
                    $adminTx = WalletTransaction::where('order_id', $order->id)
                        ->where('wallet_id', $adminWallet->id)
                        ->whereIn('type', ['admin_fee', 'order_income'])
                        ->first();

                    if ($adminTx && $adminTx->type === 'admin_fee') {
                        DB::table('wallet_transactions')
                            ->where('id', $adminTx->id)
                            ->update([
                                'type' => 'order_income',
                                'amount' => (int) $breakdown['admin_fee'],
                                'net_amount' => (int) $breakdown['admin_fee'],
                                'platform_fee' => (int) $breakdown['admin_fee'],
                                'payment_id' => $adminTx->payment_id ?: $payment->id,
                                'updated_at' => now(),
                            ]);
                    }
                }
            }

            // 4. Rekalkulasi ulang saldo semua wallet Escrow (perawat & admin) berdasarkan buku besar yang sudah bersih
            $escrowWallets = Wallet::whereHas('user.roles', function ($q) {
                $q->whereIn('name', ['perawat', 'admin']);
            })->get();

            foreach ($escrowWallets as $w) {
                $txs = DB::table('wallet_transactions')->where('wallet_id', $w->id)->orderBy('id')->get();
                $running = 0;
                foreach ($txs as $t) {
                    if (in_array($t->type, ['order_income', 'admin_fee', 'payout_release', 'topup', 'initial_balance'])) {
                        $running += abs((int) $t->amount);
                    } elseif (in_array($t->type, ['refund_reversal', 'payout_hold', 'withdrawal'])) {
                        $running = max(0, $running - abs((int) $t->amount));
                    }
                    if ((int) $t->balance_after !== $running) {
                        DB::table('wallet_transactions')
                            ->where('id', $t->id)
                            ->update([
                                'balance_after' => $running,
                                'updated_at' => now(),
                            ]);
                    }
                }

                $w->balance = $running;
                $w->save();

                // Sinkronkan juga nurse_wallets & nurse_profiles
                $nw = NurseWallet::where('nurse_id', $w->user_id)->first();
                if ($nw) {
                    $nw->balance = $running;
                    $nw->save();
                }

                $np = NurseProfile::where('user_id', $w->user_id)->first();
                if ($np) {
                    $np->balance = $running;
                    $np->save();
                }
            }
        });
    }

    public function down(): void
    {
        // Data reconciliation migration is non-destructive and not reverted on rollback.
    }
};
