<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head> <meta charset="utf-8"> <meta name="viewport" content="width=device-width, initial-scale=1"> <title>Katalog Layanan Medis Homecare - CareAtHome</title> <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- Scripts & Styles --> @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet CSS & JS for Interactive Map --> <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" /> <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script> <!-- Alpine.js Framework --> <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script> <style> [x-cloak] { display: none !important; }
        .leaflet-container { font-family: inherit; }
    </style>
</head>
<body class="bg-[#F9F4EA] text-[#46571A] font-sans antialiased min-h-screen flex flex-col"
    x-data="patientCatalogApp()"
    x-init="initData()"> <!-- 1. TOP NAVBAR --> <x-careathome-navbar /> <!-- 2. MAIN CONTENT WRAPPER --> <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full space-y-8"> <!-- Breadcrumb & Header Hero --> <div class="space-y-4"> <nav class="flex items-center gap-2 text-xs text-[#78956A]"> <a href="{{ route('dashboard') }}" class="hover:text-[#78956A]">Dashboard</a> <span>/</span> <span class="text-[#46571A] font-semibold">Katalog Layanan Medis</span> </nav> <div class="bg-[#78956A] rounded-3xl p-6 sm:p-8 text-[#F9F4EA] shadow-xl relative overflow-hidden"> <!-- Background Glow decorative elements --> <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-[#FF9ABC] rounded-full blur-3xl pointer-events-none"></div> <div class="absolute top-0 right-1/4 w-40 h-40 bg-[#D1EB8F]/10 rounded-full blur-2xl pointer-events-none"></div> <div class="relative z-10 max-w-3xl space-y-4"> <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FF9ABC] text-[#D1EB8F] text-xs font-semibold border border-[#78956A]"> <svg class="w-3.5 h-3.5 text-[#D1EB8F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /> </svg> Nakes Berlisensi STR & SIP Aktif Kemenkes RI
                    </div> <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white"> Katalog Asuhan Keperawatan Rumah
                    </h1> <p class="text-sm sm:text-base text-[#F9F4EA]/90 leading-relaxed"> Pilih tindakan medis terstandar untuk pemulihan mandiri di rumah. Seluruh tarif berpedoman pada plafon resmi dengan jaminan keamanan pembayaran <em>Escrow System</em>.
                    </p> <!-- Feature Badges --> <div class="pt-2 flex flex-wrap gap-2.5 text-xs text-[#F9F4EA]"> <div class="bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-xl border border-white/10 flex items-center gap-1.5"> <span class="text-[#D1EB8F]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></span> Transparansi Tarif Tanpa Mark-up
                        </div> <div class="bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-xl border border-white/10 flex items-center gap-1.5"> <span class="text-[#D1EB8F]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></span> E-Report Rekam Medis Digital
                        </div> <div class="bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-xl border border-white/10 flex items-center gap-1.5"> <span class="text-[#D1EB8F]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></span> Jangkauan Bebas Radius &amp; Rute Jalan Akurat (OSRM)
                        </div> <div class="bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-xl border border-white/10 flex items-center gap-1.5"> <span class="text-[#D1EB8F]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></span> Waktu Real-Time: <strong x-text="currentWibClock">{{ now('Asia/Jakarta')->format('H:i') }} WIB</strong> </div> </div> </div> </div> </div> <!-- 2.5 SECTION MITRA PERAWAT TERVERIFIKASI & PENJADWALAN (WIB) --> <div class="bg-white rounded-3xl border border-[#78956A]/50 p-6 sm:p-7 shadow-sm space-y-5"> <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-[#78956A]/50 pb-4"> <div class="space-y-1"> <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#D1EB8F]/45 text-[#46571A] text-[11px] font-bold border border-[#78956A]/50"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg></span> <span>Penjadwalan Fleksibel Tanpa Batas Radius • Zona Waktu WIB</span> </div> <h2 class="text-lg font-bold text-[#46571A] tracking-tight">Mitra Perawat Terverifikasi &amp; Ketersediaan Jadwal</h2> <p class="text-xs text-[#78956A]"> Pilih mode <strong>Pesan Sekarang</strong> atau <strong>Pesan Untuk Nanti</strong>. Seluruh perawat terverifikasi dapat dipilih dari jarak manapun dengan estimasi jarak rute jalan raya sebenarnya.
                    </p> </div> <div class="flex flex-wrap items-center gap-2"> <button id="btn-detect-gps" type="button" @click="requestBrowserLocation()"
                        :disabled="loadingNurses"
                        class="px-4 py-2.5 rounded-xl bg-[#FF9ABC] hover:bg-[#78956A] text-[#46571A] text-xs font-bold shadow-xs transition flex items-center gap-2 cursor-pointer"> <span x-show="loadingNurses" class="animate-spin text-sm"><svg class="w-4 h-4 inline-block shrink-0 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span> <svg x-show="!loadingNurses" class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg> <span>Gunakan Lokasi Asli Saya (GPS)</span> </button> <button type="button" @click="openPatientMapPicker()"
                        class="px-3.5 py-2.5 rounded-xl bg-[#D1EB8F] hover:bg-[#78956A] text-[#46571A] hover:text-[#F9F4EA] border border-[#78956A] text-xs font-bold shadow-xs transition flex items-center gap-1.5 cursor-pointer"> <svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" /></svg> <span>Tentukan Titik Rumah di Peta</span> </button> <!-- Manual Location Dropdown Fallback --> <div class="relative" x-data="{ locDropdown: false }"> <button id="btn-manual-location" type="button" @click="locDropdown = !locDropdown"
                            class="px-3 py-2.5 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-[#46571A] text-xs font-semibold shadow-xs transition flex items-center gap-1.5 cursor-pointer"
                            title="Pilih koordinat acuan manual"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg></span> <span id="selected-location-label">Pilih Manual</span> <svg class="w-3.5 h-3.5 text-[#78956A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg> </button> <div x-show="locDropdown" @click.away="locDropdown = false" x-cloak
                            class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-[#78956A]/50 p-2.5 z-50 text-xs space-y-1.5"> <p class="font-bold text-[#46571A] px-1 text-[11px] uppercase tracking-wider text-[#78956A]">PILIH TITIK ACUAN:</p> <button type="button"
                                data-lat="-7.3144" data-lng="112.7304" data-label="Surabaya Selatan"
                                @click="selectPresetLocation($el); locDropdown = false"
                                class="btn-location-preset w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-[#D1EB8F]/45 hover:text-[#46571A] font-medium transition flex items-center justify-between cursor-pointer"> <span>Surabaya Selatan</span> <span class="text-[10px] text-[#78956A] font-bold">Rute Dekat</span> </button> <button type="button"
                                data-lat="-7.2575" data-lng="112.7521" data-label="Surabaya Pusat (Gubeng)"
                                @click="selectPresetLocation($el); locDropdown = false"
                                class="btn-location-preset w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-[#D1EB8F]/45 hover:text-[#46571A] font-medium transition flex items-center justify-between cursor-pointer"> <span>Surabaya Pusat (Gubeng)</span> <span class="text-[10px] text-[#78956A] font-semibold">Pusat Kota</span> </button> <button type="button"
                                data-lat="-7.2891" data-lng="112.7344" data-label="Surabaya Selatan (Wonokromo)"
                                @click="selectPresetLocation($el); locDropdown = false"
                                class="btn-location-preset w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-[#D1EB8F]/45 hover:text-[#46571A] font-medium transition flex items-center justify-between cursor-pointer"> <span>Surabaya Selatan (Wonokromo)</span> <span class="text-[10px] text-[#78956A] font-bold">Wonokromo</span> </button> </div> </div> </div> </div> <!-- Bar Pilihan Waktu Pemesanan ("Pesan Sekarang" vs "Pesan Untuk Nanti") --> <div class="p-4 rounded-2xl bg-[#F9F4EA] border border-[#78956A]/50 flex flex-col lg:flex-row lg:items-center justify-between gap-4"> <div class="flex flex-wrap items-center gap-2"> <span class="text-xs font-extrabold text-[#46571A] mr-1">Waktu Perawatan:</span> <button type="button"
                        @click="setBookingMode('now')"
                        :class="bookingForm.booking_type === 'now' ? 'bg-[#FF9ABC] text-[#46571A] shadow-sm ring-2 ring-[#78956A]' : 'bg-white text-[#46571A] border border-[#78956A]/50 hover:bg-[#F9F4EA]'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></span> <span>Pesan Sekarang (<span x-text="currentWibClock">{{ now('Asia/Jakarta')->format('H:i') }} WIB</span>)</span> </button> <button type="button"
                        @click="setBookingMode('scheduled')"
                        :class="bookingForm.booking_type === 'scheduled' ? 'bg-[#FF9ABC] text-[#46571A] shadow-sm ring-2 ring-[#78956A]' : 'bg-white text-[#46571A] border border-[#78956A]/50 hover:bg-[#F9F4EA]'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg></span> <span>Pesan Untuk Nanti (Terjadwal)</span> </button> </div> <!-- Pemilih Tanggal & Jam saat mode "Pesan Untuk Nanti" --> <div x-show="bookingForm.booking_type === 'scheduled'" x-cloak class="flex flex-wrap items-center gap-2.5"> <div class="flex items-center gap-1.5"> <label class="text-[11px] font-bold text-[#46571A]/85">Tanggal:</label> <input type="date" x-model="bookingForm.scheduled_date" :min="todayDate" @change="fetchNearbyNurses(true)"
                            class="px-3 py-1.5 rounded-xl border border-[#78956A]/50 bg-white text-xs font-bold text-[#46571A] focus:ring-2 focus:ring-[#78956A]"> </div> <div class="flex items-center gap-1.5"> <label class="text-[11px] font-bold text-[#46571A]/85">Jam (WIB):</label> <select x-model="bookingForm.scheduled_time" @change="fetchNearbyNurses(true)"
                            class="px-3 py-1.5 rounded-xl border border-[#78956A]/50 bg-white text-xs font-bold text-[#46571A] focus:ring-2 focus:ring-[#78956A]"> <template x-for="opt in getCatalogTimeOptions()" :key="opt.value"> <option :value="opt.value" x-text="opt.label"></option> </template> </select> </div> </div> </div> <!-- Loading State Indicator --> <div id="nurse-loading-state" x-show="loadingNurses" class="py-8 text-center text-xs text-[#78956A] space-y-2 hidden"> <span class="animate-spin text-2xl inline-block"><svg class="w-4 h-4 inline-block shrink-0 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span> <p>Memuat mitra perawat aktif...</p> </div> <!-- Error State: Gagal Memuat Data --> <div id="nurse-error-state" class="py-6 px-4 text-center rounded-2xl bg-[#FF9ABC]/25 border border-[#FF9ABC] text-[#46571A] space-y-2 max-w-lg mx-auto hidden"> <span class="text-2xl inline-block"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg></span> <p class="text-xs font-bold" id="nurse-error-message">Gagal memuat mitra perawat aktif.</p> <button type="button" @click="fetchNearbyNurses(true)"
                    class="px-4 py-1.5 rounded-xl bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] text-xs font-bold transition shadow-xs cursor-pointer"> Muat Ulang
                </button> </div> <!-- Target Container for Nurse Cards (#nurse-cards-container & #nurse-list-container) --> <div id="nurse-cards-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"> <!-- Kartu perawat aktif di-render dinamis oleh JavaScript renderNurseCards() --> </div> <!-- KOMPONEN REKOMENDASI CERDAS (Muncul saat tidak ada perawat tersedia pada waktu yang dipilih atau saat dibuka) --> <div x-show="availableNursesCount === 0 || showSmartRecommendations" x-cloak
                class="mt-4 rounded-3xl border border-[#78956A]/50 bg-[#D1EB8F]/40 p-5 sm:p-6 space-y-5 shadow-sm"> <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#78956A]/50 pb-3.5"> <div class="flex items-start gap-3"> <div class="w-10 h-10 rounded-2xl bg-[#FF9ABC] text-[#46571A] flex items-center justify-center text-lg shadow-sm shrink-0"> </div> <div> <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#D1EB8F] text-[#46571A] border border-[#78956A]/50"> Rekomendasi Cerdas Penjadwalan (WIB)
                            </span> <h3 class="text-sm sm:text-base font-extrabold text-[#46571A] mt-1"> <span x-show="availableNursesCount === 0">Belum Ada Perawat Tersedia di Jam Tersebut — Berikut Alternatif Terbaik:</span> <span x-show="availableNursesCount > 0">Rekomendasi Jadwal &amp; Jam Praktik Mitra Perawat:</span> </h3> <p class="text-xs text-[#46571A]/85"> Pilih salah satu rekomendasi jam terdekat, hari berikutnya, atau lihat jadwal rutin perawat di bawah ini untuk langsung menyesuaikan waktu booking Anda.
                            </p> </div> </div> </div> <div class="grid grid-cols-1 lg:grid-cols-3 gap-4"> <!-- 1. Rekomendasi Jam Terdekat Hari Ini --> <div class="p-4 rounded-2xl bg-white border border-[#78956A]/50 space-y-3 shadow-2xs"> <div class="flex items-center gap-2"> <span class="text-base"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></span> <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#46571A]">Rekomendasi Jam Terdekat (Hari Ini)</h4> </div> <template x-if="recommendations?.nearest_times_today && recommendations.nearest_times_today.length > 0"> <div class="space-y-2"> <template x-for="slotItem in recommendations.nearest_times_today" :key="slotItem.slot"> <button type="button"
                                        @click="applyRecommendedSlot(slotItem.date, slotItem.slot)"
                                        class="w-full text-left p-2.5 rounded-xl border border-[#78956A]/50 hover:border-[#78956A] hover:bg-[#D1EB8F]/45 transition flex items-center justify-between gap-2 group cursor-pointer"> <div> <span class="text-xs font-bold text-[#46571A] group-hover:text-[#46571A] block" x-text="slotItem.label"></span> <span class="text-[10px] text-[#78956A]" x-text="'Perawat: ' + (slotItem.nurse_names || []).join(', ')"></span> </div> <span class="px-2 py-1 rounded-lg bg-[#D1EB8F] text-[#46571A] text-[10px] font-extrabold shrink-0"
                                            x-text="slotItem.available_nurses_count + ' Ready →'"></span> </button> </template> </div> </template> <template x-if="!recommendations?.nearest_times_today || recommendations.nearest_times_today.length === 0"> <p class="text-xs text-[#78956A] italic py-2">Tidak ada slot tersisa untuk hari ini. Silakan pilih rekomendasi hari berikutnya di samping.</p> </template> </div> <!-- 2. Rekomendasi Hari Berikutnya --> <div class="p-4 rounded-2xl bg-white border border-[#78956A]/50 space-y-3 shadow-2xs"> <div class="flex items-center gap-2"> <span class="text-base"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg></span> <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#46571A]">Rekomendasi Hari Berikutnya</h4> </div> <template x-if="recommendations?.next_days && recommendations.next_days.length > 0"> <div class="space-y-2"> <template x-for="dayRec in recommendations.next_days" :key="dayRec.date"> <div class="p-2.5 rounded-xl border border-[#78956A]/50 bg-[#F9F4EA] space-y-1.5"> <div class="flex items-center justify-between"> <span class="text-xs font-extrabold text-[#46571A]" x-text="dayRec.formatted_date"></span> <span class="px-2 py-0.5 rounded-full bg-[#D1EB8F] text-[#46571A] text-[10px] font-bold"
                                                x-text="dayRec.available_nurses_count + ' Perawat Siap'"></span> </div> <div class="flex flex-wrap gap-1.5 pt-1"> <button type="button"
                                                @click="applyRecommendedSlot(dayRec.date, '08:00 - 10:00')"
                                                class="px-2.5 py-1 rounded-lg bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] text-[10px] font-bold transition cursor-pointer"> Pilih Pagi (08:00 WIB)
                                            </button> <button type="button"
                                                @click="applyRecommendedSlot(dayRec.date, '13:00 - 15:00')"
                                                class="px-2.5 py-1 rounded-lg bg-white hover:bg-[#D1EB8F]/45 text-[#46571A] border border-[#78956A] text-[10px] font-bold transition cursor-pointer"> Pilih Siang (13:00 WIB)
                                            </button> </div> </div> </template> </div> </template> <template x-if="!recommendations?.next_days || recommendations.next_days.length === 0"> <p class="text-xs text-[#78956A] italic py-2">Jadwal hari berikutnya akan segera tersedia setelah perawat diverifikasi.</p> </template> </div> <!-- 3. Daftar Perawat Populer / Aktif & Tombol "Lihat Jadwal Perawat Ini" --> <div class="p-4 rounded-2xl bg-white border border-[#78956A]/50 space-y-3 shadow-2xs"> <div class="flex items-center gap-2"> <span class="text-base"></span> <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#46571A]">Daftar Perawat Aktif &amp; Jadwalnya</h4> </div> <template x-if="recommendations?.popular_nurses && recommendations.popular_nurses.length > 0"> <div class="space-y-2"> <template x-for="popNurse in recommendations.popular_nurses" :key="popNurse.nurse_id"> <div class="p-2.5 rounded-xl border border-[#78956A]/50 flex items-center justify-between gap-2 bg-[#F9F4EA]"> <div class="min-w-0"> <span class="text-xs font-bold text-[#46571A] block truncate" x-text="popNurse.name"></span> <span class="text-[10px] text-[#78956A] block" x-text="popNurse.formatted_distance_short + ' • ⭐ ' + Number(popNurse.rating || 5).toFixed(1)"></span> </div> <button type="button"
                                            @click="openNurseScheduleModal(popNurse)"
                                            class="px-2.5 py-1.5 rounded-xl bg-[#FF9ABC] hover:bg-[#78956A] text-[#46571A] text-[10px] font-bold whitespace-nowrap transition cursor-pointer"> Lihat Jadwal Perawat Ini
                                        </button> </div> </template> </div> </template> <template x-if="!recommendations?.popular_nurses || recommendations.popular_nurses.length === 0"> <p class="text-xs text-[#78956A] italic py-2">Belum ada akun perawat terverifikasi di database. Perawat baru dapat mendaftar melalui registrasi manual.</p> </template> </div> </div> </div> </div> <!-- 3. FILTER, SEARCH & CONTROLS TOOLBAR --> <div class="bg-white rounded-2xl border border-[#78956A]/50 p-5 shadow-sm space-y-4"> <!-- Top Row: Search Input + Sort Dropdown --> <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5"> <!-- Search Input with icon and clear button --> <div class="md:col-span-8 relative"> <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#78956A]"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /> </svg> </span> <input type="text"
                        x-model="search"
                        @input="filterServices()"
                        placeholder="Cari tindakan medis (contoh: luka, kateter, infus, nebulizer, stroke, bayi)..."
                        class="w-full pl-11 pr-10 py-2.5 rounded-xl border border-[#78956A]/50 text-sm text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] transition placeholder:text-[#78956A]" /> <button type="button"
                        x-show="search.length > 0"
                        @click="search = ''; filterServices()"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#78956A] hover:text-[#46571A]/85"> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> </svg> </button> </div> <!-- Sort By Dropdown --> <div class="md:col-span-4 flex items-center gap-2"> <label for="sort_by" class="text-xs font-semibold text-[#78956A] whitespace-nowrap">Urutkan:</label> <select id="sort_by"
                        x-model="sortBy"
                        @change="filterServices()"
                        class="w-full py-2.5 px-3 rounded-xl border border-[#78956A]/50 text-xs sm:text-sm text-[#46571A] font-medium focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] bg-white"> <option value="nama_asc">Nama Layanan (A - Z)</option> <option value="termurah">Plafon Tarif Termurah</option> <option value="termahal">Plafon Tarif Tertinggi</option> <option value="durasi_singkat">Durasi Tindakan Tersingkat</option> </select> </div> </div> <!-- Category Filter Tabs / Chips --> <div class="pt-2 border-t border-[#78956A]/50 flex flex-wrap items-center gap-2"> <span class="text-xs font-bold text-[#78956A] mr-1 flex items-center gap-1"> <svg class="w-3.5 h-3.5 text-[#78956A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /> </svg> Kategori:
                </span> <button type="button"
                    @click="setCategory('Semua')"
                    :class="selectedCategory === 'Semua' ? 'bg-[#FF9ABC] text-[#46571A] shadow-sm ring-2 ring-[#78956A]' : 'bg-[#F9F4EA] text-[#46571A]/85 hover:bg-[#D1EB8F]/50'"
                    class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5"> <span>Semua Tindakan</span> <span :class="selectedCategory === 'Semua' ? 'bg-[#FF9ABC] text-[#46571A]' : 'bg-[#D1EB8F]/50 text-[#46571A]'" class="px-1.5 py-0.2 rounded-full text-[10px]" x-text="rawServices.length"></span> </button> <template x-for="cat in availableCategories" :key="cat.category || cat.name"> <button type="button"
                        @click="setCategory(cat.category || cat.name)"
                        :class="selectedCategory === (cat.category || cat.name) ? 'bg-[#FF9ABC] text-[#46571A] shadow-sm ring-2 ring-[#78956A]' : 'bg-[#F9F4EA] text-[#46571A]/85 hover:bg-[#D1EB8F]/50'"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"> <span x-text="cat.category || cat.name"></span> <span :class="selectedCategory === (cat.category || cat.name) ? 'bg-[#FF9ABC] text-[#46571A]' : 'bg-[#D1EB8F]/50 text-[#46571A]'" class="px-1.5 py-0.2 rounded-full text-[10px]" x-text="cat.count"></span> </button> </template> </div> <!-- Price Range Quick Filters & Active Counters --> <div class="pt-2 border-t border-[#78956A]/50 flex flex-wrap items-center justify-between gap-3 text-xs"> <div class="flex items-center gap-2"> <span class="font-semibold text-[#78956A]">Rentang Tarif:</span> <div class="inline-flex p-0.5 bg-[#F9F4EA] rounded-lg"> <button type="button" @click="setPriceFilter('all')" :class="priceBracket === 'all' ? 'bg-white text-[#46571A] font-bold shadow-xs' : 'text-[#46571A]/85'" class="px-2.5 py-1 rounded-md text-[11px] transition">Semua</button> <button type="button" @click="setPriceFilter('under_150k')" :class="priceBracket === 'under_150k' ? 'bg-white text-[#46571A] font-bold shadow-xs' : 'text-[#46571A]/85'" class="px-2.5 py-1 rounded-md text-[11px] transition">&lt; Rp 150rb</button> <button type="button" @click="setPriceFilter('150k_200k')" :class="priceBracket === '150k_200k' ? 'bg-white text-[#46571A] font-bold shadow-xs' : 'text-[#46571A]/85'" class="px-2.5 py-1 rounded-md text-[11px] transition">Rp 150rb - 200rb</button> <button type="button" @click="setPriceFilter('above_200k')" :class="priceBracket === 'above_200k' ? 'bg-white text-[#46571A] font-bold shadow-xs' : 'text-[#46571A]/85'" class="px-2.5 py-1 rounded-md text-[11px] transition">&gt; Rp 200rb</button> </div> </div> <div class="flex items-center gap-3"> <span class="text-[#78956A]"> Menampilkan <strong class="text-[#46571A]" x-text="filteredServices.length">{{ count($services) }}</strong> dari <span x-text="rawServices.length">{{ count($services) }}</span> layanan
                    </span> <button type="button"
                        x-show="search.length > 0 || selectedCategory !== 'Semua' || priceBracket !== 'all'"
                        @click="resetFilters()"
                        class="text-[#46571A] hover:text-[#46571A] font-semibold underline text-xs"> Reset Filter
                    </button> </div> </div> </div> <!-- 4. SERVICES CATALOG GRID --> <div x-show="filteredServices.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"> <template x-for="item in filteredServices" :key="item.id"> <div class="bg-white rounded-2xl border hover:shadow-lg transition-all duration-300 flex flex-col justify-between overflow-hidden group"
                    :class="isInCompare(item.id) ? 'border-[#78956A] ring-2 ring-[#78956A] shadow-md' : 'border-[#78956A]/50 hover:border-[#78956A]'"> <!-- Card Top Content --> <div class="p-6 space-y-4"> <!-- Header: Emoji Icon, Category Badge & Duration --> <div class="flex items-start justify-between gap-3"> <div class="flex items-center gap-3"> <!-- Compare Checkbox --> <button type="button" @click.stop="toggleCompare(item)"
                                    :title="isInCompare(item.id) ? 'Hapus dari perbandingan' : 'Tambah ke perbandingan'"
                                    class="w-7 h-7 rounded-lg border-2 flex items-center justify-center text-xs font-bold transition-all shrink-0"
                                    :class="isInCompare(item.id) ? 'bg-[#FF9ABC] border-[#78956A] text-[#46571A] shadow-sm scale-110' : 'border-[#78956A] text-transparent hover:border-[#78956A] hover:bg-[#D1EB8F]/45 hover:text-[#78956A]'"> <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"> <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /> </svg> </button> <div class="w-12 h-12 rounded-2xl bg-[#D1EB8F]/45 border border-[#78956A]/50 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform"> <span ><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg></span> </div> </div> <div class="flex flex-col items-end gap-1.5"> <span class="text-[11px] font-bold px-2.5 py-1 rounded-full border"
                                    :class="item.badge_color ? item.badge_color : 'bg-[#D1EB8F]/45 text-[#46571A] border-[#78956A]/50'"
                                    x-text="item.category_badge || item.category"></span> <span class="text-[11px] font-semibold text-[#78956A] flex items-center gap-1"> <svg class="w-3.5 h-3.5 text-[#78956A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /> </svg> <span x-text="item.estimated_duration"></span> </span> </div> </div> <!-- Service Title --> <div> <h3 class="text-base font-bold text-[#46571A] group-hover:text-[#46571A] transition leading-snug" x-text="item.name"></h3> <p class="text-xs text-[#46571A]/85 line-clamp-3 mt-1.5 leading-relaxed" x-text="item.description"></p> </div> <!-- Key Inclusions Checklist --> <div class="pt-2 border-t border-[#78956A]/50 space-y-1.5"> <p class="text-[11px] font-bold uppercase tracking-wider text-[#78956A]">Termasuk Dalam Layanan:</p> <template x-for="(inc, idx) in item.inclusions.slice(0, 3)" :key="idx"> <div class="flex items-start gap-1.5 text-xs text-[#46571A]"> <span class="text-[#78956A] font-bold shrink-0"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></span> <span class="line-clamp-1" x-text="inc"></span> </div> </template> <template x-if="item.inclusions.length > 3"> <p class="text-[11px] text-[#78956A] font-semibold cursor-pointer hover:underline" @click="openDetailModal(item)"> +<span x-text="item.inclusions.length - 3"></span> butir tindakan lainnya...
                                </p> </template> </div> </div> <!-- Card Footer: Price & Action Buttons --> <div class="p-5 bg-[#F9F4EA] border-t border-[#78956A]/50 flex flex-col gap-3"> <div class="flex items-baseline justify-between"> <div> <span class="text-[10px] font-semibold uppercase tracking-wider text-[#78956A] block">Plafon Tarif Medis</span> <span class="text-lg font-black text-[#46571A]" x-text="item.formatted_price"></span> </div> <span class="text-[10px] text-[#78956A] font-medium">/ 1 Sesi Kunjungan</span> </div> <div class="grid grid-cols-2 gap-2"> <!-- Detail Button --> <button type="button"
                                @click="openDetailModal(item)"
                                class="px-3 py-2 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-[#46571A] text-xs font-bold transition flex items-center justify-center gap-1"> <svg class="w-3.5 h-3.5 text-[#78956A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /> </svg> Detail Medis
                            </button> <!-- Booking Trigger Button --> <button type="button"
                                @click="openBookingModal(item)"
                                class="px-3 py-2 rounded-xl bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] text-xs font-bold shadow-sm shadow-[#78956A]/25 transition flex items-center justify-center gap-1"> <span>Pesan</span> <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /> </svg> </button> </div> </div> </div> </template> </div> <!-- 5. EMPTY STATE: NO MATCH FOR SEARCH / FILTER --> <div x-show="filteredServices.length === 0 && rawServices.length > 0" x-cloak
            class="bg-white rounded-3xl border border-[#78956A]/50 p-12 text-center max-w-xl mx-auto space-y-4 shadow-sm"> <div class="w-16 h-16 rounded-2xl bg-[#F9F4EA] text-[#78956A] mx-auto flex items-center justify-center text-3xl"> </div> <h3 class="text-lg font-bold text-[#46571A]">Layanan Medis Tidak Ditemukan</h3> <p class="text-xs sm:text-sm text-[#78956A] leading-relaxed"> Tidak ada tindakan keperawatan yang cocok dengan kata kunci atau filter yang Anda pilih. Coba gunakan kata kunci umum seperti <em>luka</em>, <em>infus</em>, atau <em>kateter</em>.
            </p> <div class="pt-2"> <button type="button" @click="resetFilters()" class="px-4 py-2 rounded-xl bg-[#78956A] text-[#F9F4EA] text-xs font-bold hover:bg-[#78956A] transition"> Hapus Filter & Tampilkan Semua Layanan
                </button> </div> </div> <!-- 6. EMPTY STATE: DATABASE TABLE IS EMPTY (ADMIN HAS NOT ADDED SERVICES YET) --> <div x-show="rawServices.length === 0" x-cloak
            class="bg-white rounded-3xl border border-[#78956A]/50 p-12 text-center max-w-2xl mx-auto space-y-5 shadow-sm"> <div class="w-20 h-20 rounded-3xl bg-[#F9F4EA] text-[#78956A] mx-auto flex items-center justify-center text-4xl"> </div> <div class="space-y-2"> <span class="text-[11px] font-bold text-[#46571A] bg-[#F9F4EA] px-3 py-1 rounded-full border border-[#78956A]/50 uppercase tracking-wider"> Sistem Master Katalog Kosong
                </span> <h3 class="text-xl font-black text-[#46571A]">Katalog Belum Diterbitkan Oleh Administrator</h3> <p class="text-xs sm:text-sm text-[#46571A]/85 max-w-lg mx-auto leading-relaxed"> Katalog tindakan medis beserta plafon tarif resmi dikelola secara terpusat oleh Administrator CareAtHome.
                </p> </div> <div class="bg-[#F9F4EA] p-4 rounded-2xl border border-[#78956A]/50 text-left text-xs text-[#46571A] space-y-2"> <p class="font-bold text-[#46571A] flex items-center gap-1.5"> <svg class="w-4 h-4 text-[#78956A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /> </svg> Informasi Pengujian Sistem (Development Mode):
                </p> <p class="text-[#46571A]/85"> Untuk mengisi katalog layanan standar medis ke basis data, Anda dapat menjalankan perintah seeder melalui terminal:
                </p> <code class="block bg-[#78956A] text-[#D1EB8F] p-2.5 rounded-xl font-mono text-[11px]"> php artisan db:seed --class=ServiceCatalogSeeder
                </code> </div> <button type="button" onclick="location.reload()" class="px-5 py-2.5 rounded-xl bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] font-bold text-xs shadow-md transition"> Muat Ulang Halaman
            </button> </div> </main> <!-- 7. MODAL: DETAIL KLINIS & SPO TINDAKAN MEDIS --> <div x-show="detailModalOpen" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-[#46571A]/60 backdrop-blur-xs flex items-center justify-center p-4"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"> <div @click.away="detailModalOpen = false"
            class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-[#78956A]/50 overflow-hidden text-[#46571A]"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"> <!-- Modal Header --> <div class="p-6 bg-[#F9F4EA] border-b border-[#78956A]/50 flex items-start justify-between gap-4"> <div class="flex items-center gap-3"> <div class="w-12 h-12 rounded-2xl bg-white border border-[#78956A]/50 shadow-xs flex items-center justify-center text-2xl" ><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg></div> <div> <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border bg-[#D1EB8F]/45 text-[#46571A] border-[#78956A]/50 uppercase tracking-wider" x-text="activeService?.category"></span> <h2 class="text-lg font-bold text-[#46571A] mt-1" x-text="activeService?.name"></h2> </div> </div> <button type="button" @click="detailModalOpen = false" class="text-[#78956A] hover:text-[#46571A]/85 p-1 rounded-lg"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> </svg> </button> </div> <!-- Modal Body (Clinical Tabs / Overview) --> <div class="p-6 space-y-5 max-h-[70vh] overflow-y-auto"> <!-- Description --> <div> <h4 class="text-xs font-bold uppercase tracking-wider text-[#78956A] mb-1.5">Deskripsi Prosedur Medis</h4> <p class="text-xs sm:text-sm text-[#46571A] leading-relaxed" x-text="activeService?.description"></p> </div> <!-- Indikasi Klinis --> <div class="bg-[#D1EB8F]/45 p-4 rounded-2xl border border-[#78956A]/50 space-y-1"> <h4 class="text-xs font-bold text-[#46571A] flex items-center gap-1.5"> <svg class="w-4 h-4 text-[#78956A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /> </svg> Indikasi Medis Tindakan
                    </h4> <p class="text-xs text-[#46571A] leading-relaxed" x-text="activeService?.indications || 'Diberikan pada pasien yang membutuhkan perawatan berkelanjutan di rumah sesuai asesmen nakes.'"></p> </div> <!-- Kontraindikasi (Warning Kritis) --> <div class="bg-[#FF9ABC]/25 p-4 rounded-2xl border border-[#FF9ABC] space-y-1"> <h4 class="text-xs font-bold text-[#46571A] flex items-center gap-1.5"> <svg class="w-4 h-4 text-[#46571A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /> </svg> Batasan Layanan &amp; Kontraindikasi (Bukan Kasus Emergency)
                    </h4> <p class="text-xs text-[#46571A] leading-relaxed" x-text="activeService?.contraindications || 'Tidak melayani penanganan gawat darurat ICU/UGD.'"></p> </div> <!-- Yang Termasuk Dalam Layanan --> <div class="space-y-2"> <h4 class="text-xs font-bold uppercase tracking-wider text-[#78956A]">Rincian Paket Tindakan Termasuk:</h4> <div class="grid grid-cols-1 sm:grid-cols-2 gap-2"> <template x-for="(inc, idx) in activeService?.inclusions" :key="idx"> <div class="p-2.5 rounded-xl bg-[#F9F4EA] border border-[#78956A]/50 text-xs text-[#46571A] flex items-start gap-2"> <span class="text-[#78956A] font-bold"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></span> <span x-text="inc"></span> </div> </template> </div> </div> <!-- Info Plafon & Durasi --> <div class="p-4 rounded-2xl bg-[#F9F4EA] border border-[#78956A]/50 flex flex-wrap items-center justify-between gap-3 text-xs"> <div> <span class="text-[#78956A] block">Estimasi Durasi Kunjungan:</span> <strong class="text-[#46571A]" x-text="activeService?.estimated_duration"></strong> </div> <div class="text-right"> <span class="text-[#78956A] block">Plafon Tarif Standar:</span> <strong class="text-base text-[#46571A] font-black" x-text="activeService?.formatted_price"></strong> </div> </div> </div> <!-- Modal Footer --> <div class="p-4 sm:p-6 bg-[#F9F4EA] border-t border-[#78956A]/50 flex items-center justify-between gap-3"> <button type="button" @click="detailModalOpen = false" class="px-4 py-2.5 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-xs font-bold text-[#46571A] transition"> Tutup
                </button> <button type="button"
                    @click="detailModalOpen = false; openBookingModal(activeService)"
                    class="px-5 py-2.5 rounded-xl bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] text-xs font-bold shadow-md shadow-[#78956A]/25 transition flex items-center gap-1.5"> <span>Lanjutkan Pemesanan</span> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /> </svg> </button> </div> </div> </div> <!-- 7.5. MODAL: PILIH LAYANAN DARI MITRA PERAWAT (MULTI-SERVICE SELECTION) --> <div x-show="nurseServicePickerOpen" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-[#46571A]/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"> <div @click.away="nurseServicePickerOpen = false"
            class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-[#78956A]/50 overflow-hidden text-[#46571A] flex flex-col max-h-[90vh]"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"> <!-- Modal Header --> <div class="px-6 py-5 bg-[#78956A] text-[#F9F4EA] flex items-center justify-between shrink-0"> <div class="flex items-center gap-3"> <div class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white font-extrabold text-base shadow-inner"> <span x-text="pickerNurse?.name ? pickerNurse.name.substring(0, 2).toUpperCase() : 'NS'"></span> </div> <div> <div class="flex items-center gap-2"> <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-[#FF9ABC] border border-[#78956A] text-[#F9F4EA]"> Pilih Layanan Medis
                            </span> <span class="text-xs px-2 py-0.5 rounded-full bg-white/20 text-white font-bold flex items-center gap-1"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg></span> <span x-text="pickerNurse?.formatted_distance"></span> </span> </div> <h3 class="text-lg sm:text-xl font-bold tracking-tight mt-0.5" x-text="pickerNurse?.name"></h3> <p class="text-xs text-[#F9F4EA]" x-text="pickerNurse?.specialization || 'Perawat Homecare'"></p> </div> </div> <button type="button" @click="nurseServicePickerOpen = false" class="text-[#F9F4EA] hover:text-white p-1.5 rounded-xl hover:bg-white/10 transition"> <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> </svg> </button> </div> <!-- Modal Subheader & Helper --> <div class="px-6 py-3 bg-[#D1EB8F]/45 border-b border-[#78956A]/50 text-xs text-[#46571A] flex flex-wrap items-center justify-between gap-2"> <span>Perawat ini menyediakan <strong x-text="pickerNurse?.services ? pickerNurse.services.length : 0"></strong> jenis tindakan. <strong>Anda dapat memilih 1 atau lebih tindakan sekaligus</strong> dalam 1 kunjungan (ongkos transport 1×):</span> <span class="inline-flex items-center justify-center whitespace-nowrap shrink-0 px-2.5 py-0.5 rounded-full bg-[#46571A] text-[#F9F4EA] text-[10px] font-bold" x-text="selectedServices.length + ' Dipilih'"></span> </div> <!-- Modal Body (Grid of Services - Multi-Select) --> <div class="p-6 overflow-y-auto space-y-3 max-h-[55vh]"> <template x-for="s in pickerNurse?.services" :key="s.id"> <div class="p-4 rounded-2xl border-2 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-3 group cursor-pointer"
                        :class="isServiceSelected(s.id) ? 'border-[#46571A] bg-[#D1EB8F]/35 shadow-sm' : 'border-[#78956A]/40 hover:border-[#78956A] bg-white'"
                        @click="togglePickerService(s)"> <div class="flex items-start gap-3.5"> <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border-2 transition-all mt-0.5"
                                :class="isServiceSelected(s.id) ? 'bg-[#46571A] border-[#46571A] text-[#F9F4EA]' : 'bg-[#F9F4EA] border-[#78956A]/50 text-transparent'"> <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg> </div> <div> <h4 class="text-sm font-bold text-[#46571A]" x-text="s.name"></h4> <div class="flex items-center gap-2 mt-1 text-xs text-[#78956A]"> <span class="inline-flex items-center gap-1"> <span x-text="getServiceDuration(s.id)"></span> </span> <span>•</span> <span class="text-[#78956A] font-semibold">Tersedia untuk Homecare</span> </div> </div> </div> <div class="flex items-center sm:flex-col sm:items-end justify-between sm:justify-center border-t sm:border-t-0 pt-2 sm:pt-0 border-[#78956A]/50"> <div> <span class="text-[10px] text-[#78956A] block font-bold uppercase sm:text-right">Tarif Tindakan</span> <span class="text-sm font-black text-[#46571A] whitespace-nowrap" x-text="s.formatted_price"></span> </div> <span class="mt-1 inline-flex items-center justify-center whitespace-nowrap shrink-0 px-3 py-1 rounded-full font-bold text-[11px] transition"
                                :class="isServiceSelected(s.id) ? 'bg-[#46571A] text-[#F9F4EA]' : 'bg-[#FF9ABC] text-[#46571A]'"
                                x-text="isServiceSelected(s.id) ? 'Terpilih ✓' : '+ Pilih'"></span> </div> </div> </template> </div> <!-- Modal Footer --> <div class="p-4 bg-[#F9F4EA] border-t border-[#78956A]/50 flex flex-wrap items-center justify-between gap-3"> <button type="button" @click="nurseServicePickerOpen = false" class="px-4 py-2 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-xs font-bold text-[#46571A] transition cursor-pointer"> Kembali
                </button> <div class="flex items-center gap-3 ml-auto"> <div class="text-right" x-show="selectedServices.length > 0"> <span class="text-[10px] font-bold uppercase text-[#78956A] block" x-text="selectedServices.length + ' Tindakan Dipilih'"></span> <span class="text-sm font-black text-[#46571A] whitespace-nowrap" x-text="'Rp ' + Number(getSelectedServicesTotal()).toLocaleString('id-ID')"></span> </div> <button type="button" :disabled="selectedServices.length === 0" @click="proceedWithSelectedServices()"
                        class="inline-flex items-center justify-center whitespace-nowrap shrink-0 px-5 py-2.5 rounded-xl font-extrabold text-xs shadow-sm transition"
                        :class="selectedServices.length > 0 ? 'bg-[#FF9ABC] hover:bg-[#D1EB8F] text-[#46571A] cursor-pointer' : 'bg-[#D1EB8F]/50 text-[#78956A] cursor-not-allowed opacity-70'"> <span x-text="selectedServices.length > 0 ? ('Lanjut Pesan (' + selectedServices.length + ' Layanan) →') : 'Pilih Minimal 1 Layanan'"></span> </button> </div> </div> </div> </div> <!-- 8. MODAL: MULTI-STEP PEMESANAN & PENJADWALAN KUNJUNGAN PASIEN --> <div x-show="bookingModalOpen" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-[#46571A]/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"> <div @click.away="if (!submittingOrder && !orderSuccess) bookingModalOpen = false"
            class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-[#78956A]/50 overflow-hidden text-[#46571A] flex flex-col max-h-[92vh]"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"> <!-- Modal Header --> <div class="px-6 py-5 bg-[#78956A] text-[#F9F4EA] flex items-center justify-between shrink-0"> <div class="flex items-center gap-3"> <div class="w-11 h-11 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-2xl" ><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg></div> <div> <div class="flex items-center gap-2"> <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-[#FF9ABC] border border-white/20 text-[#F9F4EA]"> Formulir Pemesanan &amp; Penjadwalan
                            </span> <span class="text-xs text-[#F9F4EA] font-medium" x-show="!orderSuccess"> Langkah <span x-text="bookingStep"></span> dari 3
                            </span> </div> <h3 class="text-lg sm:text-xl font-bold tracking-tight mt-0.5" x-text="selectedServices.length > 1 ? (activeService?.name + ' (+' + (selectedServices.length - 1) + ' tindakan lainnya)') : activeService?.name"></h3> </div> </div> <button type="button" @click="closeBookingModal()" class="text-[#F9F4EA] hover:text-white p-1 rounded-xl hover:bg-white/10 transition"> <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> </svg> </button> </div> <!-- Stepper Progress Bar (Only visible before success) --> <div x-show="!orderSuccess" class="bg-[#F9F4EA] border-b border-[#78956A]/50 px-6 py-3 shrink-0"> <div class="flex items-center justify-between max-w-md mx-auto"> <!-- Step 1 Indicator --> <div class="flex items-center gap-2"> <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                            :class="bookingStep >= 1 ? 'bg-[#FF9ABC] text-[#46571A] shadow-sm' : 'bg-[#D1EB8F]/50 text-[#78956A]'"> 1
                        </div> <span class="text-xs font-semibold" :class="bookingStep === 1 ? 'text-[#46571A]' : 'text-[#78956A]'">Jadwal &amp; Pasien</span> </div> <div class="h-0.5 w-8 sm:w-12 bg-[#D1EB8F]/50" :class="bookingStep >= 2 ? 'bg-[#FF9ABC]' : 'bg-[#D1EB8F]/50'"></div> <!-- Step 2 Indicator --> <div class="flex items-center gap-2"> <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                            :class="bookingStep >= 2 ? 'bg-[#FF9ABC] text-[#46571A] shadow-sm' : 'bg-[#D1EB8F]/50 text-[#78956A]'"> 2
                        </div> <span class="text-xs font-semibold" :class="bookingStep === 2 ? 'text-[#46571A]' : 'text-[#78956A]'">Alamat &amp; GPS</span> </div> <div class="h-0.5 w-8 sm:w-12 bg-[#D1EB8F]/50" :class="bookingStep >= 3 ? 'bg-[#FF9ABC]' : 'bg-[#D1EB8F]/50'"></div> <!-- Step 3 Indicator --> <div class="flex items-center gap-2"> <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                            :class="bookingStep >= 3 ? 'bg-[#FF9ABC] text-[#46571A] shadow-sm' : 'bg-[#D1EB8F]/50 text-[#78956A]'"> 3
                        </div> <span class="text-xs font-semibold" :class="bookingStep === 3 ? 'text-[#46571A]' : 'text-[#78956A]'">Rincian Biaya</span> </div> </div> </div> <!-- Modal Body (Scrollable) --> <div class="p-6 overflow-y-auto space-y-5 grow"> <!-- Alert Pesan Error Validasi --> <div x-show="errorMessage" x-cloak class="p-4 rounded-2xl bg-[#FF9ABC]/25 border border-[#FF9ABC] text-[#46571A] text-xs flex items-start gap-3"> <span class="text-base font-bold text-[#46571A]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg></span> <div class="grow" x-text="errorMessage"></div> <button type="button" @click="errorMessage = ''" class="text-[#46571A] hover:text-[#46571A] font-bold"></button> </div> <!-- ==================== STEP 1: JADWAL & DATA PASIEN ==================== --> <div x-show="bookingStep === 1 && !orderSuccess" class="space-y-4"> <div class="border-b border-[#78956A]/50 pb-3"> <h4 class="text-sm font-bold text-[#46571A]">Penentuan Jadwal &amp; Data Penerima Layanan</h4> <p class="text-xs text-[#78956A] mt-0.5">Pilih tanggal dan sesi jam kunjungan perawat ke lokasi Anda.</p> </div> <!-- Banner Mitra Perawat & Ringkasan Layanan Terpilih --> <template x-if="selectedNurse"> <div class="p-4 rounded-2xl bg-[#D1EB8F]/40 border border-[#78956A]/50 space-y-3 text-xs shadow-2xs"> <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2"> <div class="flex items-center gap-3"> <div class="w-10 h-10 rounded-xl bg-[#FF9ABC] text-[#46571A] font-black text-xs flex items-center justify-center shrink-0 shadow-sm"
                                    x-text="selectedNurse?.name ? selectedNurse.name.substring(0, 2).toUpperCase() : 'NS'"> </div> <div> <div class="flex items-center gap-1.5"> <span class="text-[10px] uppercase font-bold text-[#46571A] tracking-wider">Mitra Perawat:</span> <span class="font-extrabold text-[#46571A]" x-text="selectedNurse?.name"></span> <span class="text-[#78956A] text-xs font-bold" title="Terverifikasi STR/SIP"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></span> </div> <span class="text-[#78956A] text-[11px] block"
                                        x-text="(selectedNurse?.specialization || 'Perawat Homecare') + ' • Jarak: ' + (bookingForm.distance_km === 0 ? '0 km (Sangat Dekat)' : bookingForm.distance_km + ' km')"></span> </div> </div> <template x-if="selectedNurse?.services && selectedNurse.services.length > 1"> <button type="button" @click="bookingModalOpen = false; pickerNurse = selectedNurse; nurseServicePickerOpen = true;"
                                    class="inline-flex items-center justify-center whitespace-nowrap shrink-0 px-3 py-1.5 rounded-xl bg-white hover:bg-[#F9F4EA] text-[#46571A] border border-[#78956A]/50 font-bold text-[11px] transition cursor-pointer"> Ubah Pilihan Layanan
                                </button> </template> </div> <div class="pt-2.5 border-t border-[#78956A]/30 space-y-1.5"> <div class="flex items-center justify-between"> <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#46571A]" x-text="'Layanan Dipilih (' + (selectedServices.length || 1) + ' Tindakan)'"></span> <span class="text-xs font-black text-[#46571A]" x-text="'Subtotal: Rp ' + Number(getSelectedServicesTotal() || activeService?.price || 0).toLocaleString('id-ID')"></span> </div> <div class="space-y-1"> <template x-for="svc in (selectedServices.length > 0 ? selectedServices : (activeService ? [activeService] : []))" :key="svc.id"> <div class="flex items-center justify-between gap-2 px-3 py-1.5 rounded-xl bg-white/90 border border-[#78956A]/30"> <span class="font-bold text-[#46571A]" x-text="svc.name"></span> <span class="font-extrabold text-[#46571A] whitespace-nowrap" x-text="'Rp ' + Number(svc.price || 0).toLocaleString('id-ID')"></span> </div> </template> </div> </div> </div> </template> <!-- Pilihan Tipe Waktu Pemesanan di Modal Step 1 --> <div class="p-3.5 rounded-2xl bg-[#F9F4EA] border border-[#78956A]/50 space-y-2.5"> <label class="block text-xs font-extrabold text-[#46571A]"> Pilih Tipe Waktu Pemesanan (Real-Time WIB) <span class="text-[#46571A]">*</span> </label> <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5"> <button type="button"
                                :disabled="!canBookNowForModal()"
                                @click="if (canBookNowForModal()) { bookingForm.booking_type = 'now'; bookingForm.scheduled_date = todayDate; bookingForm.scheduled_time = currentWibClock; onModalDateOrTimeChange(); }"
                                :class="!canBookNowForModal()
                                    ? 'bg-[#F9F4EA] text-[#78956A] border-[#78956A]/50 cursor-not-allowed opacity-75'
                                    : (bookingForm.booking_type === 'now' ? 'bg-[#FF9ABC] text-[#46571A] border-[#78956A] shadow-sm cursor-pointer' : 'bg-white text-[#46571A] border-[#78956A]/50 hover:bg-[#F9F4EA] cursor-pointer')"
                                class="p-3 rounded-xl border text-left transition flex items-start gap-2.5"> <span class="text-base" x-text="canBookNowForModal() ? '' : ''"></span> <div> <span class="text-xs font-extrabold block">Pesan Sekarang (WIB)</span> <span x-show="canBookNowForModal()" class="text-[10px] opacity-85 block"> Perawat langsung dipanggil untuk jam saat ini (<span x-text="currentWibClock"></span>)
                                    </span> <span x-show="!canBookNowForModal()" class="text-[10px] text-[#46571A] font-bold block"
                                        x-text="selectedNurse?.book_now_reason || 'Tidak tersedia / sudah dipesan pada jam saat ini'"> </span> </div> </button> <button type="button"
                                @click="switchToScheduledInModal()"
                                :class="bookingForm.booking_type === 'scheduled' ? 'bg-[#FF9ABC] text-[#46571A] border-[#78956A] shadow-sm' : 'bg-white text-[#46571A] border-[#78956A]/50 hover:bg-[#F9F4EA]'"
                                class="p-3 rounded-xl border text-left transition flex items-start gap-2.5 cursor-pointer"> <span class="text-base"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg></span> <div> <span class="text-xs font-extrabold block">Pesan Untuk Nanti</span> <span class="text-[10px] opacity-85 block">Pilih tanggal &amp; jam kerja perawat yang masih tersedia</span> </div> </button> </div> </div> <div x-show="bookingForm.booking_type === 'scheduled'" class="space-y-3"> <div class="grid grid-cols-1 sm:grid-cols-2 gap-4"> <!-- Tanggal Kunjungan --> <div> <label class="block text-xs font-bold text-[#46571A] mb-1.5"> Tanggal Kunjungan <span class="text-[#46571A]">*</span> </label> <input type="date"
                                    x-model="bookingForm.scheduled_date"
                                    :min="todayDate"
                                    @change="onModalDateOrTimeChange()"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#78956A]/50 bg-white text-xs font-semibold text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] shadow-xs" /> <p class="text-[10px] text-[#78956A] mt-1">Dapat dijadwalkan mulai hari ini atau hari berikutnya.</p> </div> <!-- Sesi Waktu Kunjungan (WIB) - Hanya Jam yang Tersedia & Belum Dipesan --> <div> <label class="block text-xs font-bold text-[#46571A] mb-1.5"> Jam Perawatan (WIB) <span class="text-[#46571A]">*</span> </label> <select x-model="bookingForm.scheduled_time"
                                    @change="onModalDateOrTimeChange()"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#78956A]/50 bg-white text-xs font-semibold text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] shadow-xs"> <template x-for="slot in getModalSlotDetails()" :key="slot.range"> <option :value="slot.range"
                                            :disabled="!slot.is_available"
                                            x-text="slot.is_booked
                                                ? (' ' + slot.range + ' WIB — SUDAH DIPESAN PASIEN LAIN')
                                                : (slot.is_past ? (' ' + slot.range + ' WIB — JAM SUDAH LEWAT') : (' ' + slot.label))"> </option> </template> <template x-if="getModalSlotDetails().length === 0"> <option value="" disabled>Tidak ada jadwal buka pada tanggal ini</option> </template> </select> <p class="text-[10px] text-[#78956A] mt-1">Jam yang sudah dipesan pasien lain otomatis dikunci dan tidak dapat dipilih.</p> </div> </div> <!-- Visual Chips Daftar Jam Kerja Perawat pada Tanggal Terpilih --> <div class="p-3 rounded-2xl bg-[#F9F4EA] border border-[#78956A]/50 space-y-2"> <div class="flex items-center justify-between"> <span class="text-[11px] font-extrabold text-[#46571A]"> Pilihan Jam Kerja <span x-text="selectedNurse ? ('(' + selectedNurse.name + ')') : ''"></span>:
                                </span> <span class="text-[10px] text-[#78956A]">Klik jam yang berwarna hijau untuk memilih</span> </div> <div class="flex flex-wrap gap-1.5"> <template x-for="slot in getModalSlotDetails()" :key="'chip-' + slot.range"> <button type="button"
                                        :disabled="!slot.is_available"
                                        @click="if (slot.is_available) { bookingForm.scheduled_time = slot.range; onModalDateOrTimeChange(); }"
                                        :class="!slot.is_available
                                            ? (slot.is_booked
                                                ? 'bg-[#FF9ABC]/25 text-[#46571A] border-[#FF9ABC] line-through cursor-not-allowed'
                                                : 'bg-[#F9F4EA] text-[#78956A] border-[#78956A]/50 line-through cursor-not-allowed')
                                            : (bookingForm.scheduled_time === slot.range
                                                ? 'bg-[#FF9ABC] text-[#46571A] border-[#78956A] shadow-xs cursor-pointer'
                                                : 'bg-white text-[#46571A] border-[#78956A] hover:bg-[#D1EB8F]/45 cursor-pointer')"
                                        class="px-2.5 py-1.5 rounded-xl border text-[11px] font-mono font-bold transition flex items-center gap-1"> <span x-text="slot.is_booked ? '' : (slot.is_past ? '' : '')"></span> <span x-text="slot.time + ' WIB'"></span> <span x-show="slot.is_booked" class="text-[9px] font-sans font-extrabold no-underline ml-0.5">(Dipesan)</span> <span x-show="!slot.is_booked && slot.is_past" class="text-[9px] font-sans font-semibold no-underline ml-0.5">(Lewat)</span> </button> </template> <template x-if="getModalSlotDetails().length === 0"> <span class="text-xs text-[#46571A] font-semibold">Perawat libur / tidak membuka jam praktik pada hari ini. Silakan pilih tanggal lain.</span> </template> </div> </div> </div> <!-- Alert Jika Jam Tidak Tersedia / Sudah Dipesan --> <div x-show="!isCurrentModalSelectionBookable()" x-cloak
                        class="p-3.5 rounded-2xl bg-[#FF9ABC]/25 border border-[#FF9ABC] text-[#46571A] text-xs flex items-start gap-2.5"> <span class="text-base shrink-0"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg></span> <div> <strong class="font-extrabold block">Waktu Ini Tidak Dapat Dipesan</strong> <span x-text="getModalUnbookableReason()"></span> </div> </div> <div class="grid grid-cols-1 sm:grid-cols-2 gap-4"> <!-- Nama Lengkap Pasien --> <div> <label class="block text-xs font-bold text-[#46571A] mb-1.5"> Nama Pasien <span class="text-[#46571A]">*</span> </label> <input type="text"
                                x-model="bookingForm.patient_name"
                                placeholder="Contoh: Bpk. Gunawan / Ibu Ratna"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#78956A]/50 bg-white text-xs font-medium text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] shadow-xs" /> </div> <!-- Nomor Kontak WhatsApp --> <div> <label class="block text-xs font-bold text-[#46571A] mb-1.5"> Nomor WhatsApp / HP Aktif <span class="text-[#46571A]">*</span> </label> <input type="tel"
                                x-model="bookingForm.patient_phone"
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#78956A]/50 bg-white text-xs font-medium text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] shadow-xs" /> </div> </div> <!-- Catatan Kondisi Klinis / Keluhan Awal --> <div> <label class="block text-xs font-bold text-[#46571A] mb-1.5"> Catatan Kondisi Medis / Keluhan Awal Pasien
                        </label> <textarea x-model="bookingForm.clinical_notes"
                            rows="2"
                            placeholder="Deskripsikan kondisi terkini, misal: luka pasca operasi hari ke-5, sudah ada resep salep dokter, pasien tirah baring..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#78956A]/50 bg-white text-xs text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] shadow-xs"></textarea> </div> <!-- Unggah Foto Kondisi Medis (Opsional) --> <div> <label class="block text-xs font-bold text-[#46571A] mb-1.5"> Foto Area Tindakan / Luka (Opsional)
                        </label> <input type="file"
                            accept="image/*"
                            @change="handlePhotoUpload($event)"
                            class="w-full text-xs text-[#78956A] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#D1EB8F]/45 file:text-[#46571A] hover:file:bg-[#D1EB8F] cursor-pointer" /> <p class="text-[10px] text-[#78956A] mt-1">Membantu perawat mempersiapkan alat steril &amp; balutan yang sesuai (Maksimal 5 MB, JPG/PNG).</p> </div> </div> <!-- ==================== STEP 2: ALAMAT & LOKASI GPS (LEAFLET) ==================== --> <div x-show="bookingStep === 2 && !orderSuccess" class="space-y-4"> <div class="border-b border-[#78956A]/50 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2"> <div> <h4 class="text-sm font-bold text-[#46571A]">Alamat Kunjungan &amp; Titik Lokasi GPS</h4> <p class="text-xs text-[#78956A] mt-0.5">Tentukan titik akurat untuk navigasi perawat dan perhitungan tarif transportasi.</p> </div> <button type="button"
                            @click="detectCurrentLocation()"
                            :disabled="detectingLocation"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#D1EB8F]/45 hover:bg-[#D1EB8F] text-[#46571A] border border-[#78956A]/50 text-xs font-bold transition shrink-0"> <span x-show="!detectingLocation"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg></span> <span x-show="detectingLocation" class="animate-spin text-xs"><svg class="w-4 h-4 inline-block shrink-0 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span> <span x-text="detectingLocation ? 'Mencari GPS...' : 'Deteksi Lokasi Saya'"></span> </button> </div> <!-- Alamat Lengkap & Patokan --> <div> <label class="block text-xs font-bold text-[#46571A] mb-1.5"> Alamat Lengkap Rumah / Patokan Lokasi <span class="text-[#46571A]">*</span> </label> <textarea x-model="bookingForm.address"
                            rows="2"
                            placeholder="Jl. Mawar No. 12, RT 03/RW 05 (Pagar hitam samping pos satpam), Kelurahan..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#78956A]/50 bg-white text-xs text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] shadow-xs"></textarea> </div> <!-- Pencarian Alamat di Peta (Geocoding OpenStreetMap) --> <div class="flex flex-col sm:flex-row gap-2"> <input type="text" x-model="addressSearchQuery" @keydown.enter.prevent="searchAddressOnMap('booking')"
                            placeholder="Cari nama jalan / kelurahan / kecamatan untuk memindahkan pin peta..."
                            class="flex-1 px-3.5 py-2 rounded-xl border border-[#78956A] bg-[#FFFDF9] text-xs text-[#46571A]" /> <button type="button" @click="searchAddressOnMap('booking')" :disabled="searchingAddress"
                            class="px-4 py-2 rounded-xl bg-[#78956A] hover:bg-[#D1EB8F] text-[#F9F4EA] hover:text-[#46571A] text-xs font-bold transition whitespace-nowrap cursor-pointer"> <span x-text="searchingAddress ? 'Mencari...' : 'Cari Alamat di Peta'"></span> </button> </div> <!-- Peta Leaflet Interaktif --> <div> <div class="flex items-center justify-between mb-1.5"> <label class="text-xs font-bold text-[#46571A]"> Titik Pinpoint Peta Digital (Geser marker untuk menyesuaikan titik)
                            </label> <span class="text-[11px] text-[#78956A] font-medium"> Koordinat: <span class="font-mono text-[#46571A] font-semibold" x-text="bookingForm.latitude + ', ' + bookingForm.longitude"></span> </span> </div> <div id="bookingLeafletMap" class="w-full h-56 rounded-2xl border border-[#78956A]/50 shadow-inner z-0"></div> <p class="text-[10px] text-[#78956A] mt-1.5 flex items-center gap-1"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></span> Klik di peta atau geser pin merah untuk menggeser titik koordinat penjemputan perawat.
                        </p> </div> <!-- Jarak Rute Jalan Raya Sebenarnya (OSRM) Tanpa Batas Radius 10 KM --> <div class="p-3.5 rounded-2xl border bg-[#D1EB8F]/45 border-[#78956A]/50 text-[#46571A] flex items-center justify-between"> <div class="flex items-center gap-3"> <div class="w-9 h-9 rounded-xl bg-[#D1EB8F] text-[#46571A] flex items-center justify-center text-lg"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg></span> </div> <div> <div class="text-xs font-bold"> <span x-text="selectedNurse ? ('Jarak Rute Jalan dari ' + selectedNurse.name + ':') : 'Jarak Rute Jalan Raya (OSRM):'"></span> <span class="text-sm font-black text-[#46571A]" x-text="(bookingForm.distance_km === 0 ? '0.1 km' : bookingForm.distance_km + ' km')"></span> </div> <div class="text-[11px] text-[#46571A]"> Dihitung akurat berdasarkan rute jalan raya (OSRM) tanpa batasan radius 10 km.
                                </div> </div> </div> <div class="text-right"> <span class="text-[10px] uppercase font-bold text-[#78956A] block">Ongkos Transport</span> <span class="text-xs font-bold text-[#46571A]" x-text="breakdown.formatted.transport_fee"></span> </div> </div> </div> <!-- ==================== STEP 3: RINCIAN BIAYA & KONFIRMASI ==================== --> <div x-show="bookingStep === 3 && !orderSuccess" class="space-y-4"> <div class="border-b border-[#78956A]/50 pb-3"> <h4 class="text-sm font-bold text-[#46571A]">Rincian Biaya (Price Breakdown) &amp; Konfirmasi</h4> <p class="text-xs text-[#78956A] mt-0.5">Periksa kembali ringkasan pesanan dan transparansi biaya sebelum mengonfirmasi.</p> </div> <!-- Ringkasan Informasi Pesanan --> <div class="p-4 rounded-2xl bg-[#F9F4EA] border border-[#78956A]/50 space-y-3 text-xs"> <div class="grid grid-cols-1 sm:grid-cols-2 gap-3"> <div> <span class="text-[10px] uppercase font-bold text-[#78956A] block mb-1" x-text="'Layanan Tindakan (' + (selectedServices.length || 1) + ' Layanan)'"></span> <div class="space-y-1"> <template x-for="svc in (selectedServices.length > 0 ? selectedServices : (activeService ? [activeService] : []))" :key="'step3-' + svc.id"> <div class="flex items-start justify-between gap-2"> <span class="font-bold text-[#46571A]" x-text="'• ' + svc.name"></span> <span class="font-semibold text-[#78956A] whitespace-nowrap" x-text="'Rp ' + Number(svc.price || 0).toLocaleString('id-ID')"></span> </div> </template> </div> </div> <div> <span class="text-[10px] uppercase font-bold text-[#78956A] block">Jadwal Kunjungan</span> <span class="font-bold text-[#46571A]" x-text="formatDisplayDate(bookingForm.scheduled_date)"></span> <span class="text-[11px] text-[#46571A] font-semibold block" x-text="bookingForm.scheduled_time"></span> </div> </div> <div class="border-t border-[#78956A]/50 pt-2 grid grid-cols-2 gap-3"> <div> <span class="text-[10px] uppercase font-bold text-[#78956A] block">Nama Pasien &amp; Kontak</span> <span class="font-semibold text-[#46571A]" x-text="bookingForm.patient_name"></span> <span class="text-[11px] text-[#78956A] block" x-text="bookingForm.patient_phone"></span> </div> <div> <span class="text-[10px] uppercase font-bold text-[#78956A] block">Alamat Kunjungan</span> <span class="text-[#46571A] line-clamp-2" x-text="bookingForm.address"></span> </div> </div> <template x-if="bookingForm.clinical_notes"> <div class="border-t border-[#78956A]/50 pt-2"> <span class="text-[10px] uppercase font-bold text-[#78956A] block">Catatan Medis Awal:</span> <p class="text-[#46571A] italic" x-text="bookingForm.clinical_notes"></p> </div> </template> </div> <!-- Breakdown Biaya Transparan --> <div class="rounded-2xl border border-[#78956A]/50 overflow-hidden text-xs"> <div class="px-4 py-2.5 bg-[#F9F4EA] font-bold text-[#46571A] flex justify-between items-center"> <span>Komponen Rincian Biaya</span> <span>Tarif Transparan</span> </div> <div class="p-4 space-y-2.5 bg-white"> <div class="flex justify-between items-center text-[#46571A]/85"> <span x-text="'Total Tarif Tindakan (' + (selectedServices.length || 1) + ' Layanan):'"></span> <span class="font-semibold text-[#46571A]" x-text="breakdown.formatted.base_price"></span> </div> <div class="flex justify-between items-center text-[#46571A]/85"> <span class="flex items-center gap-1"> <span>Ongkos Transportasi GPS (1× Kunjungan):</span> <span class="text-[10px] text-[#78956A]" x-text="'(' + bookingForm.distance_km + ' km)'"></span> </span> <span class="font-semibold text-[#46571A]" x-text="breakdown.formatted.transport_fee"></span> </div> <div class="flex justify-between items-center text-[#46571A]/85"> <span>Biaya Layanan Aplikasi (Platform Fee):</span> <span class="font-semibold text-[#46571A]" x-text="breakdown.formatted.platform_fee"></span> </div> <div class="border-t border-[#78956A]/50 pt-3 flex justify-between items-baseline"> <div> <span class="text-xs font-bold uppercase tracking-wider text-[#46571A] block">Total Tagihan</span> <span class="text-[10px] text-[#78956A]">Sudah termasuk PPN &amp; seluruh komponen</span> </div> <span class="text-xl font-extrabold text-[#46571A]" x-text="breakdown.formatted.total_amount"></span> </div> </div> </div> <!-- Info Perlindungan Escrow --> <div class="p-3.5 rounded-2xl bg-[#D1EB8F]/45 border border-[#78956A]/50 text-[#46571A] text-xs flex items-start gap-2.5"> <span class="text-lg"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg></span> <div> <span class="font-bold block">Garansi Perlindungan Rekening Penampung (Escrow)</span> <span class="text-[11px] text-[#46571A] leading-relaxed block mt-0.5"> Pembayaran ditampung di rekening bersama platform dan baru diteruskan kepada perawat setelah kunjungan medis terlaksana dan E-Report telah Anda setujui.
                            </span> </div> </div> </div> <!-- ==================== STEP 4: ORDER CREATED SUCCESS STATE ==================== --> <div x-show="orderSuccess" class="py-6 text-center space-y-4"> <div class="w-16 h-16 rounded-full bg-[#D1EB8F] text-[#46571A] border border-[#78956A] mx-auto flex items-center justify-center shadow-sm"> <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> </div> <div> <span class="text-xs uppercase font-bold tracking-wider text-[#46571A] bg-[#D1EB8F] px-3 py-1 rounded-full border border-[#78956A]"> Pesanan Kunjungan Berhasil Dibuat
                        </span> <h3 class="text-xl font-bold text-[#46571A] mt-2">Pesanan Otomatis Diterima Perawat</h3> <p class="text-xs text-[#78956A] mt-1 max-w-md mx-auto"> Pesanan Anda telah tercatat di sistem CareAtHome dan langsung diterima oleh mitra perawat pilihan Anda. Silakan lanjutkan pembayaran Escrow.
                        </p> </div> <div class="max-w-md mx-auto p-4 rounded-2xl bg-[#F9F4EA] border border-[#78956A]/50 text-left text-xs space-y-2"> <div class="flex justify-between"> <span class="text-[#78956A]">Nomor Pesanan:</span> <span class="font-mono font-bold text-[#46571A]" x-text="createdOrderData?.order_number"></span> </div> <div class="flex justify-between gap-2"> <span class="text-[#78956A] shrink-0">Layanan:</span> <span class="font-semibold text-[#46571A] text-right" x-text="createdOrderData?.service_summary || activeService?.name"></span> </div> <div class="flex justify-between"> <span class="text-[#78956A]">Jadwal:</span> <span class="font-semibold text-[#46571A]" x-text="createdOrderData?.scheduled_date + ' (' + createdOrderData?.scheduled_time + ')'"></span> </div> <div class="flex justify-between"> <span class="text-[#78956A]">Total Biaya:</span> <span class="font-bold text-[#46571A]" x-text="createdOrderData?.price_breakdown?.formatted?.total_amount"></span> </div> <div class="flex justify-between items-center pt-2 border-t border-[#78956A]/30"> <span class="text-[#78956A]">Status Pesanan:</span> <span class="px-2.5 py-0.5 rounded-full bg-[#D1EB8F] border border-[#78956A] text-[#46571A] font-bold text-[11px]"> Diterima Perawat (Siap Bayar)
                            </span> </div> </div> </div> </div> <!-- Modal Footer Controls --> <div class="p-4 sm:p-5 bg-[#F9F4EA] border-t border-[#78956A]/50 flex items-center justify-between shrink-0"> <!-- Left Action --> <div> <button type="button"
                        x-show="bookingStep > 1 && !orderSuccess"
                        @click="prevStep()"
                        class="px-4 py-2.5 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-xs font-bold text-[#46571A] transition flex items-center gap-1.5"> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /> </svg> <span>Kembali</span> </button> <button type="button"
                        x-show="bookingStep === 1 && !orderSuccess"
                        @click="closeBookingModal()"
                        class="px-4 py-2.5 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-xs font-bold text-[#46571A] transition"> Batal
                    </button> </div> <!-- Right Action --> <div> <!-- Step 1 & 2: Tombol Lanjut --> <button type="button"
                        x-show="bookingStep < 3 && !orderSuccess"
                        :disabled="bookingStep === 1 && !isCurrentModalSelectionBookable()"
                        @click="nextStep()"
                        :class="(bookingStep === 1 && !isCurrentModalSelectionBookable())
                            ? 'bg-[#78956A]/30 text-[#78956A] cursor-not-allowed opacity-75'
                            : 'bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] shadow-md shadow-[#78956A]/25 cursor-pointer'"
                        class="px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5"> <span x-text="(bookingStep === 1 && !isCurrentModalSelectionBookable()) ? ' Jam Tidak Tersedia' : 'Lanjut ke Tahap Berikutnya'"></span> <svg x-show="!(bookingStep === 1 && !isCurrentModalSelectionBookable())" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /> </svg> </button> <!-- Step 3: Tombol Konfirmasi Pesanan --> <button type="button"
                        x-show="bookingStep === 3 && !orderSuccess"
                        @click="submitOrder()"
                        :disabled="submittingOrder"
                        class="px-6 py-2.5 rounded-xl bg-[#FF9ABC] hover:bg-[#FF9ABC] disabled:opacity-50 text-[#46571A] text-xs font-bold shadow-md shadow-[#78956A]/25 transition flex items-center gap-2 cursor-pointer"> <span x-show="submittingOrder" class="animate-spin text-sm"><svg class="w-4 h-4 inline-block shrink-0 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span> <span x-text="submittingOrder ? 'Memproses Pesanan...' : 'Konfirmasi &amp; Buat Pesanan'"></span> <svg x-show="!submittingOrder" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /> </svg> </button> <!-- Success State: Tombol Selesai & Ke Jadwal Saya --> <div x-show="orderSuccess" class="flex items-center gap-2"> <a href="{{ route('pasien.pesanan') }}"
                            class="px-5 py-2.5 rounded-xl bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] text-xs font-bold transition flex items-center gap-1.5 shadow-md"> <span>Lihat di Jadwal Saya &amp; Bayar</span> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /> </svg> </a> <button type="button"
                            @click="closeBookingModal()"
                            class="px-4 py-2.5 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-xs font-bold text-[#46571A] transition"> Tutup
                        </button> </div> </div> </div> </div> </div> <!-- 9A. FLOATING COMPARISON BAR --> <div x-show="compareList.length > 0" x-cloak
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-8"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-8"
        class="fixed bottom-0 inset-x-0 z-40 pb-4 px-4"> <div class="max-w-4xl mx-auto bg-[#78956A] rounded-2xl shadow-2xl shadow-[#78956A]/25 border border-[#78956A] p-4 flex items-center justify-between gap-4"> <!-- Left: Selected Items Preview --> <div class="flex items-center gap-3 min-w-0"> <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white shrink-0"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /> </svg> </div> <div class="min-w-0"> <div class="flex items-center gap-2"> <span class="text-white font-bold text-sm">Bandingkan Layanan</span> <span class="px-2 py-0.5 rounded-full bg-white/20 text-white text-[10px] font-black border border-white/20" x-text="compareList.length + '/3'"></span> </div> <div class="flex items-center gap-1.5 mt-1"> <template x-for="cItem in compareList" :key="cItem.id"> <div class="flex items-center gap-1 bg-white/10 backdrop-blur-sm rounded-lg px-2 py-0.5 border border-white/10"> <span class="text-xs" ><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg></span> <span class="text-[10px] text-white/90 font-medium truncate max-w-[80px]" x-text="cItem.name"></span> <button type="button" @click="removeFromCompare(cItem.id)" class="text-white/50 hover:text-white ml-0.5"> <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /> </svg> </button> </div> </template> </div> </div> </div> <!-- Right: Actions --> <div class="flex items-center gap-2 shrink-0"> <button type="button" @click="clearCompare()"
                    class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white/80 hover:text-white text-xs font-bold border border-white/10 transition"> Hapus
                </button> <button type="button" @click="openCompareModal()"
                    :disabled="compareList.length < 2"
                    class="px-4 py-2 rounded-xl bg-white hover:bg-[#D1EB8F]/45 text-[#46571A] text-xs font-extrabold shadow-md transition disabled:opacity-40 disabled:cursor-not-allowed flex items-center gap-1.5"> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /> </svg> <span>Bandingkan Sekarang</span> </button> </div> </div> </div> <!-- 9B. MODAL: PERBANDINGAN LAYANAN SIDE-BY-SIDE --> <div x-show="compareModalOpen" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-[#46571A]/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"> <div @click.away="compareModalOpen = false"
            class="bg-white rounded-3xl w-full shadow-2xl border border-[#78956A]/50 overflow-hidden text-[#46571A] flex flex-col"
            :class="compareList.length === 3 ? 'max-w-5xl' : 'max-w-3xl'"
            style="max-height: 92vh;"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"> <!-- Modal Header --> <div class="px-6 py-5 bg-[#78956A] text-[#F9F4EA] flex items-center justify-between shrink-0"> <div class="flex items-center gap-3"> <div class="w-11 h-11 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center"> <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /> </svg> </div> <div> <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-[#FF9ABC] border border-white/20 text-[#F9F4EA]"> Perbandingan Layanan
                        </span> <h3 class="text-lg font-bold tracking-tight mt-0.5">Bandingkan <span x-text="compareList.length"></span> Layanan Medis</h3> </div> </div> <button type="button" @click="compareModalOpen = false" class="text-[#F9F4EA] hover:text-white p-1 rounded-xl hover:bg-white/10 transition"> <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> </svg> </button> </div> <!-- Comparison Table Body --> <div class="overflow-y-auto overflow-x-auto grow"> <table class="w-full text-xs"> <!-- Row: Service Name & Emoji --> <thead> <tr class="bg-[#F9F4EA] border-b border-[#78956A]/50"> <th class="text-left px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-[#78956A] w-36 sticky left-0 bg-[#F9F4EA] z-10">Atribut</th> <template x-for="cItem in compareList" :key="cItem.id"> <th class="text-center px-4 py-3 min-w-[180px]"> <div class="flex flex-col items-center gap-1.5"> <div class="w-12 h-12 rounded-2xl bg-[#D1EB8F]/45 border border-[#78956A]/50 flex items-center justify-center text-2xl"> <span ><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg></span> </div> <span class="font-bold text-sm text-[#46571A] leading-tight" x-text="cItem.name"></span> <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#D1EB8F]/45 text-[#46571A] border border-[#78956A]/50" x-text="cItem.category"></span> </div> </th> </template> </tr> </thead> <tbody class="divide-y divide-[#78956A]/30"> <!-- Row: Plafon Tarif --> <tr class="hover:bg-[#F9F4EA]"> <td class="px-4 py-3 font-bold text-[#46571A]/85 sticky left-0 bg-white z-10"> <div class="flex items-center gap-1.5"> <span class="text-[#78956A]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg></span> Plafon Tarif
                                </div> </td> <template x-for="cItem in compareList" :key="'price-'+cItem.id"> <td class="px-4 py-3 text-center"> <span class="text-base font-extrabold" x-text="cItem.formatted_price"
                                        :class="cItem.price == getLowestComparePrice() ? 'text-[#46571A]' : 'text-[#46571A]'"></span> <template x-if="cItem.price == getLowestComparePrice() && compareList.length > 1"> <span class="block text-[10px] font-bold text-[#78956A] mt-0.5"> Termurah</span> </template> </td> </template> </tr> <!-- Row: Estimasi Durasi --> <tr class="hover:bg-[#F9F4EA]"> <td class="px-4 py-3 font-bold text-[#46571A]/85 sticky left-0 bg-white z-10"> <div class="flex items-center gap-1.5"> <span class="text-[#78956A]"></span> Durasi
                                </div> </td> <template x-for="cItem in compareList" :key="'dur-'+cItem.id"> <td class="px-4 py-3 text-center"> <span class="font-semibold text-[#46571A]" x-text="cItem.estimated_duration"></span> <template x-if="cItem.estimated_duration_minutes == getShortestCompareDuration() && compareList.length > 1"> <span class="block text-[10px] font-bold text-[#78956A] mt-0.5"> Tercepat</span> </template> </td> </template> </tr> <!-- Row: Deskripsi --> <tr class="hover:bg-[#F9F4EA]"> <td class="px-4 py-3 font-bold text-[#46571A]/85 sticky left-0 bg-white z-10"> <div class="flex items-center gap-1.5"> <span class="text-[#78956A]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg></span> Deskripsi
                                </div> </td> <template x-for="cItem in compareList" :key="'desc-'+cItem.id"> <td class="px-4 py-3 text-left"> <p class="text-[#46571A]/85 leading-relaxed line-clamp-4" x-text="cItem.description"></p> </td> </template> </tr> <!-- Row: Indikasi Medis --> <tr class="hover:bg-[#D1EB8F]/45"> <td class="px-4 py-3 font-bold text-[#46571A]/85 sticky left-0 bg-white z-10"> <div class="flex items-center gap-1.5"> <span class="text-[#78956A]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></span> Indikasi
                                </div> </td> <template x-for="cItem in compareList" :key="'ind-'+cItem.id"> <td class="px-4 py-3 text-left"> <p class="text-[#46571A] leading-relaxed text-[11px]" x-text="cItem.indications || 'Sesuai asesmen perawat'"></p> </td> </template> </tr> <!-- Row: Kontraindikasi --> <tr class="hover:bg-[#FF9ABC]/25"> <td class="px-4 py-3 font-bold text-[#46571A]/85 sticky left-0 bg-white z-10"> <div class="flex items-center gap-1.5"> <span class="text-[#46571A]"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg></span> Kontra&shy;indikasi
                                </div> </td> <template x-for="cItem in compareList" :key="'contra-'+cItem.id"> <td class="px-4 py-3 text-left"> <p class="text-[#46571A] leading-relaxed text-[11px]" x-text="cItem.contraindications || 'Tidak untuk emergency ICU/UGD'"></p> </td> </template> </tr> <!-- Row: Termasuk Dalam Layanan --> <tr class="hover:bg-[#F9F4EA]"> <td class="px-4 py-3 font-bold text-[#46571A]/85 align-top sticky left-0 bg-white z-10"> <div class="flex items-center gap-1.5"> <span class="text-[#78956A]"></span> Inklusi
                                </div> </td> <template x-for="cItem in compareList" :key="'inc-'+cItem.id"> <td class="px-4 py-3 align-top"> <div class="space-y-1"> <template x-for="(inc, idx) in (cItem.inclusions || []).slice(0, 5)" :key="idx"> <div class="flex items-start gap-1 text-[11px] text-[#46571A]"> <span class="text-[#78956A] font-bold shrink-0"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></span> <span x-text="inc"></span> </div> </template> <template x-if="(cItem.inclusions || []).length > 5"> <span class="text-[10px] text-[#78956A] font-semibold">+<span x-text="cItem.inclusions.length - 5"></span> lainnya</span> </template> <template x-if="!cItem.inclusions || cItem.inclusions.length === 0"> <span class="text-[11px] text-[#78956A] italic">Tidak tersedia</span> </template> </div> </td> </template> </tr> </tbody> </table> </div> <!-- Modal Footer --> <div class="p-4 sm:p-5 bg-[#F9F4EA] border-t border-[#78956A]/50 flex items-center justify-between gap-3 shrink-0"> <button type="button" @click="compareModalOpen = false" class="px-4 py-2.5 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-xs font-bold text-[#46571A] transition"> Tutup Perbandingan
                </button> <div class="flex items-center gap-2"> <button type="button" @click="clearCompare(); compareModalOpen = false" class="px-3 py-2.5 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-xs font-bold text-[#78956A] transition"> Hapus Semua
                    </button> <button type="button" @click="bookCheapestFromCompare()" class="px-5 py-2.5 rounded-xl bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] text-xs font-bold shadow-md shadow-[#78956A]/25 transition flex items-center gap-1.5"> <span>Pesan yang Termurah</span> <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /> </svg> </button> </div> </div> </div> </div> <!-- 9C. MODAL: LIHAT JADWAL HARIAN PERAWAT (SENIN - MINGGU WIB) --> <div x-show="scheduleModalOpen" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-[#46571A]/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6"> <div @click.away="scheduleModalOpen = false"
            class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-[#78956A]/50 overflow-hidden text-[#46571A]"> <div class="px-6 py-5 bg-[#78956A] text-[#F9F4EA] flex items-center justify-between"> <div class="flex items-center gap-3"> <div class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center font-extrabold text-sm"
                        x-text="scheduleModalNurse?.name ? scheduleModalNurse.name.substring(0, 2).toUpperCase() : 'NS'"></div> <div> <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-[#FF9ABC] border border-[#78956A] text-[#F9F4EA]"> Jadwal Operasional Harian (WIB)
                        </span> <h3 class="text-base sm:text-lg font-extrabold mt-0.5" x-text="scheduleModalNurse?.name"></h3> <p class="text-xs text-[#F9F4EA]" x-text="(scheduleModalNurse?.specialization || 'Perawat Homecare') + ' • ' + (scheduleModalNurse?.formatted_distance_short || '')"></p> </div> </div> <button type="button" @click="scheduleModalOpen = false" class="text-[#F9F4EA] hover:text-white p-1.5 rounded-xl hover:bg-white/10 transition"></button> </div> <div class="p-6 space-y-3 max-h-[65vh] overflow-y-auto"> <p class="text-xs text-[#46571A]/85"> Berikut adalah daftar jam kerja harian perawat ini dalam Zona Waktu Indonesia Barat (WIB). Klik salah satu jam pada hari aktif untuk memesan:
                </p> <div class="divide-y divide-[#78956A]/30 rounded-2xl border border-[#78956A]/50 overflow-hidden"> <template x-for="sch in (scheduleModalNurse?.schedules || [])" :key="sch.day_of_week"> <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs bg-white hover:bg-[#F9F4EA]"> <span class="font-extrabold text-[#46571A] w-24 shrink-0" x-text="sch.day_name"></span> <div class="flex flex-wrap items-center justify-end gap-1.5"> <template x-if="sch.is_active && Array.isArray(sch.time_slots) && sch.time_slots.length > 0"> <template x-for="slot in sch.time_slots" :key="sch.day_of_week + '-' + slot"> <span class="px-2.5 py-1 rounded-lg bg-[#D1EB8F]/45 text-[#46571A] border border-[#78956A]/50 font-mono font-bold text-[11px]"
                                            x-text="' ' + slot + ' WIB'"></span> </template> </template> <template x-if="sch.is_active && (!Array.isArray(sch.time_slots) || sch.time_slots.length === 0)"> <span class="px-2.5 py-1 rounded-lg bg-[#D1EB8F]/45 text-[#46571A] border border-[#78956A]/50 font-bold"
                                        x-text="sch.start_time + ' - ' + sch.end_time + ' WIB'"></span> </template> <span x-show="!sch.is_active" class="px-2.5 py-1 rounded-lg bg-[#F9F4EA] text-[#78956A] font-semibold"> Libur / Tidak Praktik
                                </span> </div> </div> </template> </div> </div> <div class="p-4 bg-[#F9F4EA] border-t border-[#78956A]/50 flex items-center justify-between gap-3"> <button type="button" @click="scheduleModalOpen = false"
                    class="px-4 py-2 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-xs font-bold text-[#46571A] transition"> Tutup
                </button> <button type="button"
                    @click="scheduleModalOpen = false; openNurseBookingFromScheduleModal(scheduleModalNurse)"
                    class="px-5 py-2.5 rounded-xl bg-[#FF9ABC] hover:bg-[#78956A] text-[#46571A] text-xs font-bold shadow-sm transition cursor-pointer"> Pilih Jam Tersedia &amp; Pesan &rarr;
                </button> </div> </div> </div>

    <!-- 8.5 MODAL: TENTUKAN TITIK RUMAH PASIEN DI PETA -->
    <div x-show="patientMapPickerOpen" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-[#46571A]/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6">
        <div @click.away="patientMapPickerOpen = false"
            class="bg-[#FFFDF9] rounded-3xl max-w-2xl w-full shadow-2xl border border-[#78956A] overflow-hidden text-[#46571A] flex flex-col">
            <div class="px-6 py-4 bg-[#78956A] text-[#F9F4EA] flex items-center justify-between">
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#D1EB8F]">Kalibrasi Lokasi Rumah Pasien</span>
                    <h3 class="text-base font-bold mt-0.5">Tentukan Titik Lokasi Asli Rumah Anda</h3>
                </div>
                <button type="button" @click="patientMapPickerOpen = false" class="p-1.5 rounded-xl hover:bg-white/10 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="text" x-model="addressSearchQuery" @keydown.enter.prevent="searchAddressOnMap('picker')"
                        placeholder="Ketik alamat rumah / jalan / kecamatan (mis: Ketintang Surabaya)..."
                        class="flex-1 px-3.5 py-2 rounded-xl border border-[#78956A] bg-[#FFFDF9] text-xs text-[#46571A]" />
                    <button type="button" @click="searchAddressOnMap('picker')" :disabled="searchingAddress"
                        class="px-4 py-2 rounded-xl bg-[#78956A] hover:bg-[#D1EB8F] text-[#F9F4EA] hover:text-[#46571A] font-bold transition cursor-pointer">
                        <span x-text="searchingAddress ? 'Mencari...' : 'Cari Alamat'"></span>
                    </button>
                    <button type="button" @click="detectPickerGps()"
                        class="px-4 py-2 rounded-xl bg-[#D1EB8F] hover:bg-[#FF9ABC] text-[#46571A] border border-[#78956A] font-bold transition cursor-pointer">
                        GPS Saya
                    </button>
                </div>
                <div id="patientPickerLeafletMap" class="w-full h-64 rounded-2xl border border-[#78956A] z-0"></div>
                <div class="flex items-center justify-between text-[11px] text-[#78956A]">
                    <span>Klik di peta atau geser pin ke posisi rumah asli Anda.</span>
                    <span class="font-mono font-bold text-[#46571A]" x-text="(patientPickerLat ?? '-') + ', ' + (patientPickerLng ?? '-')"></span>
                </div>
            </div>
            <div class="px-6 py-4 bg-[#F9F4EA] border-t border-[#78956A]/30 flex items-center justify-end gap-2">
                <button type="button" @click="patientMapPickerOpen = false"
                    class="px-4 py-2 rounded-xl border border-[#78956A] bg-[#FFFDF9] text-xs font-bold text-[#46571A] cursor-pointer">Batal</button>
                <button type="button" @click="savePatientMapPicker()"
                    class="px-5 py-2 rounded-xl bg-[#FF9ABC] hover:bg-[#D1EB8F] text-[#46571A] border border-[#78956A] text-xs font-bold shadow-sm cursor-pointer">Simpan Titik Rumah &amp; Hitung Ulang Jarak</button>
            </div>
        </div>
    </div>

    <!-- 9. FOOTER --> <footer class="mt-auto border-t border-[#78956A]/50 bg-white py-6"> <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-[#78956A]"> CareAtHome Health-Tech Platform &copy; 2026. Platform Layanan Keperawatan On-Demand Terstandar Kemenkes RI (Zona Waktu WIB).
        </div> </footer> <!-- Alpine App Logic for Instant Filtering, Search, and Multi-Step Booking --> <script> function patientCatalogApp() {
            const today = @json(now('Asia/Jakarta')->toDateString());

            return {
                rawServices: @json($services),
                availableCategories: @json($categories),
                filteredServices: [],
                search: @json($currentSearch ?? ''),
                selectedCategory: @json($currentCategory ?? 'Semua'),
                sortBy: @json($currentSort ?? 'nama_asc'),
                priceBracket: @json($currentPriceBracket ?? 'all'),
                detailModalOpen: false,
                bookingModalOpen: false,
                compareModalOpen: false,
                nurseServicePickerOpen: false,
                scheduleModalOpen: false,
                patientMapPickerOpen: false,
                patientPickerMap: null,
                patientPickerMarker: null,
                patientPickerLat: null,
                patientPickerLng: null,
                addressSearchQuery: '',
                searchingAddress: false,
                scheduleModalNurse: null,
                pickerNurse: null,
                compareList: [],
                activeService: null,
                selectedServices: [],
                currentWibClock: @json(now('Asia/Jakarta')->format('H:i') . ' WIB'),

                // State Booking & Penjadwalan
                bookingStep: 1,
                todayDate: today,
                submittingOrder: false,
                orderSuccess: false,
                createdOrderData: null,
                errorMessage: '',
                detectingLocation: false,
                uploadedPhotoFile: null,

                // Mitra Perawat & Rekomendasi Cerdas State
                patientLat: {{ $userLat ? (float) $userLat : 'null' }},
                patientLng: {{ $userLng ? (float) $userLng : 'null' }},
                hasPatientLocation: {{ $hasPatientCoords ? 'true' : 'false' }},
                nearbyNurses: @json($onlineNurses ?? []),
                recommendations: @json($recommendations ?? ['nearest_times_today' => [], 'next_days' => [], 'popular_nurses' => []]),
                availableNursesCount: {{ (int) ($availableNursesCount ?? count($onlineNurses ?? [])) }},
                showSmartRecommendations: false,
                loadingNurses: false,
                nurseError: false,
                nurseErrorMessage: '',
                selectedNurse: null,

                bookingForm: {
                    booking_type: 'now',
                    nurse_id: null,
                    scheduled_date: today,
                    scheduled_time: '08:00 - 10:00',
                    patient_name: @json(auth()->user()?->name ?? 'Pasien CareAtHome'),
                    patient_phone: '081234567890',
                    address: '',
                    latitude: {{ $userLat ? (float) $userLat : 'null' }},
                    longitude: {{ $userLng ? (float) $userLng : 'null' }},
                    distance_km: 0.5,
                    clinical_notes: '',
                },

                breakdown: {
                    base_price: 0,
                    distance_km: 0.5,
                    transport_fee: 10000,
                    platform_fee: 5000,
                    total_amount: 15000,
                    formatted: {
                        base_price: 'Rp 0',
                        transport_fee: 'Rp 10.000',
                        platform_fee: 'Rp 5.000',
                        total_amount: 'Rp 15.000',
                    }
                },

                map: null,
                marker: null,

                initData() {
                    window.catalogAppInstance = this;
                    this.filterServices();
                    this.updateWibClock();
                    setInterval(() => this.updateWibClock(), 15000);

                    // Cek lokasi tersimpan di localStorage browser
                    const savedLat = localStorage.getItem('careathome_patient_lat');
                    const savedLng = localStorage.getItem('careathome_patient_lng');
                    if (this.patientLat === null && savedLat && savedLng) {
                        this.patientLat = parseFloat(savedLat);
                        this.patientLng = parseFloat(savedLng);
                        this.hasPatientLocation = true;
                        this.bookingForm.latitude = this.patientLat;
                        this.bookingForm.longitude = this.patientLng;
                    }

                    // Render langsung kartu awal jika sudah ada dari SSR
                    if (Array.isArray(this.nearbyNurses)) {
                        window.__nearbyNursesCache = this.nearbyNurses;
                        renderNurseCards(this.nearbyNurses);
                    }

                    // Muat perawat terdekat via AJAX
                    this.fetchNearbyNurses(this.nearbyNurses.length === 0);

                    // Auto-refresh koordinat GPS asli pasien saat halaman dibuka
                    this.autoDetectLocationOnLoad();

                    // Polling real-time background setiap 60 detik
                    setInterval(() => {
                        if (!this.loadingNurses && !this.bookingModalOpen) {
                            this.fetchNearbyNurses(false);
                        }
                    }, 60000);
                },

                autoDetectLocationOnLoad() {
                    if (!navigator.geolocation) return;
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            const lat = parseFloat(pos.coords.latitude.toFixed(6));
                            const lng = parseFloat(pos.coords.longitude.toFixed(6));
                            const changed = this.patientLat === null ||
                                Math.abs(this.patientLat - lat) > 0.0005 ||
                                Math.abs(this.patientLng - lng) > 0.0005;
                            this.patientLat = lat;
                            this.patientLng = lng;
                            this.hasPatientLocation = true;
                            this.bookingForm.latitude = lat;
                            this.bookingForm.longitude = lng;
                            localStorage.setItem('careathome_patient_lat', lat);
                            localStorage.setItem('careathome_patient_lng', lng);
                            const labelEl = document.getElementById('selected-location-label');
                            if (labelEl) labelEl.textContent = 'Lokasi GPS Asli';
                            if (changed) {
                                this.fetchNearbyNurses(false);
                            }
                        },
                        () => {
                            // Diam-diam gunakan lokasi tersimpan / fallback jika izin GPS belum diberikan
                        },
                        { enableHighAccuracy: true, timeout: 6000, maximumAge: 0 }
                    );
                },

                openPatientMapPicker() {
                    this.patientPickerLat = this.patientLat ?? -7.3144;
                    this.patientPickerLng = this.patientLng ?? 112.7304;
                    this.patientMapPickerOpen = true;
                    this.$nextTick(() => {
                        if (typeof L === 'undefined') return;
                        if (!this.patientPickerMap) {
                            this.patientPickerMap = L.map('patientPickerLeafletMap').setView([this.patientPickerLat, this.patientPickerLng], 15);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '&copy; OpenStreetMap'
                            }).addTo(this.patientPickerMap);
                            this.patientPickerMarker = L.marker([this.patientPickerLat, this.patientPickerLng], { draggable: true }).addTo(this.patientPickerMap);
                            this.patientPickerMarker.on('dragend', (e) => {
                                const pos = e.target.getLatLng();
                                this.patientPickerLat = parseFloat(pos.lat.toFixed(6));
                                this.patientPickerLng = parseFloat(pos.lng.toFixed(6));
                            });
                            this.patientPickerMap.on('click', (e) => {
                                this.patientPickerMarker.setLatLng(e.latlng);
                                this.patientPickerLat = parseFloat(e.latlng.lat.toFixed(6));
                                this.patientPickerLng = parseFloat(e.latlng.lng.toFixed(6));
                            });
                        } else {
                            this.patientPickerMap.setView([this.patientPickerLat, this.patientPickerLng], 15);
                            if (this.patientPickerMarker) {
                                this.patientPickerMarker.setLatLng([this.patientPickerLat, this.patientPickerLng]);
                            }
                            setTimeout(() => this.patientPickerMap.invalidateSize(), 120);
                        }
                    });
                },

                detectPickerGps() {
                    if (!navigator.geolocation) {
                        showLocationToast('Browser tidak mendukung GPS.', 'warning');
                        return;
                    }
                    showLocationToast('Mendeteksi koordinat GPS asli...', 'info');
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            this.patientPickerLat = parseFloat(pos.coords.latitude.toFixed(6));
                            this.patientPickerLng = parseFloat(pos.coords.longitude.toFixed(6));
                            if (this.patientPickerMap && this.patientPickerMarker) {
                                this.patientPickerMap.setView([this.patientPickerLat, this.patientPickerLng], 16);
                                this.patientPickerMarker.setLatLng([this.patientPickerLat, this.patientPickerLng]);
                            }
                            showLocationToast('Koordinat GPS asli ditemukan.', 'success');
                        },
                        (err) => {
                            showLocationToast('Gagal membaca GPS: ' + (err.message || 'Izin ditolak'), 'warning');
                        },
                        { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
                    );
                },

                savePatientMapPicker() {
                    if (this.patientPickerLat !== null && this.patientPickerLng !== null) {
                        this.setManualLocation(this.patientPickerLat, this.patientPickerLng, 'Titik Rumah Saya');
                    }
                    this.patientMapPickerOpen = false;
                },

                async searchAddressOnMap(mode = 'booking') {
                    const q = (this.addressSearchQuery || '').trim();
                    if (!q) return;
                    this.searchingAddress = true;
                    try {
                        const url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=${encodeURIComponent(q)}`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            const lat = parseFloat(parseFloat(data[0].lat).toFixed(6));
                            const lng = parseFloat(parseFloat(data[0].lon).toFixed(6));
                            if (mode === 'picker') {
                                this.patientPickerLat = lat;
                                this.patientPickerLng = lng;
                                if (this.patientPickerMap && this.patientPickerMarker) {
                                    this.patientPickerMap.setView([lat, lng], 16);
                                    this.patientPickerMarker.setLatLng([lat, lng]);
                                }
                            } else {
                                if (!this.bookingForm.address || this.bookingForm.address.trim().length < 5) {
                                    this.bookingForm.address = data[0].display_name;
                                }
                                if (this.map && this.marker) {
                                    this.map.setView([lat, lng], 16);
                                    this.marker.setLatLng([lat, lng]);
                                }
                                this.updateLocation(lat, lng);
                            }
                            showLocationToast('Lokasi alamat ditemukan di peta.', 'success');
                        } else {
                            showLocationToast('Alamat tidak ditemukan. Coba kata kunci jalan/kecamatan/kota.', 'warning');
                        }
                    } catch (e) {
                        showLocationToast('Gagal mencari alamat di peta.', 'warning');
                    } finally {
                        this.searchingAddress = false;
                    }
                },

                updateWibClock() {
                    try {
                        const fmt = new Intl.DateTimeFormat('id-ID', {
                            timeZone: 'Asia/Jakarta',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false
                        }).format(new Date()).replace('.', ':');
                        this.currentWibClock = `${fmt} WIB`;
                    } catch (e) {}
                },

                setBookingMode(mode) {
                    this.bookingForm.booking_type = mode;
                    if (mode === 'now') {
                        this.bookingForm.scheduled_date = this.todayDate;
                    } else if (!this.bookingForm.scheduled_time || this.bookingForm.scheduled_time.includes('WIB')) {
                        const opts = this.getCatalogTimeOptions();
                        this.bookingForm.scheduled_time = opts.length > 0 ? opts[0].value : '08:00 - 10:00';
                    }
                    this.fetchNearbyNurses(true);
                },

                getCatalogTimeOptions() {
                    const map = new Map();
                    const defaultRanges = [
                        { time: '08:00', value: '08:00 - 10:00', label: '08:00 - 10:00 WIB (Pagi)' },
                        { time: '10:00', value: '10:00 - 12:00', label: '10:00 - 12:00 WIB (Menjelang Siang)' },
                        { time: '13:00', value: '13:00 - 15:00', label: '13:00 - 15:00 WIB (Siang)' },
                        { time: '15:00', value: '15:00 - 17:00', label: '15:00 - 17:00 WIB (Sore)' },
                        { time: '19:00', value: '19:00 - 21:00', label: '19:00 - 21:00 WIB (Malam)' },
                        { time: '21:00', value: '21:00 - 23:00', label: '21:00 - 23:00 WIB (Malam)' },
                    ];
                    defaultRanges.forEach(r => map.set(r.value, r));

                    if (Array.isArray(this.nearbyNurses)) {
                        this.nearbyNurses.forEach(n => {
                            if (Array.isArray(n.slot_details_for_date)) {
                                n.slot_details_for_date.forEach(sd => {
                                    if (sd.range && !map.has(sd.range)) {
                                        map.set(sd.range, {
                                            time: sd.time,
                                            value: sd.range,
                                            label: `${sd.range} WIB`,
                                        });
                                    }
                                });
                            }
                        });
                    }

                    return Array.from(map.values()).sort((a, b) => a.time.localeCompare(b.time));
                },

                canBookNowForModal() {
                    if (this.selectedNurse) {
                        return this.selectedNurse.can_book_now !== false;
                    }
                    if (Array.isArray(this.nearbyNurses) && this.nearbyNurses.length > 0) {
                        return this.nearbyNurses.some(n => n.can_book_now !== false);
                    }
                    return true;
                },

                getModalSlotDetails() {
                    if (this.selectedNurse && Array.isArray(this.selectedNurse.slot_details_for_date)) {
                        return this.selectedNurse.slot_details_for_date;
                    }
                    // Gabungkan slot dari semua perawat jika belum memilih perawat spesifik
                    const slotMap = new Map();
                    if (Array.isArray(this.nearbyNurses)) {
                        this.nearbyNurses.forEach(n => {
                            if (Array.isArray(n.slot_details_for_date)) {
                                n.slot_details_for_date.forEach(sd => {
                                    if (!slotMap.has(sd.range)) {
                                        slotMap.set(sd.range, { ...sd });
                                    } else {
                                        const existing = slotMap.get(sd.range);
                                        if (sd.is_available) {
                                            existing.is_available = true;
                                            existing.is_booked = false;
                                        }
                                    }
                                });
                            }
                        });
                    }
                    return Array.from(slotMap.values()).sort((a, b) => a.time.localeCompare(b.time));
                },

                isCurrentModalSelectionBookable() {
                    if (this.bookingForm.booking_type === 'now') {
                        return this.canBookNowForModal();
                    }
                    const slots = this.getModalSlotDetails();
                    if (slots.length === 0) {
                        return false;
                    }
                    const currentRange = (this.bookingForm.scheduled_time || '').trim();
                    const matched = slots.find(s => s.range === currentRange || currentRange.startsWith(s.time));
                    if (!matched) {
                        return false;
                    }
                    return Boolean(matched.is_available);
                },

                getModalUnbookableReason() {
                    if (this.bookingForm.booking_type === 'now') {
                        return this.selectedNurse?.book_now_reason
                            || 'Perawat tidak tersedia atau sedang melayani pesanan pasien lain pada jam real-time saat ini. Silakan gunakan Pesan Untuk Nanti.';
                    }
                    const slots = this.getModalSlotDetails();
                    if (slots.length === 0) {
                        return 'Perawat sedang libur atau tidak memiliki jam kerja aktif pada tanggal ini. Silakan pilih tanggal kunjungan lain.';
                    }
                    const currentRange = (this.bookingForm.scheduled_time || '').trim();
                    const matched = slots.find(s => s.range === currentRange || currentRange.startsWith(s.time));
                    if (matched && matched.is_booked) {
                        return (matched.booked_reason || 'Jam ini sudah dipesan oleh pasien lain') + '. Silakan pilih jam lain yang masih tersedia.';
                    }
                    if (matched && matched.is_past) {
                        return 'Jam perawatan ini sudah terlewat pada hari ini (Waktu Real-Time WIB). Silakan pilih jam berikutnya atau tanggal besok.';
                    }
                    return 'Silakan pilih salah satu jam kerja yang berstatus Tersedia (warna hijau).';
                },

                switchToScheduledInModal() {
                    this.bookingForm.booking_type = 'scheduled';
                    const slots = this.getModalSlotDetails();
                    const firstAvail = slots.find(s => s.is_available);
                    if (firstAvail) {
                        this.bookingForm.scheduled_time = firstAvail.range;
                    } else if (slots.length > 0) {
                        this.bookingForm.scheduled_time = slots[0].range;
                    }
                    this.onModalDateOrTimeChange();
                },

                async onModalDateOrTimeChange() {
                    await this.fetchNearbyNurses(false);
                    if (this.bookingForm.booking_type === 'scheduled') {
                        const slots = this.getModalSlotDetails();
                        const currentRange = (this.bookingForm.scheduled_time || '').trim();
                        const matched = slots.find(s => s.range === currentRange || currentRange.startsWith(s.time));
                        if (!matched || !matched.is_available) {
                            const firstAvail = slots.find(s => s.is_available);
                            if (firstAvail && firstAvail.range !== this.bookingForm.scheduled_time) {
                                this.bookingForm.scheduled_time = firstAvail.range;
                                await this.fetchNearbyNurses(false);
                            }
                        }
                    }
                },

                openNurseBookingFromScheduleModal(nurse) {
                    if (!nurse) return;
                    if (nurse.is_available_for_slot === false) {
                        const availSlots = Array.isArray(nurse.slot_details_for_date)
                            ? nurse.slot_details_for_date.filter(s => s.is_available)
                            : [];
                        if (availSlots.length > 0) {
                            this.bookingForm.booking_type = 'scheduled';
                            this.bookingForm.scheduled_time = availSlots[0].range;
                        }
                    }
                    this.openNurseServicePicker(nurse);
                },

                applyRecommendedSlot(dateStr, slotStr) {
                    this.bookingForm.booking_type = 'scheduled';
                    this.bookingForm.scheduled_date = dateStr;
                    this.bookingForm.scheduled_time = slotStr;
                    showLocationToast(` Jadwal disesuaikan ke ${dateStr} (${slotStr} WIB)`, 'success');
                    this.fetchNearbyNurses(true);
                },

                openNurseScheduleModal(nurse) {
                    this.scheduleModalNurse = nurse;
                    this.scheduleModalOpen = true;
                },

                selectPresetLocation(el) {
                    if (!el) return;
                    const lat = el.getAttribute('data-lat') || el.dataset.lat;
                    const lng = el.getAttribute('data-lng') || el.dataset.lng;
                    const label = el.getAttribute('data-label') || el.dataset.label || el.innerText.trim();
                    if (lat && lng) {
                        this.setManualLocation(parseFloat(lat), parseFloat(lng), label);
                    }
                },

                setManualLocation(lat, lng, label = '') {
                    this.patientLat = parseFloat(lat);
                    this.patientLng = parseFloat(lng);
                    this.hasPatientLocation = true;
                    this.bookingForm.latitude = this.patientLat;
                    this.bookingForm.longitude = this.patientLng;
                    localStorage.setItem('careathome_patient_lat', this.patientLat);
                    localStorage.setItem('careathome_patient_lng', this.patientLng);

                    const labelEl = document.getElementById('selected-location-label');
                    if (labelEl && label) {
                        labelEl.textContent = label;
                    }

                    showLocationToast(` Titik acuan diubah ke: ${label || (lat + ', ' + lng)}`, 'info');
                    this.fetchNearbyNurses(true);
                },

                async fetchNearbyNurses(showLoading = true) {
                    const loadingState = document.getElementById('nurse-loading-state');
                    const errorState = document.getElementById('nurse-error-state');

                    if (showLoading && (!this.nearbyNurses || this.nearbyNurses.length === 0)) {
                        this.loadingNurses = true;
                        if (loadingState) loadingState.classList.remove('hidden');
                    }
                    this.nurseError = false;
                    this.nurseErrorMessage = '';
                    if (errorState) errorState.classList.add('hidden');

                    try {
                        const effectiveLat = this.patientLat !== null ? this.patientLat : -7.3144;
                        const effectiveLng = this.patientLng !== null ? this.patientLng : 112.7304;
                        const bType = this.bookingForm.booking_type || 'now';
                        const sDate = this.bookingForm.scheduled_date || this.todayDate;
                        const sTime = this.bookingForm.scheduled_time || '08:00 - 10:00';

                        const url = `/api/v1/perawat/terdekat?lat=${encodeURIComponent(effectiveLat)}&lng=${encodeURIComponent(effectiveLng)}&booking_type=${encodeURIComponent(bType)}&scheduled_date=${encodeURIComponent(sDate)}&scheduled_time=${encodeURIComponent(sTime)}`;

                        const res = await fetch(url, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        const json = await res.json();
                        if (res.ok && (json.status === 'success' || json.success === true)) {
                            const list = json.data || [];
                            this.nearbyNurses = list;
                            window.__nearbyNursesCache = list;
                            if (this.selectedNurse) {
                                const updatedSelected = list.find(n => (n.nurse_id == this.selectedNurse.nurse_id || n.id == this.selectedNurse.id));
                                if (updatedSelected) {
                                    this.selectedNurse = updatedSelected;
                                }
                            }
                            if (json.recommendations) {
                                this.recommendations = json.recommendations;
                            }
                            if (json.meta) {
                                this.availableNursesCount = typeof json.meta.available_count === 'number'
                                    ? json.meta.available_count
                                    : list.filter(n => n.is_available_for_slot !== false).length;
                                if (typeof json.meta.has_patient_location !== 'undefined') {
                                    this.hasPatientLocation = Boolean(json.meta.has_patient_location);
                                }
                            }
                            renderNurseCards(list);
                        } else {
                            throw new Error(json.message || 'Gagal memuat mitra perawat.');
                        }
                    } catch (e) {
                        console.warn('Gagal memuat perawat:', e);
                        this.nurseError = true;
                        this.nurseErrorMessage = e.message || 'Koneksi terputus saat memuat mitra perawat.';
                        if (errorState) {
                            errorState.classList.remove('hidden');
                            const msgEl = document.getElementById('nurse-error-message');
                            if (msgEl) msgEl.textContent = this.nurseErrorMessage;
                        }
                    } finally {
                        this.loadingNurses = false;
                        if (loadingState) loadingState.classList.add('hidden');
                    }
                },

                requestBrowserLocation() {
                    this.loadingNurses = true;
                    this.nurseError = false;
                    showLocationToast(' Meminta deteksi GPS dari browser...', 'info');

                    const detectBtn = document.getElementById('btn-detect-gps');
                    if (detectBtn) {
                        detectBtn.classList.add('opacity-75');
                    }

                    if (!navigator.geolocation) {
                        showLocationToast(' Browser tidak mendukung GPS. Menggunakan titik acuan Surabaya Selatan.', 'warning');
                        this.setManualLocation(-7.3144, 112.7304, 'Surabaya Selatan');
                        if (detectBtn) detectBtn.classList.remove('opacity-75');
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            const lat = parseFloat(pos.coords.latitude.toFixed(6));
                            const lng = parseFloat(pos.coords.longitude.toFixed(6));
                            showLocationToast(` GPS Terdeteksi: ${lat}, ${lng}`, 'success');
                            this.setManualLocation(lat, lng, 'Lokasi GPS Presisi');
                            if (detectBtn) detectBtn.classList.remove('opacity-75');
                        },
                        (err) => {
                            console.warn('GPS browser ditolak/timeout di localhost:', err.message);
                            showLocationToast(' Izin GPS tidak aktif / diblokir. Menggunakan acuan Surabaya Selatan.', 'info');
                            this.setManualLocation(-7.3144, 112.7304, 'Surabaya Selatan');
                            if (detectBtn) detectBtn.classList.remove('opacity-75');
                        },
                        { enableHighAccuracy: true, timeout: 6000, maximumAge: 60000 }
                    );
                },

                openNurseServicePicker(nurse) {
                    this.selectedNurse = nurse;
                    this.bookingForm.nurse_id = nurse.nurse_id;
                    if (nurse.distance_km !== undefined && nurse.distance_km !== null) {
                        this.bookingForm.distance_km = parseFloat(nurse.distance_km);
                    }
                    if (this.bookingForm.latitude === null || this.bookingForm.latitude === -6.2088) {
                        this.bookingForm.latitude = this.patientLat || -7.3144;
                        this.bookingForm.longitude = this.patientLng || 112.7304;
                    }

                    if (nurse.services && nurse.services.length > 1) {
                        this.pickerNurse = nurse;
                        this.selectedServices = [];
                        this.nurseServicePickerOpen = true;
                    } else if (nurse.services && nurse.services.length === 1) {
                        const match = this.rawServices.find(s => s.id === nurse.services[0].id) || this.rawServices[0];
                        this.selectedServices = [match];
                        this.openBookingModal(match);
                    } else if (this.rawServices.length > 0) {
                        this.selectedServices = [this.rawServices[0]];
                        this.openBookingModal(this.rawServices[0]);
                    }
                },

                isServiceSelected(serviceId) {
                    return this.selectedServices.some(item => Number(item.id) === Number(serviceId));
                },

                togglePickerService(service) {
                    const idx = this.selectedServices.findIndex(item => Number(item.id) === Number(service.id));
                    if (idx >= 0) {
                        this.selectedServices.splice(idx, 1);
                    } else {
                        const fullMatch = this.rawServices.find(s => Number(s.id) === Number(service.id)) || service;
                        this.selectedServices.push(fullMatch);
                    }
                },

                getSelectedServicesTotal() {
                    return this.selectedServices.reduce((sum, item) => sum + (parseFloat(item.price) || 0), 0);
                },

                proceedWithSelectedServices() {
                    if (!this.selectedServices || this.selectedServices.length === 0) return;
                    this.nurseServicePickerOpen = false;
                    this.openBookingModal(this.selectedServices[0], [...this.selectedServices]);
                },

                selectNurseWithSpecificService(nurse, service) {
                    this.selectedNurse = nurse;
                    this.bookingForm.nurse_id = nurse.nurse_id;
                    if (nurse.distance_km !== undefined && nurse.distance_km !== null) {
                        this.bookingForm.distance_km = parseFloat(nurse.distance_km);
                    }
                    if (this.bookingForm.latitude === null || this.bookingForm.latitude === -6.2088) {
                        this.bookingForm.latitude = this.patientLat || -7.3144;
                        this.bookingForm.longitude = this.patientLng || 112.7304;
                    }
                    this.nurseServicePickerOpen = false;

                    const match = this.rawServices.find(s => s.id === service.id) || service;
                    this.selectedServices = [match];
                    this.openBookingModal(match, [match]);
                },

                selectNurseForBooking(nurse) {
                    this.openNurseServicePicker(nurse);
                },

                changeSelectedServiceFromNurse(serviceId) {
                    const id = parseInt(serviceId);
                    const match = this.rawServices.find(s => s.id === id) || 
                                 (this.selectedNurse?.services?.find(s => s.id === id));
                    if (match) {
                        this.activeService = match;
                        this.fetchPriceBreakdown();
                    }
                },

                getServiceDuration(serviceId) {
                    const match = this.rawServices.find(s => s.id === serviceId);
                    return match?.estimated_duration || '60 Menit';
                },

                setCategory(cat) {
                    this.selectedCategory = cat;
                    this.filterServices();
                },

                setPriceFilter(bracket) {
                    this.priceBracket = bracket;
                    this.filterServices();
                },

                resetFilters() {
                    this.search = '';
                    this.selectedCategory = 'Semua';
                    this.sortBy = 'nama_asc';
                    this.priceBracket = 'all';
                    this.filterServices();
                },

                filterServices() {
                    let items = [...this.rawServices];

                    if (this.selectedCategory && this.selectedCategory !== 'Semua') {
                        items = items.filter(s => s.category === this.selectedCategory);
                    }

                    if (this.search && this.search.trim().length > 0) {
                        const q = this.search.toLowerCase().trim();
                        items = items.filter(s => {
                            const matchName = s.name.toLowerCase().includes(q);
                            const matchDesc = s.description.toLowerCase().includes(q);
                            const matchCat = s.category.toLowerCase().includes(q);
                            const matchInc = Array.isArray(s.inclusions) && s.inclusions.some(i => i.toLowerCase().includes(q));
                            return matchName || matchDesc || matchCat || matchInc;
                        });
                    }

                    if (this.priceBracket === 'under_150k') {
                        items = items.filter(s => parseFloat(s.price) < 150000);
                    } else if (this.priceBracket === '150k_200k') {
                        items = items.filter(s => parseFloat(s.price) >= 150000 && parseFloat(s.price) <= 200000);
                    } else if (this.priceBracket === 'above_200k') {
                        items = items.filter(s => parseFloat(s.price) > 200000);
                    }

                    items.sort((a, b) => {
                        if (this.sortBy === 'termurah') {
                            return parseFloat(a.price) - parseFloat(b.price);
                        } else if (this.sortBy === 'termahal') {
                            return parseFloat(b.price) - parseFloat(a.price);
                        } else if (this.sortBy === 'durasi_singkat') {
                            return (a.estimated_duration_minutes || 60) - (b.estimated_duration_minutes || 60);
                        } else {
                            return a.name.localeCompare(b.name);
                        }
                    });

                    this.filteredServices = items;
                },

                openDetailModal(service) {
                    this.activeService = service;
                    this.detailModalOpen = true;
                },

                openBookingModal(service, servicesList = null) {
                    this.activeService = service;
                    this.selectedServices = Array.isArray(servicesList) && servicesList.length > 0
                        ? servicesList
                        : (service ? [service] : []);
                    this.bookingStep = 1;
                    this.orderSuccess = false;
                    this.createdOrderData = null;
                    this.errorMessage = '';
                    this.uploadedPhotoFile = null;
                    this.bookingModalOpen = true;

                    // Sinkronisasi jarak awal, koordinat, dan ketersediaan slot real-time
                    if (this.selectedNurse) {
                        if (this.selectedNurse.distance_km !== undefined && this.selectedNurse.distance_km !== null) {
                            this.bookingForm.distance_km = parseFloat(this.selectedNurse.distance_km);
                        }
                        if (this.bookingForm.latitude === null || this.bookingForm.latitude === -6.2088) {
                            if (this.patientLat !== null && this.patientLat !== -6.2088) {
                                this.bookingForm.latitude = this.patientLat;
                                this.bookingForm.longitude = this.patientLng;
                            } else if (this.selectedNurse.latitude) {
                                this.bookingForm.latitude = parseFloat(this.selectedNurse.latitude);
                                this.bookingForm.longitude = parseFloat(this.selectedNurse.longitude);
                            }
                        }
                        // Jika mode 'now' tetapi perawat tidak bisa dipesan sekarang, otomatis arahkan ke slot tersedia di 'scheduled'
                        if (this.bookingForm.booking_type === 'now' && this.selectedNurse.can_book_now === false) {
                            this.switchToScheduledInModal();
                        } else if (this.bookingForm.booking_type === 'scheduled' && !this.isCurrentModalSelectionBookable()) {
                            const firstAvail = this.getModalSlotDetails().find(s => s.is_available);
                            if (firstAvail) {
                                this.bookingForm.scheduled_time = firstAvail.range;
                            }
                        }
                    } else if ((this.bookingForm.latitude === null || this.bookingForm.latitude === -6.2088) && this.patientLat !== null && this.patientLat !== -6.2088) {
                        this.bookingForm.latitude = this.patientLat;
                        this.bookingForm.longitude = this.patientLng;
                    }

                    this.fetchPriceBreakdown();
                },

                closeBookingModal() {
                    this.bookingModalOpen = false;
                    this.bookingStep = 1;
                    this.errorMessage = '';
                    this.orderSuccess = false;
                },

                nextStep() {
                    this.errorMessage = '';

                    // Validasi Step 1
                    if (this.bookingStep === 1) {
                        if (!this.isCurrentModalSelectionBookable()) {
                            this.errorMessage = this.getModalUnbookableReason();
                            return;
                        }
                        if (this.bookingForm.booking_type === 'now') {
                            this.bookingForm.scheduled_date = this.todayDate;
                            this.bookingForm.scheduled_time = this.currentWibClock;
                        } else {
                            if (!this.bookingForm.scheduled_date) {
                                this.errorMessage = 'Silakan pilih tanggal kunjungan terlebih dahulu.';
                                return;
                            }
                            if (!this.bookingForm.scheduled_time) {
                                this.errorMessage = 'Silakan pilih jam kunjungan (WIB).';
                                return;
                            }
                        }
                        if (!this.bookingForm.patient_name || this.bookingForm.patient_name.trim().length === 0) {
                            this.errorMessage = 'Nama lengkap pasien wajib diisi.';
                            return;
                        }
                        if (!this.bookingForm.patient_phone || this.bookingForm.patient_phone.trim().length < 8) {
                            this.errorMessage = 'Nomor telepon/WhatsApp aktif wajib diisi minimal 8 digit.';
                            return;
                        }

                        this.bookingStep = 2;
                        this.initLeafletMap();
                        return;
                    }

                    // Validasi Step 2 (Tanpa batasan radius 10 km)
                    if (this.bookingStep === 2) {
                        if (!this.bookingForm.address || this.bookingForm.address.trim().length < 5) {
                            this.errorMessage = 'Silakan masukkan alamat lengkap rumah atau patokan lokasi kunjungan.';
                            return;
                        }

                        this.bookingStep = 3;
                        this.fetchPriceBreakdown();
                        return;
                    }
                },

                prevStep() {
                    this.errorMessage = '';
                    if (this.bookingStep > 1) {
                        this.bookingStep--;
                        if (this.bookingStep === 2) {
                            this.initLeafletMap();
                        }
                    }
                },

                initLeafletMap() {
                    this.$nextTick(() => {
                        const container = document.getElementById('bookingLeafletMap');
                        if (!container) return;

                        let lat = this.patientLat ?? this.bookingForm.latitude;
                        let lng = this.patientLng ?? this.bookingForm.longitude;

                        if (lat === null || lat === -6.2088) {
                            lat = -7.3144;
                            lng = 112.7304;
                        }
                        this.bookingForm.latitude = lat;
                        this.bookingForm.longitude = lng;

                        if (!this.map) {
                            this.map = L.map('bookingLeafletMap').setView([lat, lng], 15);

                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '&copy; OpenStreetMap'
                            }).addTo(this.map);

                            this.marker = L.marker([lat, lng], { draggable: true }).addTo(this.map);

                            this.marker.on('dragend', (e) => {
                                const pos = e.target.getLatLng();
                                this.updateLocation(pos.lat, pos.lng);
                            });

                            this.map.on('click', (e) => {
                                this.marker.setLatLng(e.latlng);
                                this.updateLocation(e.latlng.lat, e.latlng.lng);
                            });
                        } else {
                            this.map.setView([lat, lng], 15);
                            if (this.marker) {
                                this.marker.setLatLng([lat, lng]);
                            }
                            setTimeout(() => {
                                this.map.invalidateSize();
                            }, 100);
                        }

                        // Pertahankan jarak akurat dari Katalog jika user belum menggeser marker secara manual
                        if (this.selectedNurse && this.selectedNurse.distance_km !== undefined && this.selectedNurse.distance_km !== null) {
                            this.bookingForm.distance_km = parseFloat(this.selectedNurse.distance_km);
                            this.fetchPriceBreakdown();
                        } else {
                            this.updateLocation(lat, lng);
                        }
                    });
                },

                detectCurrentLocation() {
                    if (!navigator.geolocation) {
                        this.errorMessage = 'Fitur geolokasi tidak didukung oleh browser Anda.';
                        return;
                    }

                    this.detectingLocation = true;
                    this.errorMessage = '';

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.detectingLocation = false;
                            const lat = parseFloat(position.coords.latitude.toFixed(6));
                            const lng = parseFloat(position.coords.longitude.toFixed(6));

                            this.updateLocation(lat, lng);
                            this.fetchNearbyNurses(false);

                            if (this.map && this.marker) {
                                this.map.setView([lat, lng], 15);
                                this.marker.setLatLng([lat, lng]);
                            }
                        },
                        (err) => {
                            this.detectingLocation = false;
                            this.errorMessage = 'Gagal mendeteksi lokasi GPS: ' + (err.message || 'Izin akses lokasi ditolak');
                        },
                        { timeout: 10000, enableHighAccuracy: true, maximumAge: 0 }
                    );
                },

                async updateLocation(lat, lng) {
                    const pLat = parseFloat(Number(lat).toFixed(6));
                    const pLng = parseFloat(Number(lng).toFixed(6));
                    this.bookingForm.latitude = pLat;
                    this.bookingForm.longitude = pLng;
                    this.patientLat = pLat;
                    this.patientLng = pLng;
                    this.hasPatientLocation = true;
                    localStorage.setItem('careathome_patient_lat', pLat);
                    localStorage.setItem('careathome_patient_lng', pLng);

                    let nLat = -7.3144;
                    let nLng = 112.7304;
                    if (this.selectedNurse && this.selectedNurse.latitude && this.selectedNurse.longitude) {
                        nLat = parseFloat(this.selectedNurse.latitude);
                        nLng = parseFloat(this.selectedNurse.longitude);
                    } else if (this.nearbyNurses && this.nearbyNurses.length > 0) {
                        const first = this.nearbyNurses[0];
                        if (first.latitude && first.longitude) {
                            nLat = parseFloat(first.latitude);
                            nLng = parseFloat(first.longitude);
                        }
                    }

                    // Hitung jarak rute jalan raya sebenarnya via OSRM Public API
                    try {
                        const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${nLng},${nLat};${pLng},${pLat}?overview=false`;
                        const res = await fetch(osrmUrl);
                        const json = await res.json();
                        if (json && json.routes && json.routes[0]) {
                            const meters = parseFloat(json.routes[0].distance || 500);
                            this.bookingForm.distance_km = Math.max(0.1, Math.round((meters / 1000) * 100) / 100);
                        } else {
                            const straight = this.haversineDistance(nLat, nLng, pLat, pLng);
                            this.bookingForm.distance_km = Math.max(0.2, Math.round(straight * 1.35 * 100) / 100);
                        }
                    } catch (e) {
                        const straight = this.haversineDistance(nLat, nLng, pLat, pLng);
                        this.bookingForm.distance_km = Math.max(0.2, Math.round(straight * 1.35 * 100) / 100);
                    }

                    this.fetchPriceBreakdown();
                },

                haversineDistance(lat1, lon1, lat2, lon2) {
                    const R = 6371;
                    const dLat = (lat2 - lat1) * Math.PI / 180;
                    const dLon = (lon2 - lon1) * Math.PI / 180;
                    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                              Math.sin(dLon / 2) * Math.sin(dLon / 2);
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                    return R * c;
                },

                fetchPriceBreakdown() {
                    if (!this.activeService) return;

                    const activeList = (this.selectedServices && this.selectedServices.length > 0)
                        ? this.selectedServices
                        : [this.activeService];
                    const serviceIds = activeList.map(s => Number(s.id));
                    const servicePrice = activeList.reduce((sum, s) => sum + (parseFloat(s.price) || 0), 0);
                    const distance = typeof this.bookingForm.distance_km === 'number' ? this.bookingForm.distance_km : 0.5;

                    let transport = distance <= 0.5 ? 3000 : (Math.ceil((3000 + ((distance - 0.5) * 2500)) / 500) * 500);
                    const platform = 5000;
                    const total = servicePrice + transport + platform;

                    this.breakdown = {
                        base_price: servicePrice,
                        distance_km: distance,
                        transport_fee: transport,
                        platform_fee: platform,
                        total_amount: total,
                        formatted: {
                            base_price: 'Rp ' + Number(servicePrice).toLocaleString('id-ID'),
                            transport_fee: 'Rp ' + Number(transport).toLocaleString('id-ID'),
                            platform_fee: 'Rp ' + Number(platform).toLocaleString('id-ID'),
                            total_amount: 'Rp ' + Number(total).toLocaleString('id-ID'),
                        }
                    };

                    fetch('{{ route("api.orders.calculate-price") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            service_catalog_id: this.activeService.id,
                            service_catalog_ids: serviceIds,
                            distance_km: distance,
                            nurse_id: this.bookingForm.nurse_id || (this.selectedNurse?.nurse_id || null),
                            latitude: this.bookingForm.latitude,
                            longitude: this.bookingForm.longitude,
                        })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.status === 'success' && res.data) {
                            this.breakdown = res.data;
                            if (res.data.distance_km) {
                                this.bookingForm.distance_km = parseFloat(res.data.distance_km);
                            }
                        }
                    })
                    .catch(() => {});
                },

                handlePhotoUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        if (file.size > 5 * 1024 * 1024) {
                            alert('Ukuran berkas melebihi 5 MB. Silakan pilih foto lain.');
                            event.target.value = '';
                            return;
                        }
                        this.uploadedPhotoFile = file;
                    }
                },

                submitOrder() {
                    if (this.submittingOrder) return;
                    this.submittingOrder = true;
                    this.errorMessage = '';

                    const formData = new FormData();
                    formData.append('patient_id', '{{ auth()->id() }}');
                    formData.append('service_catalog_id', this.activeService.id);
                    const activeList = (this.selectedServices && this.selectedServices.length > 0)
                        ? this.selectedServices
                        : [this.activeService];
                    activeList.forEach(s => formData.append('service_catalog_ids[]', s.id));
                    formData.append('booking_type', this.bookingForm.booking_type || 'scheduled');
                    formData.append('scheduled_date', this.bookingForm.scheduled_date);
                    formData.append('scheduled_time', this.bookingForm.scheduled_time);
                    formData.append('patient_name', this.bookingForm.patient_name);
                    formData.append('patient_phone', this.bookingForm.patient_phone);
                    formData.append('address', this.bookingForm.address);
                    formData.append('latitude', this.bookingForm.latitude);
                    formData.append('longitude', this.bookingForm.longitude);
                    formData.append('distance_km', this.bookingForm.distance_km);

                    if (this.bookingForm.nurse_id) {
                        formData.append('nurse_id', this.bookingForm.nurse_id);
                    } else if (this.selectedNurse?.nurse_id || this.selectedNurse?.id) {
                        formData.append('nurse_id', this.selectedNurse.nurse_id || this.selectedNurse.id);
                    }
                    if (this.bookingForm.clinical_notes) {
                        formData.append('clinical_notes', this.bookingForm.clinical_notes);
                    }
                    if (this.uploadedPhotoFile) {
                        formData.append('medical_photo', this.uploadedPhotoFile);
                    }

                    fetch('{{ route("api.orders.store") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: formData,
                    })
                    .then(async (response) => {
                        const data = await response.json();
                        if (!response.ok) {
                            throw new Error(data.message || 'Terjadi kesalahan saat memproses pesanan.');
                        }
                        return data;
                    })
                    .then((data) => {
                        this.submittingOrder = false;
                        this.orderSuccess = true;
                        this.createdOrderData = data.data;
                        // Segarkan daftar perawat & ketersediaan jam secara real-time setelah pesanan dibuat
                        this.fetchNearbyNurses(false);
                    })
                    .catch((err) => {
                        this.submittingOrder = false;
                        this.errorMessage = err.message || 'Gagal mengirim pesanan. Silakan coba kembali.';
                    });
                },

                formatDisplayDate(dateStr) {
                    if (!dateStr) return '-';
                    const parts = dateStr.split('-');
                    if (parts.length === 3) {
                        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                        return parts[2] + ' ' + months[parseInt(parts[1], 10) - 1] + ' ' + parts[0];
                    }
                    return dateStr;
                },

                toggleCompare(service) {
                    const idx = this.compareList.findIndex(s => s.id === service.id);
                    if (idx !== -1) {
                        this.compareList.splice(idx, 1);
                    } else {
                        if (this.compareList.length >= 3) {
                            alert('Maksimal 3 layanan dapat dibandingkan secara bersamaan.');
                            return;
                        }
                        this.compareList.push(service);
                    }
                },

                isInCompare(serviceId) {
                    return this.compareList.some(s => s.id === serviceId);
                },

                removeFromCompare(serviceId) {
                    this.compareList = this.compareList.filter(s => s.id !== serviceId);
                },

                clearCompare() {
                    this.compareList = [];
                },

                openCompareModal() {
                    if (this.compareList.length < 2) {
                        alert('Pilih minimal 2 layanan untuk membandingkan.');
                        return;
                    }
                    this.compareModalOpen = true;
                },

                getLowestComparePrice() {
                    if (this.compareList.length === 0) return 0;
                    return Math.min(...this.compareList.map(s => parseFloat(s.price)));
                },

                getShortestCompareDuration() {
                    if (this.compareList.length === 0) return 0;
                    return Math.min(...this.compareList.map(s => s.estimated_duration_minutes || 60));
                },

                bookCheapestFromCompare() {
                    if (this.compareList.length === 0) return;
                    const cheapest = this.compareList.reduce((min, s) => parseFloat(s.price) < parseFloat(min.price) ? s : min
                    , this.compareList[0]);
                    this.compareModalOpen = false;
                    this.openBookingModal(cheapest);
                }
            };
        }

        function showLocationToast(message, type = 'info') {
            let toast = document.getElementById('location-toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'location-toast';
                document.body.appendChild(toast);
            }

            let bgClass = 'bg-[#78956A] text-white shadow-[#78956A]/25';
            if (type === 'success') {
                bgClass = 'bg-[#FF9ABC] text-white shadow-[#78956A]/25';
            } else if (type === 'warning') {
                bgClass = 'bg-[#FF9ABC] text-white shadow-[#78956A]/25';
            } else if (type === 'error') {
                bgClass = 'bg-[#FF9ABC] text-white shadow-[#78956A]/25';
            }

            toast.className = `fixed bottom-5 right-5 z-50 max-w-sm px-4 py-3 rounded-2xl shadow-xl text-xs font-semibold flex items-center gap-2.5 transition-all duration-300 transform translate-y-0 opacity-100 ${bgClass}`;
            toast.innerHTML = message;

            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => {
                if (toast) {
                    toast.style.transform = 'translateY(40px)';
                    toast.style.opacity = '0';
                }
            }, 4500);
        }

        function renderNurseCards(nurses) {
            const container = document.getElementById('nurse-cards-container') || document.getElementById('nurse-list-container');
            if (!container) return;

            container.innerHTML = '';

            if (!Array.isArray(nurses) || nurses.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full py-8 px-6 text-center rounded-3xl bg-[#F9F4EA] border border-dashed border-[#78956A] space-y-2"> <div class="w-12 h-12 rounded-2xl bg-[#D1EB8F] text-[#46571A] flex items-center justify-center text-2xl mx-auto"></div> <h4 class="text-sm font-bold text-[#46571A]">Belum Ada Mitra Perawat Terverifikasi untuk Kriteria Ini</h4> <p class="text-xs text-[#78956A] max-w-md mx-auto"> Silakan gunakan panel <strong>Rekomendasi Cerdas</strong> di bawah untuk melihat jam terdekat, jadwal hari berikutnya, atau mendaftarkan akun perawat secara manual.
                        </p> </div> `;
                return;
            }

            nurses.forEach(nurse => {
                const name = nurse.name || nurse.nama || 'Ns. Mitra Perawat';
                const initials = name.split(' ').map(w => w[0]).filter(Boolean).slice(0, 2).join('').toUpperCase() || 'NS';
                const spec = nurse.specialization || nurse.spesialisasi || 'Perawat Homecare Terverifikasi';
                const rating = (nurse.rating_avg !== undefined && nurse.rating_avg !== null) ? Number(nurse.rating_avg).toFixed(1) : '5.0';
                const reviews = nurse.total_reviews || 0;
                const distanceStr = nurse.formatted_distance || (nurse.distance_km !== null && nurse.distance_km !== undefined ? `${nurse.distance_km} km (Rute Jalan)` : 'Tersedia');
                const photo = nurse.profile_photo || nurse.foto;
                const isAvailable = nurse.is_available_for_slot !== false;
                const scheduleWindow = nurse.schedule_window || '08:00 - 21:00 WIB';
                const availabilityReason = nurse.availability_reason || `Jam kerja: ${scheduleWindow}`;
                const slotDetails = Array.isArray(nurse.slot_details_for_date) ? nurse.slot_details_for_date : [];

                let slotsChipsHtml = '';
                if (slotDetails.length > 0) {
                    const chips = slotDetails.map(sd => {
                        if (sd.is_booked) {
                            return `<span title="${sd.booked_reason || 'Sudah Dipesan'}" class="px-2 py-0.5 rounded-lg bg-[#FF9ABC]/25 text-[#46571A] border border-[#FF9ABC] text-[10px] font-mono font-bold line-through cursor-not-allowed"> ${sd.time} (Dipesan)</span>`;
                        }
                        if (sd.is_past) {
                            return `<span title="Jam sudah lewat" class="px-2 py-0.5 rounded-lg bg-[#F9F4EA] text-[#78956A] border border-[#78956A]/50 text-[10px] font-mono font-semibold line-through cursor-not-allowed">${sd.time} (Lewat)</span>`;
                        }
                        return `<button type="button" onclick="window.bookNurseAtSpecificSlot(${nurse.nurse_id || nurse.id}, '${sd.range}')" title="Klik untuk pesan di jam ${sd.range} WIB" class="px-2 py-0.5 rounded-lg bg-[#D1EB8F]/45 hover:bg-[#FF9ABC] text-[#46571A] hover:text-[#46571A] border border-[#78956A]/50 text-[10px] font-mono font-extrabold transition cursor-pointer"> ${sd.time} WIB</button>`;
                    }).join('');
                    slotsChipsHtml = `
                        <div class="space-y-1"> <span class="text-[10px] uppercase font-bold text-[#78956A] block tracking-wider">Slot Jam Kerja Tanggal Terpilih:</span> <div class="flex flex-wrap gap-1">${chips}</div> </div> `;
                }

                let servicesHtml = '';
                if (Array.isArray(nurse.services) && nurse.services.length > 0) {
                    servicesHtml = nurse.services.map(s => isAvailable ? `
                        <button type="button" 
                            onclick="window.openNurseServiceWithService(${nurse.nurse_id || nurse.id}, ${s.id})"
                            class="text-[10px] px-2 py-0.5 rounded-lg bg-[#F9F4EA] hover:bg-[#D1EB8F]/45 text-[#46571A] hover:text-[#46571A] font-medium border border-[#78956A]/50 hover:border-[#78956A] transition-all flex items-center gap-1 cursor-pointer"> <span>${s.image_emoji || ''}</span> <span class="hover:underline">${s.name}</span> </button> ` : `
                        <span class="text-[10px] px-2 py-0.5 rounded-lg bg-[#F9F4EA] text-[#78956A] font-medium border border-[#78956A]/50 flex items-center gap-1 opacity-70 cursor-not-allowed" title="Tidak tersedia di jam yang dipilih"> <span>${s.image_emoji || ''}</span> <span>${s.name}</span> </span> `).join('');
                } else {
                    servicesHtml = '<span class="text-[10px] text-[#78956A] italic">Semua layanan standar homecare</span>';
                }

                const statusBadgeHtml = isAvailable
                    ? `<span class="inline-flex items-center gap-1 text-[10px] font-bold text-[#46571A] bg-[#D1EB8F]/45 px-2 py-0.5 rounded-full border border-[#78956A]/50"> <span class="w-1.5 h-1.5 rounded-full bg-[#FF9ABC] animate-pulse"></span> <span>Tersedia di Jam Ini</span> </span>`
                    : `<span class="inline-flex items-center gap-1 text-[10px] font-bold text-[#46571A] bg-[#FF9ABC]/25 px-2 py-0.5 rounded-full border border-[#FF9ABC]"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg></span> <span>Sudah Dipesan / Di Luar Jam</span> </span>`;

                const actionButtonHtml = isAvailable
                    ? `<button type="button" 
                            onclick="window.openBookingWithNurse(${nurse.nurse_id || nurse.id})"
                            class="col-span-2 py-2.5 px-3 rounded-xl bg-[#FF9ABC] hover:bg-[#FF9ABC] text-[#46571A] font-bold text-xs shadow-md shadow-[#78956A]/25 transition flex items-center justify-center gap-1.5 cursor-pointer"> <span>Pilih Perawat / Pesan</span> <span>&rarr;</span> </button>`
                    : `<button type="button" disabled
                            title="${availabilityReason}"
                            class="col-span-2 py-2.5 px-3 rounded-xl bg-[#D1EB8F]/50 text-[#78956A] font-bold text-[11px] border border-[#78956A] flex items-center justify-center gap-1.5 cursor-not-allowed opacity-80"> <span><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg></span> <span>Tidak Tersedia di Jam Ini</span> </button>`;

                const card = document.createElement('div');
                card.className = `bg-white rounded-2xl border ${isAvailable ? 'border-[#78956A]/50 hover:border-[#78956A]' : 'border-[#FF9ABC] bg-[#F9F4EA]'} hover:shadow-md transition p-5 flex flex-col justify-between space-y-4`;
                card.innerHTML = `
                    <div class="flex items-start justify-between gap-3"> <div class="flex items-center gap-3"> ${photo
                                ? `<img src="${photo}" alt="${name}" class="w-11 h-11 rounded-2xl object-cover shadow-sm border border-[#78956A]/50">`
                                : `<div class="w-11 h-11 rounded-2xl bg-[#FF9ABC] text-[#46571A] font-extrabold text-sm flex items-center justify-center shadow-sm">${initials}</div>`
                            }
                            <div> <div class="flex items-center gap-1.5"> <h4 class="text-xs font-bold text-[#46571A]">${name}</h4> <span class="text-[#78956A] text-xs font-bold" title="Terverifikasi STR/SIP Kemenkes"><svg class="w-4 h-4 inline-block shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></span> </div> <span class="text-[10px] text-[#78956A] block">${spec}</span> <div class="flex items-center gap-1 mt-0.5 text-[11px] text-[#78956A] font-bold"> <span>⭐</span> <span>${rating}</span> <span class="text-[#78956A] font-normal">(${reviews} ulasan)</span> </div> </div> </div> <div class="flex flex-col items-end gap-1"> <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-[#D1EB8F]/45 text-[#46571A] border border-[#78956A]/50 flex items-center gap-1"> <span></span> <span>${distanceStr}</span> </span> ${statusBadgeHtml}
                        </div> </div> <div class="p-2.5 rounded-xl ${isAvailable ? 'bg-[#F9F4EA] border-[#78956A]/50' : 'bg-[#FF9ABC]/25 border-[#FF9ABC]'} border text-[11px] flex items-center justify-between gap-2"> <span class="${isAvailable ? 'text-[#46571A]/85' : 'text-[#46571A] font-semibold'} truncate"> ${availabilityReason}</span> <button type="button"
                            onclick="window.openScheduleModalById(${nurse.nurse_id || nurse.id})"
                            class="text-[10px] font-extrabold text-[#46571A] hover:underline whitespace-nowrap cursor-pointer"> Lihat Jadwal &rarr;
                        </button> </div> ${slotsChipsHtml}

                    <div class="space-y-1.5 text-xs"> <div class="flex items-center justify-between"> <span class="text-[10px] uppercase font-bold text-[#78956A] block tracking-wider">Layanan Disediakan:</span> <span class="text-[10px] text-[#78956A] font-semibold">${nurse.services ? nurse.services.length + ' pilihan' : ''}</span> </div> <div class="flex flex-wrap gap-1.5"> ${servicesHtml}
                        </div> </div> <div class="pt-2 border-t border-[#78956A]/50 grid grid-cols-3 gap-2"> <button type="button"
                            onclick="window.openScheduleModalById(${nurse.nurse_id || nurse.id})"
                            class="col-span-1 py-2.5 px-2 rounded-xl border border-[#78956A]/50 bg-white hover:bg-[#F9F4EA] text-[#46571A] font-bold text-[11px] transition cursor-pointer"> Jadwal
                        </button> ${actionButtonHtml}
                    </div> `;

                container.appendChild(card);
            });
        }

        window.openScheduleModalById = function(nurseId) {
            const list = window.__nearbyNursesCache || (window.catalogAppInstance ? window.catalogAppInstance.nearbyNurses : []);
            const nurse = list.find(n => (n.nurse_id == nurseId || n.id == nurseId));
            if (nurse && window.catalogAppInstance) {
                window.catalogAppInstance.openNurseScheduleModal(nurse);
            }
        };

        window.openBookingWithNurse = function(nurseId) {
            const list = window.__nearbyNursesCache || (window.catalogAppInstance ? window.catalogAppInstance.nearbyNurses : []);
            const nurse = list.find(n => (n.nurse_id == nurseId || n.id == nurseId));
            if (nurse && window.catalogAppInstance) {
                if (nurse.is_available_for_slot === false) {
                    showLocationToast(' Perawat sudah dipesan atau di luar jadwal pada jam ini. Silakan pilih jam lain yang tersedia.', 'error');
                    return;
                }
                window.catalogAppInstance.openNurseServicePicker(nurse);
            }
        };

        window.bookNurseAtSpecificSlot = function(nurseId, slotRange) {
            const list = window.__nearbyNursesCache || (window.catalogAppInstance ? window.catalogAppInstance.nearbyNurses : []);
            const nurse = list.find(n => (n.nurse_id == nurseId || n.id == nurseId));
            if (nurse && window.catalogAppInstance) {
                window.catalogAppInstance.bookingForm.booking_type = 'scheduled';
                window.catalogAppInstance.bookingForm.scheduled_time = slotRange;
                window.catalogAppInstance.openNurseServicePicker(nurse);
            }
        };

        window.openNurseServiceWithService = function(nurseId, serviceId) {
            const list = window.__nearbyNursesCache || (window.catalogAppInstance ? window.catalogAppInstance.nearbyNurses : []);
            const nurse = list.find(n => (n.nurse_id == nurseId || n.id == nurseId));
            if (nurse && window.catalogAppInstance) {
                const service = (nurse.services || []).find(s => s.id == serviceId);
                if (service) {
                    window.catalogAppInstance.selectNurseWithSpecificService(nurse, service);
                } else {
                    window.catalogAppInstance.openNurseServicePicker(nurse);
                }
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            const initialNurses = @json($onlineNurses ?? []);
            if (Array.isArray(initialNurses)) {
                window.__nearbyNursesCache = initialNurses;
                renderNurseCards(initialNurses);
            }
        });
    </script>
</body>
</html> 