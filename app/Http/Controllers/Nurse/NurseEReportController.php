<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\EReport;
use App\Models\EReportPhoto;
use App\Models\NurseProfile;
use App\Models\NurseWallet;
use App\Models\Order;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Notifications\PatientOrderStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NurseEReportController extends Controller
{
    /**
     * Tampilkan formulir atau data E-Report untuk pesanan tertentu.
     */
    public function show(Request $request, Order $order)
    {
        /** @var User $user */
        $user = Auth::user();

        // Validasi akses: Hanya perawat yang ditugaskan atau admin
        if ($order->nurse_id !== $user->id && !$user->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki hak akses untuk pesanan ini.');
        }

        // Cegah akses form E-Report jika pasien belum melunasi pembayaran
        if (!$order->eReport && $order->payment_status !== 'paid') {
            $unpaidMsg = 'Pesanan ini belum dibayar oleh pasien. Perawat hanya dapat mengisi E-Report setelah pembayaran pasien lunas.';
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $unpaidMsg], 422);
            }
            return redirect()->route('perawat.dashboard')->with('error', $unpaidMsg);
        }

        // WAJIB: Perawat harus sudah berada di tahap 'tindakan_berlangsung' sebelum mengisi E-Report & menyelesaikan pesanan
        if (!$order->eReport && $order->status !== 'tindakan_berlangsung' && !$user->hasRole('admin')) {
            $stageMsg = 'Perawat hanya dapat mengisi E-Report dan menyelesaikan perawatan setelah menekan tahapan Mulai Perjalanan → Sampai di Lokasi → Mulai Perawatan.';
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $stageMsg], 422);
            }
            return redirect()->route('perawat.dashboard')->with('error', $stageMsg);
        }

        $order->load(['patient', 'serviceCatalog', 'eReport.photos']);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'order' => $order,
                'e_report' => $order->eReport,
            ]);
        }

        return view('pages.nurse.ereport-form', [
            'order' => $order,
            'eReport' => $order->eReport,
        ]);
    }

    /**
     * Simpan Lembar E-Report Klinis, selesaikan pesanan, dan jalankan Automated Settlement.
     */
    public function store(Request $request, Order $order)
    {
        /** @var User $user */
        $user = Auth::user();

        // Validasi perawat pemilik order
        if ($order->nurse_id !== $user->id && !$user->hasRole('admin')) {
            return back()->with('error', 'Anda tidak memiliki hak akses untuk pesanan ini.');
        }

        // Cek jika pesanan sudah selesai atau sudah ada E-Report
        if ($order->eReport) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'E-Report untuk pesanan ini sudah pernah diisi sebelumnya.'], 422);
            }
            return back()->with('error', 'E-Report untuk pesanan ini sudah pernah diisi sebelumnya.');
        }

        // WAJIB: Pasien harus sudah melunasi pembayaran sebelum perawat dapat menyelesaikan perawatan & mengisi E-Report
        if ($order->payment_status !== 'paid') {
            $unpaidMsg = 'Pesanan ini belum dibayar oleh pasien. Perawat hanya dapat mengisi E-Report dan menyelesaikan perawatan setelah pembayaran pasien lunas.';
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $unpaidMsg], 422);
            }
            return back()->with('error', $unpaidMsg);
        }

        // WAJIB: Perawat harus sudah berada di tahap 'tindakan_berlangsung' agar tidak bisa langsung selesai tanpa melalui perjalanan & tiba
        if ($order->status !== 'tindakan_berlangsung' && !$user->hasRole('admin')) {
            $stageMsg = 'Tidak dapat menyelesaikan perawatan sekarang. Pastikan Anda telah menekan tahapan Mulai Perjalanan → Sampai di Lokasi → Mulai Perawatan terlebih dahulu.';
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $stageMsg], 422);
            }
            return back()->with('error', $stageMsg);
        }

        // Validasi waktu aksi perawat (maksimal 30 menit sebelum jadwal perawatan dimulai dalam WIB)
        $actionCheck = $order->canNursePerformAction();
        if (! $actionCheck['allowed'] && ! $user->hasRole('admin')) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $actionCheck['message']], 422);
            }
            return back()->with('error', $actionCheck['message']);
        }

        $validated = $request->validate([
            'systolic' => ['required', 'integer', 'between:50,300'],
            'diastolic' => ['required', 'integer', 'between:30,200'],
            'body_temp' => ['required', 'numeric', 'between:30.0,45.0'],
            'pulse_rate' => ['required', 'integer', 'between:30,250'],
            'spo2' => ['required', 'integer', 'between:50,100'],
            'gds' => ['nullable', 'integer', 'between:20,800'],
            'clinical_notes' => ['required', 'string', 'min:2'],
            'family_education' => ['nullable', 'string'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ], [
            'systolic.required' => 'Nilai Tekanan Darah Sistolik wajib diisi.',
            'diastolic.required' => 'Nilai Tekanan Darah Diastolik wajib diisi.',
            'body_temp.required' => 'Suhu tubuh pasien wajib diisi.',
            'pulse_rate.required' => 'Denyut nadi pasien wajib diisi.',
            'spo2.required' => 'Saturasi oksigen (SpO2) wajib diisi.',
            'clinical_notes.required' => 'Ringkasan asuhan keperawatan / catatan klinis wajib diisi.',
            'clinical_notes.min' => 'Catatan klinis minimal berisi 2 karakter.',
        ]);

        try {
            DB::transaction(function () use ($order, $user, $validated, $request) {
                // 1. Simpan Lembar E-Report
                $eReport = EReport::create([
                    'order_id' => $order->id,
                    'nurse_id' => $order->nurse_id ?? $user->id,
                    'patient_id' => $order->patient_id,
                    'systolic' => (int) $validated['systolic'],
                    'diastolic' => (int) $validated['diastolic'],
                    'body_temp' => (float) $validated['body_temp'],
                    'pulse_rate' => (int) $validated['pulse_rate'],
                    'spo2' => (int) $validated['spo2'],
                    'gds' => !empty($validated['gds']) ? (int) $validated['gds'] : null,
                    'clinical_notes' => $validated['clinical_notes'],
                    'family_education' => $validated['family_education'] ?? null,
                ]);

                // 2. Simpan Foto Dokumentasi Tindakan
                if ($request->hasFile('photos')) {
                    $captions = $request->input('captions', []);
                    foreach ($request->file('photos') as $idx => $photo) {
                        $storedPath = $photo->store("documents/ereports/{$order->id}", 'public');
                        $captionText = $captions[$idx] ?? ('Dokumentasi Tindakan ' . ($idx + 1));

                        EReportPhoto::create([
                            'e_report_id' => $eReport->id,
                            'photo_path' => $storedPath,
                            'caption' => $captionText,
                        ]);
                    }
                }

                // 3. Ubah status pesanan secara otomatis menjadi 'selesai' (hanya untuk pesanan yang sudah lunas)
                $order->status = 'selesai';
                $order->save();

                // 4. Automated Settlement Pembagian Pendapatan (menggunakan breakdown standar OrderPaymentService, tanpa double credit)
                $paymentService = app(\App\Services\OrderPaymentService::class);
                $breakdown = $paymentService->calculateBreakdown($order);
                $totalAmount = $breakdown['total_amount'];
                $platformFee = $breakdown['admin_fee'];
                $nurseEarnings = $breakdown['nurse_earning'];
                $feePercent = $breakdown['fee_percent'];

                // Pastikan record Payment tercatat lunas agar Dashboard GMV, Komisi, & Hak Perawat selalu sinkron
                $payment = \App\Models\Payment::firstOrNew(['order_id' => $order->id]);
                if (!$payment->exists || !in_array($payment->payment_status, ['paid', 'settlement'])) {
                    $payment->fill([
                        'order_number' => $order->order_number,
                        'transaction_id' => $payment->transaction_id ?: ('PAY-' . $order->order_number . '-' . time()),
                        'gross_amount' => $totalAmount,
                        'total_amount' => $totalAmount,
                        'admin_fee' => $platformFee,
                        'nurse_earning' => $nurseEarnings,
                        'fee_percent' => $feePercent,
                        'payment_method' => $payment->payment_method ?: 'direct_payment',
                        'payment_type' => $payment->payment_type ?: 'direct',
                        'payment_status' => 'paid',
                        'status' => 'paid',
                        'escrow_status' => 'released',
                        'paid_at' => $payment->paid_at ?: now(),
                        'settlement_time' => $payment->settlement_time ?: now(),
                    ]);
                    $payment->save();
                } else {
                    $payment->escrow_status = 'released';
                    $payment->save();
                }

                $nurseId = $order->nurse_id ?? $user->id;
                $wallet = Wallet::where('user_id', $nurseId)->lockForUpdate()->first();
                if (!$wallet) {
                    $wallet = Wallet::create(['user_id' => $nurseId, 'balance' => 0]);
                    $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();
                }
                $nurseWallet = NurseWallet::getOrCreateForNurse($nurseId);

                $alreadyCredited = WalletTransaction::where('order_id', $order->id)
                    ->whereIn('type', ['income', 'order_income'])
                    ->where(function ($q) use ($wallet, $nurseWallet) {
                        $q->where('wallet_id', $wallet->id)
                          ->orWhere('nurse_wallet_id', $nurseWallet->id);
                    })
                    ->exists();

                if (!$alreadyCredited) {
                    // Update Dompet Universal & Dompet Khusus Perawat dengan nominal nurseEarnings yang tepat
                    $wallet->balance += (int) $nurseEarnings;
                    $wallet->save();

                    $nurseWallet->balance = $wallet->balance;
                    $nurseWallet->save();

                    $profile = NurseProfile::where('user_id', $nurseId)->first();
                    if ($profile) {
                        $profile->balance = $wallet->balance;
                        $profile->save();
                    }

                    // Catat amount = nurseEarnings (harus sama persis dengan penambahan saldo wallet agar ledger 100% rekonsiliasi)
                    WalletTransaction::create([
                        'wallet_id' => $wallet->id,
                        'nurse_wallet_id' => $nurseWallet->id,
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'type' => 'order_income',
                        'amount' => (int) $nurseEarnings,
                        'platform_fee' => (int) $platformFee,
                        'net_amount' => (int) $nurseEarnings,
                        'balance_after' => $wallet->balance,
                        'status' => 'completed',
                        'description' => "Pendapatan perawat (" . (100 - $feePercent) . "% + transport) pesanan #{$order->order_number}",
                    ]);

                    // Kreditkan juga ke dompet Admin jika belum tercatat untuk order ini
                    $adminUser = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();
                    if ($adminUser) {
                        $adminWallet = Wallet::where('user_id', $adminUser->id)->lockForUpdate()->first();
                        if (!$adminWallet) {
                            $adminWallet = Wallet::create(['user_id' => $adminUser->id, 'balance' => 0]);
                            $adminWallet = Wallet::where('id', $adminWallet->id)->lockForUpdate()->first();
                        }

                        $adminAlreadyCredited = WalletTransaction::where('order_id', $order->id)
                            ->where('wallet_id', $adminWallet->id)
                            ->whereIn('type', ['order_income', 'admin_fee'])
                            ->exists();

                        if (!$adminAlreadyCredited) {
                            $adminWallet->balance += (int) $platformFee;
                            $adminWallet->save();

                            WalletTransaction::create([
                                'wallet_id' => $adminWallet->id,
                                'order_id' => $order->id,
                                'payment_id' => $payment->id,
                                'type' => 'order_income',
                                'amount' => (int) $platformFee,
                                'platform_fee' => (int) $platformFee,
                                'net_amount' => (int) $platformFee,
                                'balance_after' => $adminWallet->balance,
                                'status' => 'completed',
                                'description' => "Komisi platform ({$feePercent}%) pesanan #{$order->order_number}",
                            ]);
                        }
                    }
                }

                /** @var User|null $patientUser */
                $patientUser = $order->patient;
                if ($patientUser) {
                    $patientUser->notify(new PatientOrderStatusNotification(
                        $order,
                        'selesai',
                        "E-Report Klinis & Tanda Vital (TTV) untuk pesanan #{$order->order_number} telah diterbitkan oleh perawat {$user->name}. Anda kini dapat melihat hasil pemeriksaan medis di Riwayat Layanan."
                    ));
                }

                AuditLog::log('nurse_ereport_submitted', $order, null, [
                    'order_id' => $order->id,
                    'e_report_id' => $eReport->id,
                    'net_amount' => $nurseEarnings,
                    'platform_fee' => $platformFee,
                ]);
            });

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'E-Report klinis berhasil disimpan. Pesanan dinyatakan selesai dan saldo pendapatan telah ditambahkan ke dompet Anda.',
                ]);
            }

            return back()->with('status', 'E-Report klinis berhasil disimpan. Pesanan dinyatakan selesai dan saldo pendapatan telah berhasil masuk ke dompet Anda.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memproses E-Report: ' . $e->getMessage())->withInput();
        }
    }
}

