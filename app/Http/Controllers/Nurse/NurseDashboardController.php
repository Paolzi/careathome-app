<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\NurseProfile;
use App\Models\NurseSchedule;
use App\Models\NurseWallet;
use App\Models\Order;
use App\Models\PayoutRequest;
use App\Models\ServiceCatalog;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NurseDashboardController extends Controller
{
    /**
     * Halaman Dashboard Utama Mitra Perawat.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->hasRole('perawat')) {
            abort(403, 'Akses terbatas untuk akun Mitra Perawat.');
        }

        $profile = NurseProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'verification_status' => 'draft',
                'is_online' => false,
                'balance' => 0,
            ]
        );

        $wallet = Wallet::getOrCreateForUser($user->id);
        $nurseWallet = NurseWallet::getOrCreateForNurse($user->id);

        // Pastikan saldo tersinkronisasi jika salah satu ada selisih
        if ($nurseWallet->balance === 0 && $wallet->balance > 0) {
            $nurseWallet->balance = $wallet->balance;
            $nurseWallet->save();
        } elseif ($wallet->balance === 0 && $nurseWallet->balance > 0) {
            $wallet->balance = $nurseWallet->balance;
            $wallet->save();
        }

        $services = ServiceCatalog::query()->where('is_active', true)->get();
        if ($profile->verification_status === 'verified' && $profile->services()->count() === 0 && $services->isNotEmpty()) {
            $profile->services()->sync($services->pluck('id')->toArray());
        }
        $selectedServiceIds = $profile->services()->pluck('service_catalogs.id')->toArray();

        $recentTransactions = WalletTransaction::where(function ($q) use ($wallet, $nurseWallet) {
                $q->where('wallet_id', $wallet->id)
                  ->orWhere('nurse_wallet_id', $nurseWallet->id);
            })
            ->latest()
            ->take(15)
            ->get();

        $payoutRequests = PayoutRequest::where('nurse_user_id', $user->id)
            ->latest()
            ->get();

        // Finansial Metrics Eksekutif
        $totalBalance = (int) $nurseWallet->balance;
        $pendingPayout = (int) PayoutRequest::where('nurse_user_id', $user->id)->where('status', 'pending')->sum('amount');
        $totalWithdrawn = (int) PayoutRequest::where('nurse_user_id', $user->id)->whereIn('status', ['transferred', 'approved'])->sum('amount');
        $totalEarnings = (int) WalletTransaction::where(function ($q) use ($wallet, $nurseWallet) {
                $q->where('wallet_id', $wallet->id)
                  ->orWhere('nurse_wallet_id', $nurseWallet->id);
            })
            ->whereIn('type', ['income', 'order_income'])
            ->sum('net_amount');

        if ($totalEarnings === 0 && $totalBalance > 0) {
            $totalEarnings = $totalBalance + $totalWithdrawn;
        }

        // Pesanan Penugasan Perawat (Aktif & Selesai)
        $assignedOrders = Order::with(['patient', 'serviceCatalog', 'orderServices', 'eReport.photos', 'review'])
            ->where('nurse_id', $user->id)
            ->latest()
            ->get();

        $ordersNeedingReport = $assignedOrders->filter(function ($ord) {
            return !$ord->eReport && in_array($ord->status, ['diterima', 'dalam_perjalanan', 'tiba', 'tindakan_berlangsung', 'selesai']);
        });

        $completedOrdersWithReport = $assignedOrders->filter(function ($ord) {
            return (bool) $ord->eReport;
        });

        $schedules = NurseSchedule::ensureDefaultSchedulesForNurse($user->id);
        $todayDayOfWeek = (int) now('Asia/Jakarta')->dayOfWeekIso;
        $todaySchedule = $schedules->firstWhere('day_of_week', $todayDayOfWeek);

        return view('pages.nurse.dashboard', [
            'user' => $user,
            'profile' => $profile,
            'wallet' => $wallet,
            'nurseWallet' => $nurseWallet,
            'services' => $services,
            'selectedServiceIds' => $selectedServiceIds,
            'recentTransactions' => $recentTransactions,
            'payoutRequests' => $payoutRequests,
            'totalBalance' => $totalBalance,
            'pendingPayout' => $pendingPayout,
            'totalWithdrawn' => $totalWithdrawn,
            'totalEarnings' => $totalEarnings,
            'assignedOrders' => $assignedOrders,
            'ordersNeedingReport' => $ordersNeedingReport,
            'completedOrdersWithReport' => $completedOrdersWithReport,
            'schedules' => $schedules,
            'todaySchedule' => $todaySchedule,
        ]);
    }

    /**
     * Simpan pengaturan jadwal operasional harian perawat (Senin - Minggu dalam WIB).
     * Mendukung penambahan multi-jam spesifik per hari menggunakan tombol (+).
     */
    public function updateSchedules(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'schedules' => ['required', 'array'],
            'schedules.*.day_of_week' => ['required', 'integer', 'between:1,7'],
            'schedules.*.is_active' => ['nullable'],
            'schedules.*.time_slots' => ['nullable'],
            'schedules.*.start_time' => ['nullable', 'string'],
            'schedules.*.end_time' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            foreach ($validated['schedules'] as $item) {
                $dayNum = (int) $item['day_of_week'];
                $dayName = NurseSchedule::DAYS[$dayNum] ?? 'Senin';
                $isActive = filter_var($item['is_active'] ?? false, FILTER_VALIDATE_BOOLEAN);

                $slots = NurseSchedule::normalizeTimeSlots($item['time_slots'] ?? []);
                if ($isActive && empty($slots)) {
                    // Jika tidak ada time_slots yang dikirim tetapi start_time ada, gunakan start_time
                    if (!empty($item['start_time'])) {
                        $slots = NurseSchedule::normalizeTimeSlots([substr(trim($item['start_time']), 0, 5)]);
                    } else {
                        $slots = ['08:00'];
                    }
                }

                if (empty($slots)) {
                    $isActive = false;
                }

                $firstSlot = $slots[0] ?? '08:00';
                $lastSlot = !empty($slots) ? $slots[count($slots) - 1] : '21:00';
                $lastMin = NurseSchedule::parseHourMinuteToMinutes($lastSlot) ?? (19 * 60);
                $endMin = min(23 * 60 + 59, $lastMin + NurseSchedule::SLOT_DURATION_MINUTES);
                $computedEnd = sprintf('%02d:%02d', intdiv($endMin, 60), $endMin % 60);

                NurseSchedule::updateOrCreate(
                    [
                        'nurse_id' => $user->id,
                        'day_of_week' => $dayNum,
                    ],
                    [
                        'day_name' => $dayName,
                        'start_time' => $firstSlot,
                        'end_time' => $computedEnd,
                        'time_slots' => $slots,
                        'is_active' => $isActive,
                    ]
                );
            }
        });

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Jadwal jam kerja harian (WIB) berhasil diperbarui.',
                'schedules' => NurseSchedule::ensureDefaultSchedulesForNurse($user->id),
            ]);
        }

        return back()->with('status', 'Jadwal jam kerja harian Anda (WIB) berhasil disimpan.');
    }

    /**
     * Toggle status online / offline perawat.
     * Validasi: Hanya perawat dengan status verifikasi 'verified' yang boleh ON.
     */
    public function toggleOnline(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isSuspended()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun Anda sedang disuspensi. Tidak dapat mengaktifkan status kerja.',
            ], 403);
        }

        $profile = NurseProfile::firstOrCreate(['user_id' => $user->id]);

        $request->validate([
            'is_online' => ['required', 'boolean'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $desiredStatus = (bool) $request->input('is_online');

        if ($desiredStatus) {
            if ($profile->isTemporarilySuspended()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akun Anda sedang dalam sanksi suspend 1 hari hingga ' . $profile->suspended_until->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB. Alasan: ' . ($profile->suspension_reason ?: 'Tidak hadir pada jadwal kunjungan.'),
                ], 403);
            }

            if ($profile->verification_status !== 'verified') {
                return response()->json([
                    'status' => 'error',
                    'message' => $profile->verification_status === 'rejected'
                        ? 'Legalitas STR/SIP Anda ditolak Admin. Silakan revisi dokumen di halaman Verifikasi terlebih dahulu.'
                        : 'Legalitas STR/SIP Anda masih menunggu verifikasi Admin (Status: ' . ucfirst($profile->verification_status) . ').',
                ], 403);
            }

            // Validasi & Update Koordinat GPS Perawat (dengan fallback otomatis Surabaya Selatan jika GPS diblokir)
            if ($request->filled('latitude') && $request->filled('longitude')) {
                $profile->latitude = (float) $request->input('latitude');
                $profile->longitude = (float) $request->input('longitude');
                $profile->location_updated_at = now();
            } elseif ($profile->latitude !== null && $profile->longitude !== null) {
                $profile->location_updated_at = now();
            } else {
                $profile->latitude = -7.3144;
                $profile->longitude = 112.7304;
                $profile->location_updated_at = now();
            }

            $profile->is_online = true;
        } else {
            $profile->is_online = false;
        }

        $profile->save();

        AuditLog::log('nurse_toggle_online', $profile, null, [
            'is_online' => $profile->is_online,
            'latitude' => $profile->latitude,
            'longitude' => $profile->longitude,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $profile->is_online ? 'Status kerja berhasil diaktifkan. Anda kini muncul di katalog pasien dalam radius 10 km.' : 'Status kerja dinonaktifkan (Offline).',
            'data' => [
                'is_online' => $profile->is_online,
                'location_updated_at' => $profile->location_updated_at?->toIso8601String(),
                'latitude' => $profile->latitude ? (float) $profile->latitude : null,
                'longitude' => $profile->longitude ? (float) $profile->longitude : null,
            ],
        ]);
    }

    /**
     * Endpoint update koordinat lokasi perawat (Heartbeat Geolocation).
     * Maksimal dipanggil tiap 30 detik dari frontend.
     */
    public function updateLocation(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $profile = NurseProfile::firstOrCreate(['user_id' => $user->id], ['verification_status' => 'draft']);

        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $lat = $validated['latitude'] ?? $profile->latitude ?? -7.3144;
        $lng = $validated['longitude'] ?? $profile->longitude ?? 112.7304;

        $profile->update([
            'latitude' => (float) $lat,
            'longitude' => (float) $lng,
            'location_updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Koordinat lokasi kerja berhasil disimpan dan diperbarui.',
            'data' => [
                'latitude' => (float) $profile->latitude,
                'longitude' => (float) $profile->longitude,
                'location_updated_at' => $profile->location_updated_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * Perbarui pilihan layanan medis yang disediakan perawat.
     */
    public function updateServices(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $profile = NurseProfile::firstOrCreate(['user_id' => $user->id]);

        $validated = $request->validate([
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['exists:service_catalogs,id'],
        ]);

        $profile->services()->sync($validated['service_ids'] ?? []);

        return back()->with('status', 'Daftar layanan yang Anda sediakan berhasil diperbarui.');
    }

    /**
     * Penarikan saldo langsung (Payout) oleh perawat cukup dengan menginputkan nominal penarikan.
     * Saldo aktif perawat langsung terpotong otomatis dan tercatat di riwayat transaksi & panel Admin.
     */
    public function requestPayout(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:10000'],
        ], [
            'amount.required' => 'Nominal penarikan saldo wajib diisi.',
            'amount.min' => 'Nominal penarikan saldo minimal Rp 10.000.',
        ]);

        $amount = (int) $validated['amount'];

        try {
            DB::transaction(function () use ($user, $request, $amount) {
                /** @var Wallet $wallet */
                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->firstOrFail();
                $nurseWallet = NurseWallet::getOrCreateForNurse($user->id);

                $activeBalance = max((int) $wallet->balance, (int) $nurseWallet->balance);

                if ($activeBalance < $amount) {
                    throw new \DomainException('Saldo aktif Anda (Rp ' . number_format($activeBalance, 0, ',', '.') . ') tidak mencukupi untuk penarikan sebesar Rp ' . number_format($amount, 0, ',', '.') . '.');
                }

                $newBalance = max(0, $activeBalance - $amount);

                // Potong langsung saldo aktif perawat
                $wallet->balance = $newBalance;
                $wallet->save();

                $nurseWallet->balance = $newBalance;
                $nurseWallet->save();

                $profile = NurseProfile::where('user_id', $user->id)->first();
                if ($profile) {
                    $profile->balance = $newBalance;
                    $profile->save();
                }

                $nowWibStr = now('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';

                // Catat langsung sebagai penarikan berhasil (transferred)
                $payout = PayoutRequest::create([
                    'nurse_user_id' => $user->id,
                    'amount' => $amount,
                    'bank_name' => $request->input('bank_name') ?: 'Penarikan Saldo Langsung',
                    'account_number' => $request->input('account_number') ?: '-',
                    'account_holder' => $request->input('account_holder') ?: $user->name,
                    'status' => 'transferred',
                    'processed_at' => now('Asia/Jakarta'),
                    'reference_number' => 'WD-' . now('Asia/Jakarta')->format('YmdHis') . '-' . $user->id,
                ]);

                // Catat transaksi wallet_transactions dengan status completed
                WalletTransaction::create([
                    'wallet_id' => $wallet->id,
                    'nurse_wallet_id' => $nurseWallet->id,
                    'type' => 'withdrawal',
                    'amount' => -$amount,
                    'net_amount' => $amount,
                    'status' => 'completed',
                    'balance_after' => $newBalance,
                    'payout_request_id' => $payout->id,
                    'description' => 'Penarikan saldo langsung sebesar Rp ' . number_format($amount, 0, ',', '.') . " ({$nowWibStr})",
                ]);

                AuditLog::log('nurse_payout_withdrawn', $payout, null, [
                    'amount' => $amount,
                    'balance_after' => $newBalance,
                    'withdrawn_at_wib' => $nowWibStr,
                ]);
            });

            try {
                $timeStr = now('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';
                $user->notify(new \App\Notifications\SystemActivityNotification(
                    'payout_withdrawn',
                    'Penarikan Saldo Berhasil',
                    'Penarikan saldo sebesar Rp ' . number_format($amount, 0, ',', '.') . " telah dicatat ({$timeStr})."
                ));
                foreach (User::role('admin')->get() as $adminUser) {
                    $adminUser->notify(new \App\Notifications\SystemActivityNotification(
                        'nurse_payout_withdrawn',
                        'Aktivitas Penarikan Dana Perawat',
                        "Perawat {$user->name} menarik saldo sebesar Rp " . number_format($amount, 0, ',', '.') . '.'
                    ));
                }
            } catch (\Throwable $e) {
                report($e);
            }

            return back()->with('status', 'Penarikan saldo sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil diproses! Saldo aktif Anda telah terpotong otomatis.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        } catch (\Throwable $e) {
            return back()->with('error', 'Terjadi kesalahan sistem saat memproses penarikan: ' . $e->getMessage())->withInput();
        }
    }
}
