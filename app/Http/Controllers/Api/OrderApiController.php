<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NurseSchedule;
use App\Models\Order;
use App\Models\ServiceCatalog;
use App\Services\OsrmRoutingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class OrderApiController extends Controller
{
    /**
     * Hitung rincian biaya pemesanan (Price Breakdown Engine).
     * Endpoint: POST /api/v1/orders/calculate-price
     */
    public function calculatePrice(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'service_catalog_id' => ['nullable', 'exists:service_catalogs,id'],
            'service_catalog_ids' => ['nullable', 'array', 'min:1'],
            'service_catalog_ids.*' => ['integer', 'exists:service_catalogs,id'],
            'parent_order_id' => ['nullable', 'integer', 'exists:orders,id'],
            'scheduled_date' => ['nullable', 'date'],
            'distance_km' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'nurse_id' => ['nullable', 'exists:users,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Parameter tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $serviceIds = collect($request->input('service_catalog_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        if ($serviceIds->isEmpty() && $request->filled('service_catalog_id')) {
            $serviceIds = collect([(int) $request->input('service_catalog_id')]);
        }

        if ($serviceIds->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Minimal satu layanan medis harus dipilih.',
            ], 422);
        }

        $services = ServiceCatalog::whereIn('id', $serviceIds)->get();
        $primaryService = $services->firstOrFail();
        $totalBasePrice = (float) $services->sum('price');
        $distanceKm = (float) $request->input('distance_km', 2.5);

        if ($request->filled('nurse_id') && $request->filled('latitude') && $request->filled('longitude')) {
            $nurseUser = \App\Models\User::find($request->input('nurse_id'));
            $profile = $nurseUser?->nurseProfile;
            if ($profile) {
                $distanceKm = $profile->distanceTo(
                    (float) $request->input('latitude'),
                    (float) $request->input('longitude')
                );
            }
        }

        // Gratis transport jika pesanan lanjutan di hari yang sama dengan perawat yang sedang bertugas
        $waiveTransport = false;
        if ($request->filled('parent_order_id')) {
            $parentOrder = Order::find($request->input('parent_order_id'));
            $targetDate = $request->input('scheduled_date', Carbon::now('Asia/Jakarta')->toDateString());
            if (
                $parentOrder
                && in_array($parentOrder->status, ['diterima', 'dalam_perjalanan', 'tiba', 'tindakan_berlangsung'], true)
                && (!$request->filled('nurse_id') || (int) $parentOrder->nurse_id === (int) $request->input('nurse_id'))
                && $parentOrder->scheduled_date
                && $parentOrder->scheduled_date->toDateString() === $targetDate
            ) {
                $waiveTransport = true;
            }
        }

        $breakdown = Order::calculatePriceBreakdown($totalBasePrice, $distanceKm, $waiveTransport);

        return response()->json([
            'status' => 'success',
            'message' => 'Kalkulasi rincian biaya berhasil dihitung.',
            'data' => array_merge($breakdown, [
                'waive_transport' => $waiveTransport,
                'services_count' => $services->count(),
                'services' => $services->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                    'price' => (int) $s->price,
                    'estimated_duration' => $s->estimated_duration,
                ])->values(),
                'service' => [
                    'id' => $primaryService->id,
                    'name' => $primaryService->name,
                    'category' => $primaryService->category,
                    'estimated_duration' => $primaryService->estimated_duration,
                ],
            ]),
        ]);
    }

    /**
     * Simpan pembuatan pesanan baru (Order Booking: "Pesan Sekarang" maupun "Pesan Untuk Nanti").
     * Endpoint: POST /api/v1/orders
     */
    public function store(Request $request): JsonResponse
    {
        $nowWib = Carbon::now('Asia/Jakarta');
        $bookingType = $request->input('booking_type', 'scheduled');
        if (! in_array($bookingType, ['now', 'scheduled'], true)) {
            $bookingType = 'scheduled';
        }

        // Jika "Pesan Sekarang", otomatis gunakan tanggal & jam saat ini (WIB)
        if ($bookingType === 'now') {
            $request->merge([
                'scheduled_date' => $nowWib->toDateString(),
                'scheduled_time' => $nowWib->format('H:i') . ' WIB (Pesan Sekarang)',
            ]);
        }

        $validator = Validator::make($request->all(), [
            'service_catalog_id' => ['nullable', 'exists:service_catalogs,id'],
            'service_catalog_ids' => ['nullable', 'array', 'min:1'],
            'service_catalog_ids.*' => ['integer', 'exists:service_catalogs,id'],
            'parent_order_id' => ['nullable', 'integer', 'exists:orders,id'],
            'nurse_id' => ['nullable', 'exists:users,id'],
            'booking_type' => ['nullable', 'in:now,scheduled'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:' . $nowWib->toDateString()],
            'scheduled_time' => ['required', 'string', 'max:50'],
            'patient_name' => ['required', 'string', 'max:150'],
            'patient_phone' => ['required', 'string', 'min:9', 'max:25'],
            'address' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'distance_km' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'clinical_notes' => ['nullable', 'string', 'max:2000'],
            'medical_photo' => ['nullable', 'file', 'image', 'max:5120'],
        ], [
            'service_catalog_id.exists' => 'Layanan medis yang dipilih tidak ditemukan.',
            'scheduled_date.required' => 'Tanggal kunjungan wajib diisi.',
            'scheduled_date.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lampau.',
            'scheduled_time.required' => 'Waktu/jam kunjungan (WIB) wajib dipilih.',
            'patient_name.required' => 'Nama lengkap pasien wajib diisi.',
            'patient_phone.required' => 'Nomor kontak/WhatsApp pasien wajib diisi.',
            'address.required' => 'Alamat lengkap lokasi tindakan wajib diisi.',
            'medical_photo.image' => 'Berkas foto kondisi medis harus berupa file gambar (JPG/PNG).',
            'medical_photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi formulir pemesanan gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $serviceIds = collect($validated['service_catalog_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        if ($serviceIds->isEmpty() && !empty($validated['service_catalog_id'])) {
            $serviceIds = collect([(int) $validated['service_catalog_id']]);
        }

        if ($serviceIds->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Minimal satu layanan medis wajib dipilih.',
            ], 422);
        }

        $selectedServices = ServiceCatalog::whereIn('id', $serviceIds)->get();
        $service = $selectedServices->firstOrFail();
        $totalBasePrice = (float) $selectedServices->sum('price');
        $serviceSummaryLabel = $selectedServices->count() > 1
            ? ($service->name . ' (+' . ($selectedServices->count() - 1) . ' tindakan lainnya)')
            : $service->name;

        $parentOrder = !empty($validated['parent_order_id'])
            ? Order::find((int) $validated['parent_order_id'])
            : null;

        $photoPath = null;
        if ($request->hasFile('medical_photo')) {
            $photoPath = $request->file('medical_photo')->store('medical_photos', 'public');
        }

        $userId = Auth::id() ?? $request->input('patient_id');
        if (! $userId && $request->filled('patient_name')) {
            $patientByName = \App\Models\User::role('pasien')->where('name', $request->input('patient_name'))->first();
            $userId = $patientByName?->id;
        }
        if (! $userId) {
            $defaultPatient = \App\Models\User::role('pasien')->first() ?? \App\Models\User::first();
            $userId = $defaultPatient?->id ?? 1;
        }

        $distanceKm = (float) ($validated['distance_km'] ?? 2.5);
        $selectedNurseId = $validated['nurse_id'] ?? null;

        // Jika pasien belum memilih perawat spesifik, cari perawat verified yang jadwalnya tersedia pada waktu tersebut
        if (! $selectedNurseId) {
            $verifiedNurses = \App\Models\User::role('perawat')
                ->whereHas('nurseProfile', function ($q) {
                    $q->where('verification_status', 'verified');
                })
                ->where('status', '!=', 'suspended')
                ->get();

            foreach ($verifiedNurses as $candidate) {
                $avail = NurseSchedule::checkAvailability(
                    $candidate->id,
                    $bookingType,
                    $validated['scheduled_date'],
                    $validated['scheduled_time']
                );
                if ($avail['available']) {
                    $selectedNurseId = $candidate->id;
                    break;
                }
            }
        }

        // Validasi jadwal & hitung jarak jalan raya sebenarnya (OSRM) tanpa batasan radius 10 km
        if ($selectedNurseId) {
            $nurse = \App\Models\User::find($selectedNurseId);
            $profile = $nurse?->nurseProfile;

            if (! $profile || $profile->verification_status !== 'verified' || $nurse->isSuspended()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Perawat yang dipilih belum terverifikasi atau sedang dinonaktifkan.',
                ], 422);
            }

            if ($profile->isTemporarilySuspended()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Perawat yang dipilih sedang dalam masa sanksi suspend hingga ' . $profile->suspended_until->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB.',
                ], 422);
            }

            // Jika pesanan lanjutan dengan tipe 'now', gunakan validasi khusus Pesan Lanjutan (abaikan bentrok order induk sendiri, tapi tetap blokir jika ada pasien lain di jam ini/selanjutnya)
            if ($parentOrder && $bookingType === 'now') {
                $followUpNowAvail = NurseSchedule::checkFollowUpNowAvailability((int) $selectedNurseId, $parentOrder);
                if (! $followUpNowAvail['available']) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $followUpNowAvail['reason'],
                    ], 409);
                }
            } else {
                $avail = NurseSchedule::checkAvailability(
                    (int) $selectedNurseId,
                    $bookingType,
                    $validated['scheduled_date'],
                    $validated['scheduled_time']
                );

                if (! $avail['available']) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Perawat ' . ($nurse->name ?? '') . ' tidak tersedia pada waktu tersebut (' . $avail['reason'] . '). Silakan pilih jam lain atau perawat lain.',
                    ], 422);
                }
            }

            if (isset($validated['distance_km']) && (float) $validated['distance_km'] > 0) {
                $distanceKm = round((float) $validated['distance_km'], 1);
            } elseif (isset($validated['latitude']) && isset($validated['longitude'])) {
                $patientLat = (float) $validated['latitude'];
                $patientLng = (float) $validated['longitude'];
                $nLat = $profile->latitude !== null ? (float) $profile->latitude : -7.3144;
                $nLng = $profile->longitude !== null ? (float) $profile->longitude : 112.7304;
                $distanceKm = OsrmRoutingService::getDrivingDistanceKm($nLat, $nLng, $patientLat, $patientLng);
            }
        }

        $distanceKm = max(0.1, round((float) $distanceKm, 1));

        // Gratis transport jika pesanan lanjutan dijadwalkan di hari yang sama dengan perawat yang sedang di lokasi pasien
        $waiveTransport = false;
        if (
            $parentOrder
            && in_array($parentOrder->status, ['diterima', 'dalam_perjalanan', 'tiba', 'tindakan_berlangsung'], true)
            && $selectedNurseId
            && (int) $parentOrder->nurse_id === (int) $selectedNurseId
            && $parentOrder->scheduled_date
            && $parentOrder->scheduled_date->toDateString() === $validated['scheduled_date']
        ) {
            $waiveTransport = true;
        }

        $breakdown = Order::calculatePriceBreakdown($totalBasePrice, $distanceKm, $waiveTransport);

        $estimatedTravelMinutes = $waiveTransport ? 0 : max(3, (int) ceil(($distanceKm / 30.0) * 60.0));
        if (!$waiveTransport && $selectedNurseId && isset($validated['latitude']) && isset($validated['longitude'])) {
            $nurseProfile = \App\Models\NurseProfile::where('user_id', $selectedNurseId)->first();
            if ($nurseProfile && $nurseProfile->latitude !== null && $nurseProfile->longitude !== null) {
                $routeMeta = OsrmRoutingService::getDrivingRoute(
                    (float) $nurseProfile->latitude,
                    (float) $nurseProfile->longitude,
                    (float) $validated['latitude'],
                    (float) $validated['longitude']
                );
                if (!empty($routeMeta['duration_minutes'])) {
                    $estimatedTravelMinutes = (int) $routeMeta['duration_minutes'];
                }
            }
        }

        $scheduledTimeDisplay = $validated['scheduled_time'];
        if (! str_contains(strtoupper($scheduledTimeDisplay), 'WIB')) {
            $scheduledTimeDisplay .= ' WIB';
        }

        $estimatedArrivalAt = $bookingType === 'now'
            ? $nowWib->copy()->addMinutes($estimatedTravelMinutes)
            : \Carbon\Carbon::createFromFormat(
                'Y-m-d H:i',
                $validated['scheduled_date'] . ' ' . \App\Models\NurseSchedule::extractStartTime($scheduledTimeDisplay, $nowWib),
                'Asia/Jakarta'
            );

        // First-Come, First-Served Atomic Lock: cegah 2 pasien memesan slot jam yang sama secara bersamaan
        try {
            $order = \Illuminate\Support\Facades\DB::transaction(function () use (
                $selectedNurseId,
                $bookingType,
                $validated,
                $userId,
                $service,
                $selectedServices,
                $parentOrder,
                $scheduledTimeDisplay,
                $breakdown,
                $estimatedTravelMinutes,
                $estimatedArrivalAt,
                $photoPath
            ) {
                if ($selectedNurseId) {
                    // Kunci baris NurseProfile untuk serialisasi pengecekan jadwal perawat ini (anti race condition)
                    \App\Models\NurseProfile::where('user_id', $selectedNurseId)->lockForUpdate()->first();

                    if ($parentOrder && $bookingType === 'now') {
                        $lockedParent = Order::where('id', $parentOrder->id)->lockForUpdate()->first();
                        $recheck = $lockedParent
                            ? NurseSchedule::checkFollowUpNowAvailability((int) $selectedNurseId, $lockedParent)
                            : ['available' => false, 'reason' => 'Pesanan induk tidak ditemukan.'];
                    } else {
                        $recheck = NurseSchedule::checkAvailability(
                            (int) $selectedNurseId,
                            $bookingType,
                            $validated['scheduled_date'],
                            $validated['scheduled_time']
                        );
                    }

                    if (!$recheck['available']) {
                        throw new \DomainException('Slot jam ini baru saja dipesan pasien lain atau tidak tersedia (' . $recheck['reason'] . '). Silakan pilih slot jam kosong berikutnya.');
                    }
                }

                $createdOrder = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'booking_type' => $bookingType,
                    'patient_id' => $userId,
                    'service_catalog_id' => $service->id,
                    'nurse_id' => $selectedNurseId,
                    'parent_order_id' => $parentOrder?->id,
                    'scheduled_date' => $validated['scheduled_date'],
                    'scheduled_time' => $scheduledTimeDisplay,
                    'patient_name' => $validated['patient_name'],
                    'patient_phone' => $validated['patient_phone'],
                    'address' => $validated['address'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'patient_latitude' => $validated['latitude'] ?? null,
                    'patient_longitude' => $validated['longitude'] ?? null,
                    'distance_km' => $breakdown['distance_km'],
                    'estimated_travel_minutes' => $estimatedTravelMinutes,
                    'estimated_arrival_at' => $estimatedArrivalAt,
                    'clinical_notes' => $validated['clinical_notes'] ?? null,
                    'medical_photo_path' => $photoPath,
                    'base_price' => $breakdown['base_price'],
                    'transport_fee' => $breakdown['transport_fee'],
                    'platform_fee' => $breakdown['platform_fee'],
                    'total_amount' => $breakdown['total_amount'],
                    'commission_amount' => $breakdown['commission_amount'],
                    'nurse_earnings' => $breakdown['nurse_earnings'],
                    'status' => $selectedNurseId ? 'diterima' : 'menunggu_konfirmasi',
                    'payment_status' => 'unpaid',
                ]);

                // Simpan seluruh daftar tindakan yang dipilih ke tabel order_services
                foreach ($selectedServices as $svcItem) {
                    \App\Models\OrderService::create([
                        'order_id' => $createdOrder->id,
                        'service_catalog_id' => $svcItem->id,
                        'service_name' => $svcItem->name,
                        'price' => (int) $svcItem->price,
                        'estimated_duration_minutes' => (int) ($svcItem->estimated_duration_minutes ?? 60),
                    ]);
                }

                return $createdOrder;
            });
        } catch (\DomainException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 409);
        }

        // Kirim notifikasi ke Perawat & Pasien
        try {
            if ($order->nurse_id && ($nurseUser = \App\Models\User::find($order->nurse_id))) {
                $prefixTitle = $parentOrder ? 'Order Lanjutan Masuk #' : 'Order Baru Masuk #';
                $nurseUser->notify(new \App\Notifications\SystemActivityNotification(
                    'order_received',
                    $prefixTitle . $order->order_number,
                    "Pesanan {$serviceSummaryLabel} dari pasien {$order->patient_name} pada {$order->scheduled_date->format('d M Y')} ({$order->scheduled_time}) otomatis masuk ke jadwal Anda.",
                    ['order_id' => $order->id, 'order_number' => $order->order_number, 'status' => $order->status]
                ));
            }
            if ($order->patient_id && ($patientUser = \App\Models\User::find($order->patient_id))) {
                $nurseName = $order->nurse?->name ?? 'Mitra Perawat';
                $patientUser->notify(new \App\Notifications\PatientOrderStatusNotification(
                    $order,
                    'diterima',
                    "Pesanan #{$order->order_number} ({$serviceSummaryLabel}) berhasil dibuat dan otomatis diterima oleh {$nurseName}. Silakan lakukan pembayaran Escrow."
                ));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'status' => 'success',
            'message' => $parentOrder
                ? 'Pesanan perawatan lanjutan berhasil dibuat.'
                : 'Pesanan layanan medis homecare berhasil dibuat.',
            'data' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'parent_order_id' => $order->parent_order_id,
                'booking_type' => $order->booking_type,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'scheduled_date' => $order->scheduled_date->format('Y-m-d'),
                'scheduled_time' => $order->scheduled_time,
                'patient_name' => $order->patient_name,
                'patient_phone' => $order->patient_phone,
                'address' => $order->address,
                'distance_km' => $order->distance_km,
                'waive_transport' => $waiveTransport,
                'services_count' => $selectedServices->count(),
                'service_summary' => $serviceSummaryLabel,
                'price_breakdown' => $breakdown,
                'created_at' => $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
            ],
        ], 201);
    }

    /**
     * Tampilkan detail pesanan berdasarkan Order Number atau ID.
     */
    public function show(string $orderNumberOrId): JsonResponse
    {
        $order = Order::with(['serviceCatalog', 'patient', 'nurse'])
            ->where('order_number', $orderNumberOrId)
            ->orWhere('id', $orderNumberOrId)
            ->first();

        if (! $order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'booking_type' => $order->booking_type ?? 'scheduled',
                'status' => $order->status,
                'status_label' => $order->status_label,
                'payment_status' => $order->payment_status,
                'service' => [
                    'id' => $order->serviceCatalog->id ?? null,
                    'name' => $order->serviceCatalog->name ?? 'Layanan Medis',
                    'category' => $order->serviceCatalog->category ?? '-',
                    'image_emoji' => $order->serviceCatalog->image_emoji ?? '🩺',
                ],
                'patient' => [
                    'name' => $order->patient_name,
                    'phone' => $order->patient_phone,
                    'address' => $order->address,
                    'latitude' => $order->latitude,
                    'longitude' => $order->longitude,
                ],
                'schedule' => [
                    'date' => $order->scheduled_date->format('d M Y'),
                    'time' => $order->scheduled_time,
                ],
                'clinical_notes' => $order->clinical_notes,
                'medical_photo_url' => $order->medical_photo_path ? Storage::url($order->medical_photo_path) : null,
                'financials' => [
                    'base_price' => $order->base_price,
                    'transport_fee' => $order->transport_fee,
                    'platform_fee' => $order->platform_fee,
                    'total_amount' => $order->total_amount,
                    'formatted_base_price' => 'Rp ' . number_format($order->base_price, 0, ',', '.'),
                    'formatted_transport_fee' => 'Rp ' . number_format($order->transport_fee, 0, ',', '.'),
                    'formatted_platform_fee' => 'Rp ' . number_format($order->platform_fee, 0, ',', '.'),
                    'formatted_total_amount' => 'Rp ' . number_format($order->total_amount, 0, ',', '.'),
                ],
                'created_at' => $order->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB',
            ],
        ]);
    }

    /**
     * Endpoint Live Tracking Real-Time (Polling posisi GPS perawat, rute OSRM & status pesanan).
     */
    public function tracking(string $orderNumberOrId): JsonResponse
    {
        $order = Order::with(['nurse.nurseProfile', 'serviceCatalog'])
            ->where('order_number', $orderNumberOrId)
            ->orWhere('id', $orderNumberOrId)
            ->first();

        if (! $order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        $patientLat = (float) ($order->latitude ?: $order->patient_latitude ?: -7.3144);
        $patientLng = (float) ($order->longitude ?: $order->patient_longitude ?: 112.7304);

        $nurseProfile = $order->nurse?->nurseProfile;
        $nurseLat = $nurseProfile && $nurseProfile->latitude !== null
            ? (float) $nurseProfile->latitude
            : -7.3144;
        $nurseLng = $nurseProfile && $nurseProfile->longitude !== null
            ? (float) $nurseProfile->longitude
            : 112.7304;

        $savedDistanceKm = (float) ($order->distance_km ?: 0);

        // Jika koordinat perawat dan pasien sama persis (atau jarak katalog 0.1 km),
        // gunakan offset visual sangat kecil (~70 meter = 0.1 km) agar pin tidak bertumpuk
        // namun jarak tetap akurat 0.1 km sesuai katalog!
        if ((abs($nurseLat - $patientLat) < 0.0005 && abs($nurseLng - $patientLng) < 0.0005) || ($savedDistanceKm > 0 && $savedDistanceKm <= 0.2)) {
            $nurseLat = $patientLat - 0.0006;
            $nurseLng = $patientLng + 0.0005;
        }

        $routeData = OsrmRoutingService::getDrivingRoute($nurseLat, $nurseLng, $patientLat, $patientLng, true);
        $authoritativeDistanceKm = $savedDistanceKm > 0
            ? round($savedDistanceKm, 1)
            : round((float) $routeData['distance_km'], 1);
        $authoritativeDurationMin = max(1, (int) ceil($authoritativeDistanceKm * 3));

        return response()->json([
            'status' => 'success',
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'payment_status' => $order->payment_status,
                'nurse' => [
                    'id' => $order->nurse?->id,
                    'name' => $order->nurse?->name ?? 'Mitra Perawat',
                    'latitude' => round($nurseLat, 6),
                    'longitude' => round($nurseLng, 6),
                    'location_updated_at' => $nurseProfile?->location_updated_at
                        ? $nurseProfile->location_updated_at->timezone('Asia/Jakarta')->format('H:i:s') . ' WIB'
                        : now('Asia/Jakarta')->format('H:i:s') . ' WIB',
                ],
                'patient' => [
                    'name' => $order->patient_name,
                    'latitude' => round($patientLat, 6),
                    'longitude' => round($patientLng, 6),
                    'address' => $order->address,
                ],
                'routing' => [
                    'distance_km' => $authoritativeDistanceKm,
                    'duration_minutes' => $authoritativeDurationMin,
                    'estimated_arrival_wib' => $order->getArrivalEstimateSummary()['eta_time_wib'],
                    'eta_headline' => $order->getArrivalEstimateSummary()['headline'],
                    'geometry' => $routeData['geometry'],
                    'source' => $routeData['source'],
                ],
                'server_time_wib' => now('Asia/Jakarta')->format('H:i:s') . ' WIB',
            ],
        ]);
    }

    /**
     * Daftar pesanan milik pasien.
     */
    public function index(Request $request): JsonResponse
    {
        $userId = Auth::id() ?? $request->query('patient_id');
        $query = Order::with('serviceCatalog')->latest();

        if ($userId) {
            $query->where('patient_id', $userId);
        }

        $orders = $query->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $orders,
        ]);
    }

    /**
     * Pembatalan Pesanan & Refund API.
     */
    public function cancel(Request $request, string $orderNumberOrId, \App\Services\MidtransPaymentService $paymentService): JsonResponse
    {
        $order = Order::where('order_number', $orderNumberOrId)
            ->orWhere('id', $orderNumberOrId)
            ->first();

        if (! $order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        if (! $order->isCancellable()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan tidak dapat dibatalkan karena tindakan telah selesai atau dibatalkan sebelumnya.',
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Alasan pembatalan wajib diisi.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $reason = $request->input('reason');
        if ($request->filled('notes')) {
            $reason .= ' - ' . $request->input('notes');
        }

        $refundAmount = 0.0;
        if ($order->payment_status === 'paid') {
            $refundRes = $paymentService->processEscrowRefund($order, $reason);
            $refundAmount = (float) $refundRes['refund_amount'];
        } else {
            $order->refund_status = 'none';
        }

        $order->status = 'dibatalkan';
        $order->cancellation_reason = $reason;
        $order->cancelled_at = now('Asia/Jakarta');
        $order->save();

        try {
            if ($order->nurse_id && ($nurseUser = \App\Models\User::find($order->nurse_id))) {
                $nurseUser->notify(new \App\Notifications\SystemActivityNotification(
                    'order_cancelled',
                    'Pesanan Dibatalkan #' . $order->order_number,
                    "Pasien {$order->patient_name} membatalkan pesanan #{$order->order_number}. Alasan: {$reason}",
                    ['order_id' => $order->id, 'order_number' => $order->order_number, 'status' => 'dibatalkan']
                ));
            }
            if ($order->patient_id && ($patientUser = \App\Models\User::find($order->patient_id))) {
                $patientUser->notify(new \App\Notifications\PatientOrderStatusNotification(
                    $order,
                    'dibatalkan',
                    "Pesanan #{$order->order_number} telah dibatalkan." . ($refundAmount > 0 ? ' Pengembalian dana 100% sebesar Rp ' . number_format($refundAmount, 0, ',', '.') . ' telah diproses.' : '')
                ));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'status' => 'success',
            'message' => $refundAmount > 0
                ? 'Pesanan berhasil dibatalkan. Pengembalian dana 100% senilai Rp ' . number_format($refundAmount, 0, ',', '.') . ' telah diproses.'
                : 'Pesanan berhasil dibatalkan.',
            'data' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'refund_status' => $order->refund_status,
                'refund_amount' => $order->refund_amount,
                'refunded_at' => $order->refunded_at?->toIso8601String(),
                'cancelled_at' => $order->cancelled_at?->toIso8601String(),
            ],
        ]);
    }
}
