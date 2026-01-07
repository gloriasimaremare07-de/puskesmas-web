<x-app-layout>
    <div class="puskesmas-bg min-h-screen">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-emerald-900">Portal Warga</h1>
                    <p class="text-sm text-emerald-800/70">Halo, {{ auth()->user()->name }} • role: USER</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="puskesmas-btn bg-white text-emerald-900 border border-emerald-100 hover:bg-emerald-50">
                        Logout
                    </button>
                </form>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="p-6 puskesmas-card">
                    <div class="text-lg font-semibold text-emerald-900">Layanan Cepat</div>
                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-4">
                            <div class="text-sm font-semibold text-emerald-900">Daftar Berobat</div>
                            <div class="text-xs text-emerald-800/70">Ambil nomor antrean</div>
                        </div>
                        <div class="rounded-2xl border border-teal-100 bg-teal-50 px-4 py-4">
                            <div class="text-sm font-semibold text-emerald-900">Riwayat</div>
                            <div class="text-xs text-emerald-800/70">Kunjungan & resep</div>
                        </div>
                        <div class="rounded-2xl border border-lime-100 bg-lime-50 px-4 py-4">
                            <div class="text-sm font-semibold text-emerald-900">Jadwal Poli</div>
                            <div class="text-xs text-emerald-800/70">Lihat jam layanan</div>
                        </div>
                        <div class="rounded-2xl border border-emerald-100 bg-white px-4 py-4">
                            <div class="text-sm font-semibold text-emerald-900">Profil</div>
                            <div class="text-xs text-emerald-800/70">Data peserta</div>
                        </div>
                    </div>
                </div>

                <div class="p-6 puskesmas-card">
                    <div class="text-lg font-semibold text-emerald-900">Informasi Hari Ini</div>
                    <p class="mt-2 text-sm text-emerald-800/70 leading-relaxed">
                        • Gunakan menu <b>Daftar Berobat</b> untuk mengambil antrean<br>
                        • Pastikan data diri benar sebelum konfirmasi<br>
                        • Jika butuh bantuan, hubungi loket pendaftaran
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
