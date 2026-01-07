<x-guest-layout>
    <div class="min-h-screen puskesmas-bg flex items-center justify-center px-4">
        <div class="w-full max-w-4xl grid md:grid-cols-2 gap-6 items-start">
            <div class="p-6 puskesmas-card">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white grid place-items-center">
                        <span class="text-lg font-bold">+</span>
                    </div>
                    <div>
                        <div class="text-lg font-semibold text-emerald-900">SIPUS • Login</div>
                        <div class="text-sm text-emerald-700/80">Masuk untuk akses layanan puskesmas</div>
                    </div>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-emerald-900 font-medium" />
                        <x-text-input id="email" class="puskesmas-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-emerald-900 font-medium" />
                        <x-text-input id="password" class="puskesmas-input" type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-emerald-200 text-emerald-600 shadow-sm focus:ring-emerald-200" name="remember">
                            <span class="ms-2 text-sm text-emerald-800/70">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm text-emerald-700 hover:text-emerald-900" href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <button class="w-full puskesmas-btn py-3">
                        {{ __('Log in') }}
                    </button>


                    <div class="text-xs text-emerald-800/70 pt-2">
                        Demo akun:
                        <div class="mt-1 space-y-1">
                            <div>Admin: <b>admin@puskesmas.local</b> / <b>Admin123!</b></div>
                            <div>User: <b>user@puskesmas.local</b> / <b>User123!</b></div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="p-6 puskesmas-card">
                <div class="text-lg font-semibold text-emerald-900">Info Layanan</div>
                <p class="mt-2 text-sm text-emerald-800/70 leading-relaxed">
                    • Pendaftaran cepat & rapi<br>
                    • Dashboard admin untuk ringkasan data<br>
                    • Tampilan “puskesmas” yang bersih, hijau, dan nyaman dipandang
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-4">
                        <div class="text-sm font-semibold text-emerald-900">Ramah Warga</div>
                        <div class="text-xs text-emerald-800/70">UI lembut, jelas, tidak rame</div>
                    </div>
                    <div class="rounded-2xl border border-teal-100 bg-teal-50 px-4 py-4">
                        <div class="text-sm font-semibold text-emerald-900">Aman</div>
                        <div class="text-xs text-emerald-800/70">Session auth + role middleware</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
