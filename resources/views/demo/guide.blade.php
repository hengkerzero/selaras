{{-- Halaman Tur Demo Interaktif Juri & Panduan End-to-End SELARAS (aktif saat APP_DEMO_MODE=true) --}}
<x-selaras-layout title="Panduan Demo Lomba &amp; Walkthrough Juri" :minimal="true">
    <div
        x-data="{
            copyValue(label, text) {
                const notifySuccess = () => {
                    $dispatch('selaras-toast', {
                        type: 'success',
                        message: `${label} disalin ke clipboard.`
                    });
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(notifySuccess).catch(() => {
                        this.fallbackCopy(label, text);
                    });
                    return;
                }

                this.fallbackCopy(label, text);
            },
            fallbackCopy(label, text) {
                const area = document.createElement('textarea');
                area.value = text;
                area.setAttribute('readonly', '');
                area.style.position = 'fixed';
                area.style.opacity = '0';
                document.body.appendChild(area);
                area.select();
                try {
                    document.execCommand('copy');
                    $dispatch('selaras-toast', {
                        type: 'success',
                        message: `${label} disalin ke clipboard.`
                    });
                } catch (e) {
                    $dispatch('selaras-toast', {
                        type: 'info',
                        message: `${label}: ${text}`
                    });
                } finally {
                    document.body.removeChild(area);
                }
            }
        }"
        class="mx-auto max-w-6xl space-y-10 px-4 py-10 sm:px-6 lg:px-8"
    >
        {{-- Header Utama Panduan Juri --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b-4 border-[#0F766E] bg-[#142B4F] px-6 py-6 text-white sm:px-8">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#99F6E4]">
                            Techcomfest 2027 • Smart Governance &amp; Public Service
                        </p>
                        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                            Tur Demo End-to-End Lintas 3 Kantor Samsat
                        </h1>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-200">
                            Panduan interaktif bagi Dewan Juri untuk menguji alur lengkap SELARAS tanpa mengetik kredensial manual, mulai dari Cek Fisik Bantuan, e-Fiskal, Single-Billing VA, hingga Verifikasi QR Publik.
                        </p>
                    </div>

                    <div class="flex shrink-0 flex-col items-start gap-2 lg:items-end">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#B8DDD0] bg-[#ECF6F2] px-3 py-1 text-xs font-bold text-[#0F5132]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#0F766E]" aria-hidden="true"></span>
                            <span>Mode Demo Juri Aktif</span>
                        </span>
                        <button
                            type="button"
                            @click="copyValue('Perintah Reset Demo', 'php artisan selaras:reset-demo')"
                            class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-white/10 px-3 py-1.5 font-mono text-xs text-white transition hover:border-[#0F766E] hover:bg-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                        >
                            <span>php artisan selaras:reset-demo</span>
                            <span class="text-[10px] font-sans font-semibold text-[#99F6E4]">Salin</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 bg-[#F7F9FB] px-6 py-5 sm:grid-cols-2 lg:grid-cols-4 sm:px-8">
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Kasus Utama E2E</p>
                    <p class="mt-1 font-mono text-base font-extrabold text-[#142B4F]">MUT-2026-00142</p>
                    <div class="mt-2">
                        @if ($case142)
                            <x-status-badge :status="$case142->status" :sla-deadline="$case142->sla_deadline" size="xs" />
                        @else
                            <span class="text-xs font-medium text-slate-600">Jalankan seeder demo untuk status live</span>
                        @endif
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Koridor Lintas Provinsi</p>
                    <p class="mt-1 text-sm font-bold text-[#142B4F]">Surabaya &rarr; Sleman &rarr; Yogyakarta</p>
                    <p class="mt-1 font-mono text-xs text-slate-600">SBY-01 &rarr; SLM-01 &rarr; YK-01</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Kendaraan &amp; Tarif PNBP</p>
                    <p class="mt-1 text-sm font-bold text-[#142B4F]">Honda Vario 160 (<span class="font-mono">L 4521 XY</span>)</p>
                    <p class="mt-1 text-xs font-semibold text-[#0F766E]">Roda 2 • Single-Billing Rp535.000</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Akses Cepat Portal</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center rounded-lg border border-slate-200 bg-[#F7F9FB] px-3 py-1.5 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            Panel Login Demo
                        </a>
                        <a
                            href="{{ route('public.verify', 'MUT-2026-00119') }}"
                            class="inline-flex items-center rounded-lg bg-[#0F766E] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            Contoh QR Publik
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bagian 1: Skenario Utama End-to-End (6 Langkah) --}}
        <section aria-labelledby="heading-e2e-steps" class="space-y-4">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0F766E]">Bagian 1 • Alur Utama Lintas Instansi</p>
                    <h2 id="heading-e2e-steps" class="text-xl font-extrabold text-[#142B4F] sm:text-2xl">
                        6 Tahap Skenario End-to-End (<span class="font-mono">MUT-2026-00142</span>)
                    </h2>
                </div>
                <p class="text-xs font-medium text-slate-600">
                    Setiap tombol masuk otomatis mengarahkan sesi ke peran &amp; antrean terkait.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @foreach ($e2eSteps as $step)
                    <article class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#142B4F] text-xs font-extrabold text-white">
                                        {{ $step['step'] }}
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold text-[#0F766E]">{{ $step['actor'] }}</p>
                                        <p class="text-[11px] font-medium text-slate-600">{{ $step['office'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <h3 class="text-base font-bold text-[#142B4F]">{{ $step['title'] }}</h3>
                            <p class="text-sm leading-relaxed text-slate-600">{{ $step['description'] }}</p>

                            <p class="rounded-lg border border-slate-200 bg-[#F7F9FB] px-3 py-2 text-xs font-medium text-slate-700">
                                {{ $step['active_hint'] }}
                            </p>

                            @if (! empty($step['copy_items']))
                                <div class="space-y-1.5 pt-1">
                                    @foreach ($step['copy_items'] as $copy)
                                        <div class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs">
                                            <div class="min-w-0">
                                                <span class="font-semibold text-slate-600">{{ $copy['label'] }}:</span>
                                                <span class="ml-1 font-mono font-bold text-[#142B4F]">{{ $copy['value'] }}</span>
                                            </div>
                                            <button
                                                type="button"
                                                @click="copyValue('{{ $copy['label'] }}', '{{ $copy['value'] }}')"
                                                class="shrink-0 rounded border border-slate-200 bg-[#F7F9FB] px-2.5 py-1 font-semibold text-[#0F766E] transition hover:border-[#0F766E] hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                            >
                                                Salin
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-2.5 border-t border-slate-200 pt-4">
                            @if ($step['action_type'] === 'link')
                                <a
                                    href="{{ $step['href'] }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F766E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2 sm:text-sm"
                                >
                                    <span>{{ $step['button_label'] }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @else
                                <form method="POST" action="{{ route('demo.login', $step['account_key']) }}">
                                    @csrf
                                    <input type="hidden" name="next" value="{{ $step['next'] }}">
                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F766E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2 sm:text-sm"
                                    >
                                        <span>{{ $step['button_label'] }}</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </button>
                                </form>

                                @if (! empty($step['secondary_href']))
                                    <a
                                        href="{{ $step['secondary_href'] }}"
                                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                    >
                                        {{ $step['secondary_label'] }}
                                    </a>
                                @endif
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Bagian 2: 4 Kasus Uji Tambahan & Fitur Pembeda --}}
        <section aria-labelledby="heading-extra-cases" class="space-y-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#0F766E]">Bagian 2 • Fitur Pembeda &amp; Kepatuhan</p>
                <h2 id="heading-extra-cases" class="text-xl font-extrabold text-[#142B4F] sm:text-2xl">
                    4 Kasus Uji Pendukung (Revisi Parsial, SLA Overdue, Pembayaran VA &amp; QR Publik)
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @foreach ($otherCases as $case)
                    <article class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-mono text-sm font-extrabold text-[#142B4F]">{{ $case['code'] }}</span>
                                @if ($case['record'])
                                    <x-status-badge
                                        :status="$case['record']->status"
                                        :sla-deadline="$case['record']->sla_deadline"
                                        size="xs"
                                    />
                                @endif
                            </div>

                            <h3 class="text-base font-bold text-[#142B4F]">{{ $case['focus'] }}</h3>
                            <p class="text-sm leading-relaxed text-slate-600">{{ $case['summary'] }}</p>

                            @if (! empty($case['copy_plate']))
                                <div class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-[#F7F9FB] px-3 py-2 text-xs">
                                    <div>
                                        <span class="font-semibold text-slate-600">Contoh Pelat Baru:</span>
                                        <span class="ml-1 font-mono font-bold text-[#142B4F]">{{ $case['copy_plate'] }}</span>
                                    </div>
                                    <button
                                        type="button"
                                        @click="copyValue('Pelat Baru {{ $case['code'] }}', '{{ $case['copy_plate'] }}')"
                                        class="rounded border border-slate-200 bg-white px-2.5 py-1 font-semibold text-[#0F766E] transition hover:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                    >
                                        Salin
                                    </button>
                                </div>
                            @endif
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-2.5 border-t border-slate-200 pt-4">
                            <form method="POST" action="{{ route('demo.login', $case['account_key']) }}">
                                @csrf
                                <input type="hidden" name="next" value="{{ $case['next'] }}">
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#142B4F] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2 sm:text-sm"
                                >
                                    <span>{{ $case['button_label'] }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </button>
                            </form>

                            @if (! empty($case['public_verify_url']))
                                <a
                                    href="{{ $case['public_verify_url'] }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#0F766E] transition hover:border-[#0F766E] hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                >
                                    Verifikasi QR Publik &rarr;
                                </a>
                            @endif

                            @if (! empty($case['alt_next']))
                                <form method="POST" action="{{ route('demo.login', $case['account_key']) }}">
                                    @csrf
                                    <input type="hidden" name="next" value="{{ $case['alt_next'] }}">
                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                    >
                                        {{ $case['alt_label'] }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Bagian 3: Peta Kesesuaian Rulebook Techcomfest 2027 --}}
        <section aria-labelledby="heading-rulebook-matrix" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0F766E]">Bagian 3 • Matriks Penilaian Rulebook</p>
                    <h2 id="heading-rulebook-matrix" class="text-xl font-extrabold text-[#142B4F]">
                        Kesesuaian Aplikasi dengan Indikator Penjurian Techcomfest 2027
                    </h2>
                </div>
                <span class="inline-flex w-fit items-center rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-3 py-1 text-xs font-bold text-[#1E3A5F]">
                    Total Bobot Penilaian: 100%
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-[#F7F9FB] text-xs font-bold uppercase tracking-wider text-[#142B4F]">
                            <th class="px-4 py-3">Kriteria Penilaian</th>
                            <th class="px-4 py-3 text-center">Bobot</th>
                            <th class="px-4 py-3">Bukti Implementasi di SELARAS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-slate-700">
                        @foreach ($rulebookCriteria as $row)
                            <tr>
                                <td class="px-4 py-3.5 font-bold text-[#142B4F]">{{ $row['criterion'] }}</td>
                                <td class="px-4 py-3.5 text-center font-mono font-bold text-[#0F766E]">{{ $row['weight'] }}</td>
                                <td class="px-4 py-3.5 leading-relaxed">{{ $row['evidence'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-selaras-layout>
