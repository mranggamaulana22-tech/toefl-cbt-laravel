<x-app-layout>
    <template x-if="$store.bg.enabled">
        <div class="w-full h-full absolute inset-0 z-0"
            :style="$store.theme?.isDark
                ? 'background-image: url(\'{{ asset('images/classroom_dark.webp') }}\'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: scroll; opacity:0.6;'
                : 'background-image: url(\'{{ asset('images/classroom_light.webp') }}\'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: scroll; opacity:1;'"></div>
    </template>
    <div x-show="!$store.bg.enabled" x-cloak :class="$store.theme?.isDark ? 'bg-[#0b0d13]' : 'bg-white'" class="absolute inset-0 w-full h-full transition-colors duration-500 z-0"></div>

    <style>
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeOutDown { from { opacity: 1; transform: translateY(0); } to { opacity: 0; transform: translateY(20px); } }
        .page-enter { animation: fadeIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .page-exit { animation: fadeOutDown 0.35s cubic-bezier(0.4, 0, 1, 1) both; pointer-events: none; }
        .anim-chip   { animation: fadeInUp 0.5s 0.05s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-title  { animation: fadeInUp 0.55s 0.12s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-desc   { animation: fadeInUp 0.55s 0.18s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-grid   { animation: fadeInUp 0.55s 0.24s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-rules  { animation: fadeInUp 0.55s 0.30s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-card   { animation: scaleIn 0.60s 0.20s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-alert  { animation: fadeInUp 0.45s 0.38s cubic-bezier(0.22, 1, 0.36, 1) both; }
        @keyframes glowPulse { 0%, 100% { opacity: 0.10; } 50% { opacity: 0.18; } }
        .glow-ambient { animation: glowPulse 6s ease-in-out infinite; }
        .btn-start { transition: background-color 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease; }
        .btn-start:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(30, 64, 175, 0.30); }
        .btn-start:active { transform: translateY(0); }
    </style>

    <div
        id="page-root"
        class="min-h-screen text-white font-sans selection:bg-purple-500/30 overflow-hidden page-enter"
        x-data="{}"
        x-init="$store.bg.enabled = true"
    >
        <div class="fixed inset-0 z-0">
            <template x-if="$store.bg.enabled">
                <div class="w-full h-full absolute inset-0"
                    :style="$store.theme?.isDark
                        ? 'background-image: url(\'{{ asset('images/classroom_dark.webp') }}\'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: scroll; opacity:0.6;'
                        : 'background-image: url(\'{{ asset('images/classroom_light.webp') }}\'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: scroll; opacity:1;'"></div>
            </template>
            <div x-show="$store.bg.enabled" x-cloak class="absolute inset-0 transition-all duration-700"
                :class="$store.theme?.isDark
                    ? 'bg-gradient-to-tr from-[#0b0d13] via-transparent to-transparent'
                    : 'bg-gradient-to-t from-white/70 via-white/10 to-transparent'">
            </div>
            <div x-show="!$store.bg.enabled" x-cloak :class="$store.theme?.isDark ? 'bg-[#0b0d13]' : 'bg-white'" class="absolute inset-0 w-full h-full transition-colors duration-500"></div>
        </div>

        <div class="glow-ambient fixed top-0 right-0 w-[500px] h-[500px] bg-indigo-600/10 blur-[120px] rounded-full pointer-events-none z-0"></div>
        <div class="glow-ambient fixed bottom-0 left-0 w-[300px] h-[300px] bg-purple-600/10 blur-[100px] rounded-full pointer-events-none z-0" style="animation-delay:3s"></div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pt-10 md:pt-16 lg:pt-20">

            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_18px_50px_rgba(15,23,42,0.08)]">
                <div class="grid gap-6 p-6 md:p-8 lg:grid-cols-[1.4fr_0.9fr] lg:items-start">

                    <div>
                        <span class="anim-chip inline-flex items-center rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-700">
                            Persiapan CBT
                        </span>
                        <h3 class="anim-title mt-4 text-3xl font-black tracking-tight text-slate-900">
                            Instruksi ujian yang ringkas dan jelas.
                        </h3>
                        <p class="anim-desc mt-3 text-sm leading-7 text-slate-600">
                            Halaman ini membantu kamu memastikan sesi aktif, memahami aturan, dan masuk ke tes dengan keadaan siap.
                        </p>

                        <div class="anim-grid mt-6 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-shadow duration-200 hover:shadow-md">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Waktu Ujian</p>
                                <p class="mt-1 text-base font-bold text-slate-900">120 menit</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-shadow duration-200 hover:shadow-md">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Bagian</p>
                                <p class="mt-1 text-base font-bold text-slate-900">Listening, Structure, Reading</p>
                            </div>
                        </div>

                        <div class="anim-rules mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-600">
                            <p class="font-semibold text-slate-900">Sebelum mulai:</p>
                            <ul class="mt-3 space-y-2">
                                <li>Pastikan koneksi stabil dan headset siap untuk Listening.</li>
                                <li>Jangan refresh halaman atau menekan tombol back saat tes berlangsung.</li>
                                <li>Fokus pada navigasi soal, karena jawaban tersimpan otomatis selama tes.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="anim-card rounded-3xl border border-indigo-300 bg-gradient-to-br from-indigo-700 via-indigo-600 to-sky-600 p-6 text-white shadow-[0_16px_40px_rgba(30,64,175,0.30)]">
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-violet-100">Status Sesi</p>
                        <h4 class="mt-2 text-2xl font-black text-white">
                            {{ $setting->current_cycle > 0 ? 'Sesi #'.$setting->current_cycle : 'Sesi belum dimulai' }}
                        </h4>

                        <div class="mt-5 rounded-2xl px-4 py-3 {{ $canStart ? 'border border-white/20 bg-white/10' : 'border border-white/15 bg-white/5' }}">
                            @if ($canStart)
                                <p class="text-sm font-semibold text-violet-100">Sesi aktif dan siap dikerjakan.</p>
                            @elseif (!$setting->is_open)
                                <p class="text-sm font-semibold text-violet-100">Ujian belum dibuka oleh admin.</p>
                            @elseif ($hasAttemptedCurrentCycle)
                                <p class="text-sm font-semibold text-violet-100">Kamu sudah mengerjakan sesi aktif ini.</p>
                            @endif
                        </div>

                        <div class="mt-6 space-y-3 text-sm text-violet-100/90">
                            <p><span class="font-semibold text-white">Akses:</span> tes hanya dapat dibuka jika sesi aktif.</p>
                            <p><span class="font-semibold text-white">Submit:</span> jawaban akan dihitung secara otomatis saat dikirim.</p>
                            <p><span class="font-semibold text-white">Tips:</span> gunakan mode fullscreen agar lebih fokus.</p>
                        </div>

                        <div class="mt-6 flex flex-col gap-3">
                            @if($canStart)
                                <form method="POST" action="{{ route('exam.enter') }}" class="flex flex-col gap-3" x-data="{ code: '{{ old('access_code') }}' }">
                                    @csrf
                                    <div>
                                        <label for="access_code" class="mb-1.5 block text-xs font-bold uppercase tracking-[0.18em] text-violet-100">
                                            Kode Akses Ujian
                                        </label>
                                        <input
                                            type="text"
                                            id="access_code"
                                            name="access_code"
                                            maxlength="10"
                                            autocomplete="off"
                                            placeholder="Masukkan kode dari pengawas"
                                            x-model="code"
                                            class="w-full rounded-2xl border {{ $errors->has('access_code') ? 'border-red-300 bg-red-50/10' : 'border-white/20 bg-white/10' }} px-4 py-3 text-sm font-semibold uppercase tracking-widest text-white placeholder:text-violet-100/50 placeholder:normal-case placeholder:tracking-normal placeholder:font-normal focus:border-white/50 focus:outline-none focus:ring-2 focus:ring-white/30"
                                        >
                                        @error('access_code')
                                            <p class="mt-1.5 text-xs font-semibold text-red-200">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button
                                        type="submit"
                                        :disabled="code.trim().length === 0"
                                        :class="code.trim().length === 0 ? 'opacity-50 cursor-not-allowed' : ''"
                                        class="btn-start inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-sm"
                                    >
                                        Saya Siap, Mulai Tes
                                    </button>
                                </form>
                            @else
                                <button
                                    type="button"
                                    disabled
                                    class="inline-flex items-center justify-center rounded-2xl border border-white/15 bg-white/10 px-5 py-3 text-sm font-bold text-violet-100 cursor-not-allowed opacity-70"
                                >
                                    Belum Bisa Mulai Tes
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                @if (session('error'))
                    <div class="anim-alert mx-6 mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 md:mx-8">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="anim-alert mx-6 mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 md:mx-8">
                        {{ session('success') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
    (function () {
        const root = document.getElementById('page-root');

        function triggerExit(href, delay = 320) {
            if (!root) return;
            root.classList.remove('page-enter');
            root.classList.add('page-exit');
            setTimeout(() => { window.location.href = href; }, delay);
        }

        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[data-transition]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
            if (link.target === '_blank') return;

            e.preventDefault();
            triggerExit(href);
        });

        window.addEventListener('pageshow', function (ev) {
            if (ev.persisted && root) {
                root.classList.remove('page-exit');
                root.classList.add('page-enter');
            }
        });
    })();
    </script>
</x-app-layout>