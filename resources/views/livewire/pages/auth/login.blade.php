<?php

use App\Livewire\Forms\LoginForm;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] #[Title('Masuk Akun')] class extends Component
{
    public LoginForm $form;

    public ?float $latitude = null;
    public ?float $longitude = null;

    protected function syncUserLocationOnLogin(?User $user): void
    {
        if (!$user || $this->latitude === null || $this->longitude === null) {
            return;
        }

        if ($user->hasRole('perawat')) {
            $profile = \App\Models\NurseProfile::firstOrCreate(
                ['user_id' => $user->id],
                ['verification_status' => 'draft']
            );
            $profile->update([
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'location_updated_at' => now(),
            ]);
        } elseif ($user->hasRole('pasien')) {
            session([
                'patient_last_lat' => $this->latitude,
                'patient_last_lng' => $this->longitude,
            ]);
        }
    }

    /**
     * Handle standard login
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $user = Auth::user();
        $this->syncUserLocationOnLogin($user);

        // Redirect sesuai role
        if ($user && $user->hasRole('admin')) {
            $this->redirect(route('admin.dashboard'), navigate: true);
            return;
        }

        if ($user && $user->hasRole('perawat')) {
            // Jika sudah verified, langsung ke dashboard kerja
            $nurseProfile = \App\Models\NurseProfile::where('user_id', $user->id)->first();
            if ($nurseProfile && $nurseProfile->verification_status === 'verified') {
                $this->redirect(route('perawat.dashboard'), navigate: true);
            } else {
                $this->redirect(route('perawat.verifikasi'), navigate: true);
            }
            return;
        }

        $this->redirectIntended(default: route('pasien.katalog', absolute: false), navigate: true);
    }
}; ?>

<div class="w-full max-w-md bg-white/95 backdrop-blur-xl shadow-2xl rounded-2xl border border-[#78956A] p-6 sm:p-8 text-[#46571A]"
    x-data
    x-init="
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const lat = parseFloat(pos.coords.latitude.toFixed(6));
                    const lng = parseFloat(pos.coords.longitude.toFixed(6));
                    $wire.set('latitude', lat, false);
                    $wire.set('longitude', lng, false);
                    localStorage.setItem('careathome_patient_lat', lat);
                    localStorage.setItem('careathome_patient_lng', lng);
                },
                () => {},
                { enableHighAccuracy: true, timeout: 6000, maximumAge: 0 }
            );
        }
    ">
    
    <!-- Title & Subtitle -->
    <div class="text-center mb-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#D1EB8F]/45 border border-[#78956A]/50 text-[#46571A] text-xs font-semibold mb-2">
            <span class="w-2 h-2 rounded-full bg-[#FF9ABC]"></span>
            Autentikasi Aman &bull; Sesi Terenkripsi
        </div>
        <h1 class="text-2xl font-extrabold text-[#46571A] tracking-tight">
            Masuk ke CareAtHome
        </h1>
        <p class="text-xs text-[#46571A]/85 mt-1">
            Gunakan email dan kata sandi terdaftar untuk masuk ke akun Anda
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-xs font-semibold text-[#46571A] bg-[#D1EB8F]/45 p-3 rounded-lg border border-[#78956A]/50" :status="session('status')" />

    <!-- Standard Login Form -->
    <form wire:submit="login" class="space-y-4">
        
        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#46571A] mb-1">
                Alamat Email <span class="text-[#46571A]">*</span>
            </label>
            <input 
                wire:model="form.email" 
                id="email" 
                type="email" 
                placeholder="nama@email.com" 
                class="w-full px-4 py-2.5 rounded-xl border border-[#78956A] text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] text-sm transition"
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-1 text-xs text-[#46571A]" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#46571A]">
                    Kata Sandi <span class="text-[#46571A]">*</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-[#46571A] hover:text-[#46571A] font-medium underline" href="{{ route('password.request') }}" wire:navigate>
                        Lupa sandi?
                    </a>
                @endif
            </div>

            <input 
                wire:model="form.password" 
                id="password" 
                type="password" 
                placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" 
                class="w-full px-4 py-2.5 rounded-xl border border-[#78956A] text-[#46571A] focus:outline-none focus:ring-2 focus:ring-[#78956A] focus:border-[#78956A] text-sm transition"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('form.password')" class="mt-1 text-xs text-[#46571A]" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between text-xs pt-1">
            <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none text-[#46571A]/85">
                <input wire:model="form.remember" id="remember" type="checkbox" class="w-4 h-4 rounded border-[#78956A] text-[#78956A] focus:ring-[#78956A]">
                <span>Ingat Sesi Masuk</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button 
                type="submit" 
                class="w-full py-3 px-6 rounded-xl bg-[#78956A] hover:bg-[#D1EB8F] text-[#46571A] font-extrabold text-sm tracking-wide shadow-md shadow-[#78956A]/25 hover:shadow-[#78956A]/25 transition flex items-center justify-center gap-2">
                <span>Masuk Sekarang</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </div>

        <!-- Link to Register -->
        <div class="text-center pt-4 border-t border-[#78956A]/50 text-xs text-[#46571A]/85">
            Belum memiliki akun? 
            <a href="{{ route('register') }}" class="font-bold text-[#46571A] hover:text-[#46571A] ml-1 underline decoration-2 underline-offset-2" wire:navigate>
                Daftar Pasien / Perawat
            </a>
        </div>
    </form>
</div>
