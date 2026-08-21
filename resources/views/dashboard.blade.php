@extends('layouts.app')

@section('title', 'Dashboard — PERDATA')

@php
$sidebarMenu = [
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>', 'label' => 'Dashboard', 'active' => true, 'action' => '$store.nav.go(\'dashboard\')'],
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'label' => 'Data Karyawan', 'action' => '$store.nav.go(\'karyawan\')'],
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>', 'label' => 'Absensi', 'action' => '$store.nav.go(\'absensi\')'],
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>', 'label' => 'Inventaris', 'action' => '$store.nav.go(\'inventaris\')'],
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>', 'label' => 'Operasional', 'action' => '$store.nav.go(\'operasional\')'],
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>', 'label' => 'Rekap', 'action' => '$store.nav.go(\'rekap\')'],
];
@endphp

@section('header-title', 'Dashboard Pendataan')

@section('content')
<div x-data="dashboard()" x-init="init()" x-effect="syncTab()">

    {{-- ================================================================== --}}
    {{-- DASHBOARD HOME                                                     --}}
    {{-- ================================================================== --}}
    <div x-show="$store.nav.current === 'dashboard'" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0">

@php
    $jam = now()->hour;
    $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));
@endphp

{{-- Greeting --}}
<div class="flex flex-wrap items-end justify-between gap-4 mb-6 anim-fade-scale">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600/80 mb-1">{{ $sapaan }},</p>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">{{ explode(' ', auth()->user()->name)[0] }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 ring-1 ring-emerald-200 text-xs font-semibold text-emerald-700">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            <span class="num" x-text="stats.hariIni.hadir"></span>&nbsp;hadir hari ini
        </span>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 ring-1 ring-blue-200 text-xs font-semibold text-blue-700">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
            <span class="num" x-text="stats.hariIni.penugasanSelesai + '/' + stats.hariIni.penugasan"></span>&nbsp;tugas selesai
        </span>
    </div>
</div>

        {{-- Row 1: Statistic Cards (2 kolom di layar kecil) --}}
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5 mb-6">

            {{-- Card 1: Pasang Baru Bulan Ini + Mini Bar Chart --}}
            <div class="dash-card dash-card-hover tilt p-4 sm:p-5 anim-fade-scale anim-delay-1">
                <div class="flex items-start justify-between gap-2 mb-4">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Pasang Baru Bulan Ini</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900 mt-1 num" x-text="stats.bulanIni.pasangBaru"></p>
                    </div>
                    <div class="w-9 h-9 sm:w-10 sm:h-10 flex-shrink-0 bg-gradient-to-br from-emerald-500 to-teal-400 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <p class="text-[11px] sm:text-xs text-emerald-600 font-semibold mb-2"><span x-text="stats.hariIni.penugasanSelesai"></span> pekerjaan selesai hari ini</p>
                <div class="flex items-end gap-1 sm:gap-1.5 h-10 sm:h-12">
                    <template x-for="(h, i) in miniBarData" :key="i">
                        <div class="relative flex-1 h-full group/bar">
                            <div class="mini-chart-bar bg-emerald-400 absolute bottom-0 left-0 right-0" :style="'height:' + h + '%'"></div>
                            <div class="pointer-events-none absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 px-2 py-1 rounded-md bg-gray-900 text-white text-[10px] font-semibold whitespace-nowrap opacity-0 group-hover/bar:opacity-100 transition-opacity duration-150 z-10"
                                 x-text="(stats.trenMingguan[i] ? stats.trenMingguan[i].label + ': ' : '') + (stats.trenMingguan[i] ? stats.trenMingguan[i].pasang_baru : 0) + ' pasang'"></div>
                        </div>
                    </template>
                </div>
                <div class="flex justify-between mt-1">
                    <template x-for="(d, i) in stats.trenMingguan" :key="'lbl-' + i">
                        <span class="text-[9px] sm:text-[10px] text-gray-400 flex-1 text-center" x-text="d.label"></span>
                    </template>
                </div>
            </div>

            {{-- Card 2: Troubleshooting Bulan Ini + Mini Line Chart --}}
            <div class="dash-card dash-card-hover tilt p-4 sm:p-5 anim-fade-scale anim-delay-2">
                <div class="flex items-start justify-between gap-2 mb-4">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-500">Troubleshooting Bulan Ini</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900 mt-1 num" x-text="stats.bulanIni.troubleshooting"></p>
                    </div>
                    <div class="w-9 h-9 sm:w-10 sm:h-10 flex-shrink-0 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-[11px] sm:text-xs text-emerald-600 font-semibold mb-2"><span x-text="stats.bulanIni.maintenance"></span> maintenance bulan ini</p>
                <div class="relative h-10 sm:h-12">
                    <svg class="w-full h-full" viewBox="0 0 200 50" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                            :points="trenLinePoints"/>
                        <polyline fill="url(#lineGrad)" stroke="none"
                            :points="trenAreaPoints"/>
                        <defs>
                            <linearGradient id="lineGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#10b981" stop-opacity="0.15"/>
                                <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="flex justify-between mt-1">
                    <template x-for="(d, i) in stats.trenMingguan" :key="'lbl2-' + i">
                        <span class="text-[9px] sm:text-[10px] text-gray-400 flex-1 text-center" x-text="d.label"></span>
                    </template>
                </div>
            </div>

            {{-- Card 3: Target Operasional (Dark Card, lebar penuh di layar kecil) --}}
            <div class="relative col-span-2 lg:col-span-1 overflow-hidden bg-gradient-to-br from-slate-900 via-gray-900 to-indigo-950 rounded-2xl p-4 sm:p-5 text-white shadow-xl shadow-indigo-950/25 ring-1 ring-white/10 dash-card-hover tilt anim-fade-scale anim-delay-3">
                <div class="absolute -top-12 -right-10 w-44 h-44 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-14 -left-10 w-40 h-40 bg-cyan-400/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="flex items-start justify-between gap-2 mb-4">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-400">Target Operasional Bulanan</p>
                        <p class="text-2xl sm:text-3xl font-bold text-white mt-1 num" x-text="stats.target.persen + '%'"></p>
                    </div>
                    <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center ring-1 ring-white/15">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-gray-400">Progress</span>
                        <span class="text-emerald-400 font-semibold" x-text="stats.target.persen + '%'"></span>
                    </div>
                    <div class="w-full bg-white/10 rounded-full h-2.5">
                        <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-600" :style="'width:' + stats.target.persen + '%'"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-4">
                    <div class="bg-white/5 rounded-xl p-3">
                        <p class="text-xs text-gray-400">Target</p>
                        <p class="text-lg font-bold text-white mt-0.5" x-text="stats.target.bulanan"></p>
                    </div>
                    <div class="bg-white/5 rounded-xl p-3">
                        <p class="text-xs text-gray-400">Tercapai</p>
                        <p class="text-lg font-bold text-white mt-0.5" x-text="stats.target.tercapai"></p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 2: Data Detail --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mb-6">

            {{-- Tabel Penugasan Terbaru --}}
            <div class="lg:col-span-3 dash-card overflow-hidden anim-fade-scale anim-delay-4">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Penugasan Teknisi Hari Ini</h3>
                        <p class="text-xs text-gray-400 mt-0.5" x-text="Math.min(operasionalHariIni.length, 5) + ' dari ' + operasionalHariIni.length + ' penugasan'"></p>
                    </div>
                    <button @click="$store.nav.go('operasional')" class="text-xs font-semibold text-gray-500 hover:text-gray-700 transition-colors">Lihat Semua</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 text-left">
                                <th class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Teknisi</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Lokasi / ODP</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(op, i) in operasionalHariIni.slice(0, 5)" :key="op.id">
                                <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 60) + 'ms'">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-7 h-7 bg-gray-100 rounded-full flex items-center justify-center text-[10px] font-bold text-gray-600" x-text="op.teknisi.split(' ').map(n=>n[0]).join('')"></div>
                                            <span class="font-medium text-gray-900 text-sm" x-text="op.teknisi"></span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 text-gray-500 text-sm">{{ now()->format('d M Y') }}</td>
                                    <td class="px-5 py-3 text-gray-600 text-sm" x-text="op.lokasi"></td>
                                    <td class="px-5 py-3">
                                        <span :class="{
                                                'bg-emerald-50 text-emerald-700': op.status === 'Selesai',
                                                'bg-amber-50 text-amber-700 animate-pulse': op.status === 'Proses',
                                                'bg-gray-100 text-gray-600': op.status === 'Belum Dikerjakan'
                                              }"
                                              class="badge" x-text="op.status"></span>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="operasional.length === 0">
                                <td colspan="4" class="px-5 py-14 text-center">
                                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-gray-50 ring-1 ring-gray-100 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada penugasan hari ini</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Penugasan baru akan tampil di sini.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Status Kehadiran / Persentase --}}
            <div class="lg:col-span-2 dash-card p-5 anim-fade-scale anim-delay-5">
                <h3 class="text-sm font-bold text-gray-900 mb-1">Status Kehadiran Minggu Ini</h3>
                <p class="text-xs text-gray-400 mb-5">Persentase kehadiran karyawan aktif</p>

                <div class="space-y-4">
                    {{-- Hadir --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 bg-gray-900 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Hadir</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900 num" x-text="stats.kehadiranPct.hadir + '%'"></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill bg-gray-900" :style="'width:' + stats.kehadiranPct.hadir + '%'"></div>
                        </div>
                    </div>

                    {{-- Lapangan --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 bg-emerald-500 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Lapangan</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900 num" x-text="stats.kehadiranPct.lapangan + '%'"></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill bg-emerald-500" :style="'width:' + stats.kehadiranPct.lapangan + '%'"></div>
                        </div>
                    </div>

                    {{-- Izin --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 bg-blue-500 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Izin / Sakit</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900 num" x-text="stats.kehadiranPct.izin + '%'"></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill bg-blue-500" :style="'width:' + stats.kehadiranPct.izin + '%'"></div>
                        </div>
                    </div>

                    {{-- Tidak Hadir --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 bg-red-400 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Tidak Hadir</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900 num" x-text="stats.kehadiranPct.alpa + '%'"></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill bg-red-400" :style="'width:' + stats.kehadiranPct.alpa + '%'"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-400">Total Karyawan Aktif</p>
                            <p class="text-lg font-bold text-gray-900 num" x-text="stats.hariIni.totalAktif"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400">Total Hadir Hari Ini</p>
                            <p class="text-lg font-bold text-emerald-600 num" x-text="stats.hariIni.hadir"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Row 3: Aktivitas Terbaru + Quick Actions --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

            {{-- Aktivitas Terbaru --}}
            <div class="lg:col-span-3 dash-card p-5 anim-fade-scale anim-delay-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Aktivitas Terbaru</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Riwayat perubahan data hari ini</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <template x-for="(act, i) in recentActivity.slice(0, 6)" :key="i">
                        <div class="flex items-start gap-3">
                            <div :class="act.color" class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5" x-html="act.icon"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate" x-text="act.title"></p>
                                <p class="text-xs text-gray-400 mt-0.5" x-text="act.subtitle"></p>
                            </div>
                            <span class="text-[10px] text-gray-400 flex-shrink-0 mt-1" x-text="act.time"></span>
                        </div>
                    </template>
                    <div x-show="recentActivity.length === 0" class="py-8 text-center text-gray-400 text-sm">Belum ada aktivitas.</div>
                </div>
            </div>

            {{-- Quick Actions / Akses Cepat --}}
            <div class="lg:col-span-2 dash-card p-5 anim-fade-scale anim-delay-7">
                <h3 class="text-sm font-bold text-gray-900 mb-1">Akses Cepat</h3>
                <p class="text-xs text-gray-400 mb-4">Menu navigasi cepat</p>
                <div class="grid grid-cols-2 gap-3">
                    <button @click="$store.nav.go('karyawan')" class="flex flex-col items-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50/50 transition-all group">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-md shadow-blue-500/25 group-hover:from-blue-400 group-hover:to-indigo-400 group-hover:-translate-y-0.5 transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-600">Karyawan</span>
                    </button>
                    <button @click="$store.nav.go('absensi')" class="flex flex-col items-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-emerald-200 hover:bg-emerald-50/50 transition-all group">
                        <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-400 rounded-xl flex items-center justify-center shadow-md shadow-emerald-500/25 group-hover:from-emerald-400 group-hover:to-teal-300 group-hover:-translate-y-0.5 transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-600">Absensi</span>
                    </button>
                    <button @click="$store.nav.go('inventaris')" class="flex flex-col items-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-purple-200 hover:bg-purple-50/50 transition-all group">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-fuchsia-500 rounded-xl flex items-center justify-center shadow-md shadow-purple-500/25 group-hover:from-purple-400 group-hover:to-fuchsia-400 group-hover:-translate-y-0.5 transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-600">Inventaris</span>
                    </button>
                    <button @click="$store.nav.go('operasional')" class="flex flex-col items-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-orange-200 hover:bg-orange-50/50 transition-all group">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-400 rounded-xl flex items-center justify-center shadow-md shadow-orange-500/25 group-hover:from-orange-400 group-hover:to-amber-300 group-hover:-translate-y-0.5 transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-600">Operasional</span>
                    </button>
                    <button @click="$store.nav.go('rekap')" class="col-span-2 flex items-center justify-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-gray-900 hover:bg-gray-50 transition-all group">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span class="text-xs font-semibold text-gray-600">Lihat Rekap Harian</span>
                    </button>
                </div>
            </div>
        </div>

    </div>

    {{-- ================================================================== --}}
    {{-- TAB CONTENT                                                        --}}
    {{-- ================================================================== --}}
    <div x-show="$store.nav.current !== 'dashboard'" x-cloak class="mt-1">
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
            {{-- Tab Bar (segmented control) --}}
            <div class="px-4 pt-3 pb-1">
                <div class="flex gap-1 overflow-x-auto main-scroll bg-slate-100/80 rounded-2xl p-1 w-max max-w-full">
                    <template x-for="tab in tabs" :key="tab.id">
                        <button @click="$store.nav.go(tab.id)"
                                :class="$store.nav.current === tab.id ? 'tab-btn active' : 'tab-btn'"
                                x-text="tab.label">
                        </button>
                    </template>
                </div>
            </div>

            <div class="p-5">

                {{-- ======================== TAB 1: DATA KARYAWAN ======================== --}}
                <div x-show="$store.nav.current === 'karyawan'" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs text-gray-400" x-text="karyawan.length + ' data'"></p>
                        <button @click="showModalKaryawan = true; resetFormKaryawan()" class="btn-primary">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Karyawan
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 text-left">
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Nama</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">NIK</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Jabatan</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">No. HP</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Status</th>
                                    <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider text-right w-28">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(k, i) in karyawan" :key="k.id">
                                    <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 45) + 'ms'">
                                        <td class="py-3 pr-4 text-gray-400" x-text="i + 1"></td>
                                        <td class="py-3 pr-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 text-xs font-bold" x-text="k.nama.split(' ').map(n=>n[0]).join('')"></div>
                                                <span class="font-medium text-gray-900" x-text="k.nama"></span>
                                            </div>
                                        </td>
                                        <td class="py-3 pr-4 text-gray-500 font-mono text-xs" x-text="k.nik"></td>
                                        <td class="py-3 pr-4 text-gray-600" x-text="k.jabatan"></td>
                                        <td class="py-3 pr-4 text-gray-500 font-mono text-xs" x-text="k.hp"></td>
                                        <td class="py-3 pr-4">
                                            <span :class="k.status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : k.status === 'Cuti' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700'"
                                                  class="badge" x-text="k.status"></span>
                                        </td>
                                        <td class="py-3 text-right">
                                            <button @click="editKaryawan(k)" class="action-btn text-blue-600 hover:bg-blue-50">Edit</button>
                                            <button @click="deleteKaryawan(k.id)" class="action-btn text-red-500 hover:bg-red-50 ml-1">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="karyawan.length === 0">
                                    <td colspan="7" class="py-14 text-center">
                                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-gray-50 ring-1 ring-gray-100 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada data karyawan</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Tambahkan karyawan pertama untuk mulai mendata.</p>
                                </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ======================== TAB 2: ABSENSI ======================== --}}
                <div x-show="$store.nav.current === 'absensi'" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs text-gray-400" x-text="absensi.length + ' data'"></p>
                        <button @click="showModalAbsensi = true; resetFormAbsensi()" class="btn-primary">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Input Manual
                        </button>
                    </div>

                    {{-- Absen Cepat: 1 klik per karyawan --}}
                    <div class="rounded-2xl p-4 sm:p-5 mb-5 bg-gradient-to-br from-blue-50/90 via-white to-emerald-50/70 border border-blue-100/80 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h4 class="text-sm font-bold text-gray-900">Absen Cepat</h4>
                                <p class="text-xs text-gray-400 capitalize" x-text="hariIniLabel"></p>
                            </div>
                            <span class="text-xs font-semibold text-emerald-600" x-text="absensiHariIni.length + '/' + karyawanAktif.length + ' tercatat'"></span>
                        </div>
                        <div class="space-y-2">
                            <template x-for="k in karyawanAktif" :key="'q-' + k.id">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-2 bg-white rounded-xl border border-gray-100 px-3 py-2">
                                    <div class="w-7 h-7 bg-gray-100 rounded-full flex items-center justify-center text-[10px] font-bold text-gray-600 flex-shrink-0" x-text="k.nama.split(' ').map(n=>n[0]).join('')"></div>
                                    <span class="text-sm font-medium text-gray-800 truncate flex-1 min-w-[8rem]" x-text="k.nama"></span>
                                    <div class="flex gap-1">
                                        <template x-for="s in ['Hadir','Tugas Lapangan','Izin','Sakit']" :key="k.id + '-' + s">
                                            <button @click="quickAbsen(k.id, s)"
                                                    :class="absensiStatusOf(k.id) === s
                                                        ? ({ 'Hadir': 'bg-emerald-500 text-white', 'Tugas Lapangan': 'bg-blue-500 text-white', 'Izin': 'bg-amber-500 text-white', 'Sakit': 'bg-red-500 text-white' })[s]
                                                        : 'bg-gray-50 text-gray-500 hover:bg-gray-200'"
                                                    class="px-2 py-1 rounded-lg text-[10px] font-semibold transition-colors whitespace-nowrap"
                                                    x-text="s === 'Tugas Lapangan' ? 'Lapangan' : s"></button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                            <div x-show="karyawanAktif.length === 0" class="py-6 text-center text-gray-400 text-sm">Tambahkan karyawan aktif terlebih dulu.</div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 text-left">
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Nama Karyawan</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Tanggal</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Jam Masuk</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Status</th>
                                    <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider text-right w-20">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(a, i) in absensi" :key="a.id">
                                    <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 45) + 'ms'">
                                        <td class="py-3 pr-4 text-gray-400" x-text="i + 1"></td>
                                        <td class="py-3 pr-4 font-medium text-gray-900" x-text="a.nama"></td>
                                        <td class="py-3 pr-4 text-gray-600" x-text="a.tanggal"></td>
                                        <td class="py-3 pr-4 text-gray-500 font-mono text-xs" x-text="a.jam"></td>
                                        <td class="py-3 pr-4">
                                            <span :class="{
                                                    'bg-emerald-50 text-emerald-700': a.status === 'Hadir',
                                                    'bg-amber-50 text-amber-700': a.status === 'Izin',
                                                    'bg-red-50 text-red-700': a.status === 'Sakit',
                                                    'bg-blue-50 text-blue-700': a.status === 'Tugas Lapangan'
                                                  }"
                                                  class="badge" x-text="a.status"></span>
                                        </td>
                                        <td class="py-3 text-right">
                                            <button @click="deleteAbsensi(a.id)" class="action-btn text-red-500 hover:bg-red-50">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="absensi.length === 0">
                                    <td colspan="6" class="py-14 text-center">
                                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-gray-50 ring-1 ring-gray-100 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada data absensi hari ini</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Gunakan Absen Cepat atau input manual.</p>
                                </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ======================== TAB 3: INVENTARIS ======================== --}}
                <div x-show="$store.nav.current === 'inventaris'" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs text-gray-400" x-text="inventaris.length + ' item'"></p>
                        <button @click="showModalInventaris = true; resetFormInventaris()" class="btn-primary">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Alat
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 text-left">
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Nama Alat</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider text-center">Jumlah</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Kondisi</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Penanggung Jawab</th>
                                    <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider text-right w-28">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(inv, i) in inventaris" :key="inv.id">
                                    <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 45) + 'ms'">
                                        <td class="py-3 pr-4 text-gray-400" x-text="i + 1"></td>
                                        <td class="py-3 pr-4 font-medium text-gray-900" x-text="inv.nama"></td>
                                        <td class="py-3 pr-4 text-gray-600 text-center font-semibold" x-text="inv.jumlah"></td>
                                        <td class="py-3 pr-4">
                                            <span :class="{
                                                    'bg-emerald-50 text-emerald-700': inv.kondisi === 'Baik',
                                                    'bg-amber-50 text-amber-700': inv.kondisi === 'Perlu Perbaikan',
                                                    'bg-red-50 text-red-700': inv.kondisi === 'Rusak'
                                                  }"
                                                  class="badge" x-text="inv.kondisi"></span>
                                        </td>
                                        <td class="py-3 pr-4 text-gray-600" x-text="inv.pj"></td>
                                        <td class="py-3 text-right">
                                            <button @click="editInventaris(inv)" class="action-btn text-blue-600 hover:bg-blue-50">Edit</button>
                                            <button @click="deleteInventaris(inv.id)" class="action-btn text-red-500 hover:bg-red-50 ml-1">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="inventaris.length === 0">
                                    <td colspan="6" class="py-14 text-center">
                                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-gray-50 ring-1 ring-gray-100 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada data inventaris</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Catat aset dan stok material di sini.</p>
                                </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ======================== TAB 4: OPERASIONAL ======================== --}}
                <div x-show="$store.nav.current === 'operasional'" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs text-gray-400" x-text="operasional.length + ' penugasan'"></p>
                        <button @click="showModalOperasional = true; resetFormOperasional()" class="btn-primary">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Penugasan
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 text-left">
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Teknisi</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Jenis Pekerjaan</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Lokasi / ODP</th>
                                    <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Status</th>
                                    <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider text-right w-28">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(op, i) in operasional" :key="op.id">
                                    <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 45) + 'ms'">
                                        <td class="py-3 pr-4 text-gray-400" x-text="i + 1"></td>
                                        <td class="py-3 pr-4 font-medium text-gray-900" x-text="op.teknisi"></td>
                                        <td class="py-3 pr-4">
                                            <span :class="{
                                                    'bg-blue-50 text-blue-700': op.jenis === 'Pasang Baru',
                                                    'bg-orange-50 text-orange-700': op.jenis === 'Troubleshooting',
                                                    'bg-teal-50 text-teal-700': op.jenis === 'Maintenance'
                                                  }"
                                                  class="badge" x-text="op.jenis"></span>
                                        </td>
                                        <td class="py-3 pr-4 text-gray-600" x-text="op.lokasi"></td>
                                        <td class="py-3 pr-4">
                                            <button @click="cycleOperasionalStatus(op)" title="Klik untuk ubah status"
                                                    :class="{
                                                        'bg-emerald-50 text-emerald-700 hover:bg-emerald-100': op.status === 'Selesai',
                                                        'bg-amber-50 text-amber-700 hover:bg-amber-100 animate-pulse': op.status === 'Proses',
                                                        'bg-gray-100 text-gray-600 hover:bg-gray-200': op.status === 'Belum Dikerjakan'
                                                      }"
                                                      class="badge cursor-pointer transition-colors" x-text="op.status"></button>
                                        </td>
                                        <td class="py-3 text-right">
                                            <button @click="editOperasional(op)" class="action-btn text-blue-600 hover:bg-blue-50">Edit</button>
                                            <button @click="deleteOperasional(op.id)" class="action-btn text-red-500 hover:bg-red-50 ml-1">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="operasional.length === 0">
                                    <td colspan="6" class="py-14 text-center">
                                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-gray-50 ring-1 ring-gray-100 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada penugasan hari ini</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Buat penugasan baru untuk teknisi lapangan.</p>
                                </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ======================== TAB 5: REKAP ======================== --}}
                <div x-show="$store.nav.current === 'rekap'" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0">

                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <h3 class="text-base font-bold text-gray-900">Rekap Harian</h3>
                            <p class="text-xs text-gray-400 capitalize mt-0.5" x-text="hariIniLabel"></p>
                        </div>
                        <div class="flex gap-2">
                            <button @click="exportRekap('harian')" class="flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white rounded-lg text-xs font-semibold shadow-md shadow-emerald-500/30 transition-all hover:-translate-y-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Excel
                            </button>
                            <button @click="exportRekap('harian_word')" class="flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white rounded-lg text-xs font-semibold shadow-md shadow-blue-500/30 transition-all hover:-translate-y-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Word
                            </button>
                        </div>
                    </div>

                    {{-- Stat Cards --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 mb-5">
                        <div class="bg-gradient-to-br from-slate-900 via-gray-900 to-indigo-950 rounded-2xl p-4 sm:p-5 text-white shadow-lg shadow-gray-900/25 ring-1 ring-white/10">
                            <p class="text-xs sm:text-sm text-gray-400">Total Karyawan</p>
                            <p class="text-2xl sm:text-3xl font-bold mt-2 num" x-text="karyawan.length"></p>
                        </div>
                        <div class="bg-gradient-to-br from-emerald-500 to-teal-500 rounded-2xl p-4 sm:p-5 text-white shadow-lg shadow-emerald-500/30">
                            <p class="text-xs sm:text-sm text-emerald-100">Hadir Hari Ini</p>
                            <p class="text-2xl sm:text-3xl font-bold mt-2 num" x-text="absensiHariIni.filter(a => a.status === 'Hadir').length"></p>
                        </div>
                        <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl p-4 sm:p-5 text-white shadow-lg shadow-orange-500/30">
                            <p class="text-xs sm:text-sm text-orange-100">Penugasan Hari Ini</p>
                            <p class="text-2xl sm:text-3xl font-bold mt-2 num" x-text="operasionalHariIni.length"></p>
                        </div>
                        <div class="bg-gradient-to-br from-purple-500 to-fuchsia-500 rounded-2xl p-4 sm:p-5 text-white shadow-lg shadow-purple-500/30">
                            <p class="text-xs sm:text-sm text-purple-100">Unit Baik</p>
                            <p class="text-2xl sm:text-3xl font-bold mt-2 num" x-text="inventaris.filter(v => v.kondisi === 'Baik').reduce((s, v) => s + v.jumlah, 0)"></p>
                        </div>
                    </div>

                    {{-- ============ KARYAWAN ============ --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-5">
                        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                            <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Karyawan</p>
                            <span class="text-xs font-semibold text-gray-500" x-text="karyawan.length + ' orang'"></span>
                        </div>
                        <div class="overflow-x-auto px-5 py-4">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 text-left">
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Nama</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">NIK</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Jabatan</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">No. HP</th>
                                        <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(k, i) in karyawan" :key="k.id">
                                        <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 45) + 'ms'">
                                            <td class="py-3 pr-4 text-gray-500" x-text="i + 1"></td>
                                            <td class="py-3 pr-4 font-medium text-gray-900" x-text="k.nama"></td>
                                            <td class="py-3 pr-4 text-gray-600 font-mono text-xs" x-text="k.nik"></td>
                                            <td class="py-3 pr-4 text-gray-600" x-text="k.jabatan"></td>
                                            <td class="py-3 pr-4 text-gray-600 text-xs" x-text="k.hp"></td>
                                            <td class="py-3">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium"
                                                    :class="k.status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : k.status === 'Cuti' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700'"
                                                    x-text="k.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ============ ABSENSI HARI INI ============ --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-5">
                        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                            <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Absensi Hari Ini</p>
                            <span class="text-xs font-semibold text-emerald-600" x-text="absensiHariIni.filter(a => a.status === 'Hadir').length + '/' + absensiHariIni.length + ' hadir'"></span>
                        </div>
                        <div class="overflow-x-auto px-5 py-4">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 text-left">
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Nama</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Jam</th>
                                        <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(a, i) in absensiHariIni" :key="a.id">
                                        <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 45) + 'ms'">
                                            <td class="py-3 pr-4 text-gray-500" x-text="i + 1"></td>
                                            <td class="py-3 pr-4 font-medium text-gray-900" x-text="a.nama"></td>
                                            <td class="py-3 pr-4 text-gray-600 font-mono text-xs" x-text="a.jam"></td>
                                            <td class="py-3">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium"
                                                    :class="{
                                                        'bg-emerald-50 text-emerald-700': a.status === 'Hadir',
                                                        'bg-amber-50 text-amber-700': a.status === 'Izin',
                                                        'bg-red-50 text-red-700': a.status === 'Sakit',
                                                        'bg-blue-50 text-blue-700': a.status === 'Tugas Lapangan'
                                                    }"
                                                    x-text="a.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="absensiHariIni.length === 0">
                                        <td colspan="4" class="py-12 text-center">
                                    <div class="w-11 h-11 mx-auto mb-3 rounded-2xl bg-gray-50 ring-1 ring-gray-100 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Belum ada data absensi hari ini</p>
                                </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ============ OPERASIONAL HARI INI ============ --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-5">
                        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                            <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Operasional Hari Ini</p>
                            <span class="text-xs font-semibold text-orange-600" x-text="operasionalHariIni.filter(o => o.status === 'Selesai').length + '/' + operasionalHariIni.length + ' selesai'"></span>
                        </div>
                        <div class="overflow-x-auto px-5 py-4">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 text-left">
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Teknisi</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Jenis</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Lokasi</th>
                                        <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(o, i) in operasionalHariIni" :key="o.id">
                                        <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 45) + 'ms'">
                                            <td class="py-3 pr-4 text-gray-500" x-text="i + 1"></td>
                                            <td class="py-3 pr-4 font-medium text-gray-900" x-text="o.teknisi"></td>
                                            <td class="py-3 pr-4">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium"
                                                    :class="{
                                                        'bg-blue-50 text-blue-700': o.jenis === 'Pasang Baru',
                                                        'bg-orange-50 text-orange-700': o.jenis === 'Troubleshooting',
                                                        'bg-teal-50 text-teal-700': o.jenis === 'Maintenance'
                                                    }"
                                                    x-text="o.jenis"></span>
                                            </td>
                                            <td class="py-3 pr-4 text-gray-600 text-xs" x-text="o.lokasi"></td>
                                            <td class="py-3">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium"
                                                    :class="{
                                                        'bg-emerald-50 text-emerald-700': o.status === 'Selesai',
                                                        'bg-amber-50 text-amber-700 animate-pulse': o.status === 'Proses',
                                                        'bg-gray-100 text-gray-600': o.status === 'Belum Dikerjakan'
                                                    }"
                                                    x-text="o.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="operasionalHariIni.length === 0">
                                        <td colspan="5" class="py-12 text-center">
                                        <div class="w-11 h-11 mx-auto mb-3 rounded-2xl bg-gray-50 ring-1 ring-gray-100 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </div>
                                        <p class="text-sm font-medium text-gray-500">Tidak ada penugasan hari ini</p>
                                    </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ============ INVENTARIS ============ --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
                        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                            <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Inventaris</p>
                            <span class="text-xs font-semibold text-purple-600" x-text="inventaris.reduce((s, v) => s + v.jumlah, 0) + ' unit'"></span>
                        </div>
                        <div class="overflow-x-auto px-5 py-4">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 text-left">
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Nama Barang</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider text-center">Jumlah</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Kondisi</th>
                                        <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Penanggung Jawab</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(v, i) in inventaris" :key="v.id">
                                        <tr class="data-row border-b border-gray-50 row-in" :style="'animation-delay:' + (i * 45) + 'ms'">
                                            <td class="py-3 pr-4 text-gray-500" x-text="i + 1"></td>
                                            <td class="py-3 pr-4 font-medium text-gray-900" x-text="v.nama"></td>
                                            <td class="py-3 pr-4 text-center font-semibold text-gray-700" x-text="v.jumlah"></td>
                                            <td class="py-3 pr-4">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium"
                                                    :class="{
                                                        'bg-emerald-50 text-emerald-700': v.kondisi === 'Baik',
                                                        'bg-amber-50 text-amber-700': v.kondisi === 'Perlu Perbaikan',
                                                        'bg-red-50 text-red-700': v.kondisi === 'Rusak'
                                                    }"
                                                    x-text="v.kondisi"></span>
                                            </td>
                                            <td class="py-3 text-gray-600" x-text="v.pj"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- ================================================================== --}}
    {{-- MODALS                                                             --}}
    {{-- ================================================================== --}}
    @include('layouts._modals')

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    if (!Alpine.store('nav')) {
        Alpine.store('nav', { current: 'dashboard', go(tab) { this.current = tab; } });
    }
});

function dashboard() {
    return {
        tabs: [
            { id: 'karyawan', label: 'Data Karyawan' },
            { id: 'absensi', label: 'Absensi Harian' },
            { id: 'inventaris', label: 'Inventaris Alat' },
            { id: 'operasional', label: 'Data Operasional' },
            { id: 'rekap', label: 'Rekap Harian' },
        ],

        syncTab() {
            if (!this.$store.nav.current) this.$store.nav.current = 'dashboard';
        },

        showModalKaryawan: false,
        showModalAbsensi: false,
        showModalInventaris: false,
        showModalOperasional: false,
        editingKaryawan: false,
        editingInventaris: false,
        editingOperasional: false,

        karyawan: [],
        formKaryawan: { id: null, nama: '', nik: '', jabatan: '', hp: '', status: 'Aktif' },

        async api(url, method, body) {
            const res = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: body ? JSON.stringify(body) : undefined,
            });
            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                throw new Error(err.message || 'Terjadi kesalahan saat menyimpan data.');
            }
            return res.status === 204 ? null : res.json();
        },

        resetFormKaryawan() {
            this.editingKaryawan = false;
            this.formKaryawan = { id: null, nama: '', nik: '', jabatan: '', hp: '', status: 'Aktif' };
        },
        async saveKaryawan() {
            try {
                const saved = this.editingKaryawan
                    ? await this.api('/karyawan/' + this.formKaryawan.id, 'PUT', this.formKaryawan)
                    : await this.api('/karyawan', 'POST', this.formKaryawan);
                if (this.editingKaryawan) {
                    const idx = this.karyawan.findIndex(k => k.id === saved.id);
                    if (idx !== -1) this.karyawan[idx] = saved;
                } else {
                    this.karyawan.push(saved);
                }
                this.showModalKaryawan = false;
                this.resetFormKaryawan();
                this.updateRecentActivity();
            } catch (e) { alert(e.message); }
        },
        editKaryawan(k) {
            this.editingKaryawan = true;
            this.formKaryawan = { ...k };
            this.showModalKaryawan = true;
        },
        async deleteKaryawan(id) {
            if (!confirm('Hapus data karyawan ini?')) return;
            try {
                await this.api('/karyawan/' + id, 'DELETE');
                this.karyawan = this.karyawan.filter(k => k.id !== id);
                this.updateRecentActivity();
            } catch (e) { alert(e.message); }
        },

        absensi: [],
        formAbsensi: { id: null, karyawan_id: '', tanggal: '', jam: '', status: 'Hadir' },

        resetFormAbsensi() {
            this.formAbsensi = {
                id: null, karyawan_id: '',
                tanggal: new Date().toISOString().slice(0, 10),
                jam: new Date().toTimeString().slice(0, 5), status: 'Hadir'
            };
        },
        async saveAbsensi() {
            try {
                const saved = await this.api('/absensi', 'POST', this.formAbsensi);
                // Backend upsert per karyawan+tanggal: ganti catatan lama, jangan dobel.
                const idx = this.absensi.findIndex(a => a.karyawan_id === saved.karyawan_id && a.tanggal === saved.tanggal);
                if (idx !== -1) this.absensi[idx] = saved; else this.absensi.push(saved);
                this.showModalAbsensi = false;
                this.resetFormAbsensi();
                this.refreshStats();
                this.updateRecentActivity();
            } catch (e) { alert(e.message); }
        },
        async deleteAbsensi(id) {
            if (!confirm('Hapus data absensi ini?')) return;
            try {
                await this.api('/absensi/' + id, 'DELETE');
                this.absensi = this.absensi.filter(a => a.id !== id);
                this.updateRecentActivity();
            } catch (e) { alert(e.message); }
        },

        inventaris: [],
        formInventaris: { id: null, nama: '', jumlah: 1, kondisi: 'Baik', pj: '' },

        resetFormInventaris() {
            this.editingInventaris = false;
            this.formInventaris = { id: null, nama: '', jumlah: 1, kondisi: 'Baik', pj: '' };
        },
        async saveInventaris() {
            try {
                const saved = this.editingInventaris
                    ? await this.api('/inventaris/' + this.formInventaris.id, 'PUT', this.formInventaris)
                    : await this.api('/inventaris', 'POST', this.formInventaris);
                if (this.editingInventaris) {
                    const idx = this.inventaris.findIndex(inv => inv.id === saved.id);
                    if (idx !== -1) this.inventaris[idx] = saved;
                } else {
                    this.inventaris.push(saved);
                }
                this.showModalInventaris = false;
                this.resetFormInventaris();
            } catch (e) { alert(e.message); }
        },
        editInventaris(inv) {
            this.editingInventaris = true;
            this.formInventaris = { ...inv };
            this.showModalInventaris = true;
        },
        async deleteInventaris(id) {
            if (!confirm('Hapus data inventaris ini?')) return;
            try {
                await this.api('/inventaris/' + id, 'DELETE');
                this.inventaris = this.inventaris.filter(inv => inv.id !== id);
            } catch (e) { alert(e.message); }
        },

        operasional: [],
        formOperasional: { id: null, karyawan_id: '', jenis: 'Pasang Baru', lokasi: '', tanggal: '', status: 'Belum Dikerjakan' },

        resetFormOperasional() {
            this.editingOperasional = false;
            this.formOperasional = { id: null, karyawan_id: '', jenis: 'Pasang Baru', lokasi: '', tanggal: new Date().toISOString().slice(0, 10), status: 'Belum Dikerjakan' };
        },
        async saveOperasional() {
            try {
                const saved = this.editingOperasional
                    ? await this.api('/operasional/' + this.formOperasional.id, 'PUT', this.formOperasional)
                    : await this.api('/operasional', 'POST', this.formOperasional);
                if (this.editingOperasional) {
                    const idx = this.operasional.findIndex(op => op.id === saved.id);
                    if (idx !== -1) this.operasional[idx] = saved;
                } else {
                    this.operasional.push(saved);
                }
                this.showModalOperasional = false;
                this.resetFormOperasional();
                this.updateRecentActivity();
            } catch (e) { alert(e.message); }
        },
        editOperasional(op) {
            this.editingOperasional = true;
            this.formOperasional = { ...op };
            this.showModalOperasional = true;
        },
        async deleteOperasional(id) {
            if (!confirm('Hapus data penugasan ini?')) return;
            try {
                await this.api('/operasional/' + id, 'DELETE');
                this.operasional = this.operasional.filter(op => op.id !== id);
                this.updateRecentActivity();
            } catch (e) { alert(e.message); }
        },

        // Statistik dari server (/stats)
        stats: {
            hariIni: { totalAktif: 0, hadir: 0, tugasLapangan: 0, izinSakit: 0, belumAbsen: 0, penugasan: 0, penugasanSelesai: 0 },
            bulanIni: { pasangBaru: 0, troubleshooting: 0, maintenance: 0 },
            target: { bulanan: 50, tercapai: 0, persen: 0 },
            kehadiranPct: { hadir: 0, lapangan: 0, izin: 0, alpa: 0 },
            trenMingguan: [],
        },

        get karyawanAktif() { return this.karyawan.filter(k => k.status === 'Aktif'); },

        get miniBarData() {
            const vals = this.stats.trenMingguan.map(d => d.pasang_baru);
            const max = Math.max(...vals, 1);
            return vals.map(v => Math.max(8, Math.round((v / max) * 100)));
        },

        get trenLinePoints() { return this.trenPoints(false); },
        get trenAreaPoints() { return this.trenPoints(true); },

        trenPoints(withBase) {
            const vals = this.stats.trenMingguan.map(d => d.troubleshooting);
            const max = Math.max(...vals, 1);
            const step = vals.length > 1 ? 200 / (vals.length - 1) : 200;
            const pts = vals.map((v, i) => (i * step).toFixed(1) + ',' + (45 - (v / max) * 40).toFixed(1));
            return withBase ? '0,50 ' + pts.join(' ') + ' 200,50' : pts.join(' ');
        },

        async refreshStats() {
            try {
                this.stats = await fetch('/stats', { headers: { 'Accept': 'application/json' } }).then(r => r.json());
            } catch (e) { console.error('Gagal memuat statistik:', e); }
        },

        absensiStatusOf(karyawanId) {
            const a = this.absensiHariIni.find(x => x.karyawan_id === Number(karyawanId));
            return a ? a.status : null;
        },

        async quickAbsen(karyawanId, status) {
            try {
                const saved = await this.api('/absensi/quick', 'POST', { karyawan_id: karyawanId, status });
                const idx = this.absensi.findIndex(a => a.id === saved.id);
                if (idx !== -1) this.absensi[idx] = saved; else this.absensi.push(saved);
                this.refreshStats();
                this.updateRecentActivity();
            } catch (e) { alert(e.message); }
        },

        async cycleOperasionalStatus(op) {
            const urutan = ['Belum Dikerjakan', 'Proses', 'Selesai'];
            const next = urutan[(urutan.indexOf(op.status) + 1) % urutan.length];
            try {
                const saved = await this.api('/operasional/' + op.id + '/status', 'PATCH', { status: next });
                const idx = this.operasional.findIndex(o => o.id === saved.id);
                if (idx !== -1) this.operasional[idx] = saved;
                this.refreshStats();
                this.updateRecentActivity();
            } catch (e) { alert(e.message); }
        },

        hariIniLabel: '',

        get todayISO() { return new Date().toISOString().slice(0, 10); },
        get absensiHariIni() { return this.absensi.filter(a => a.tanggal === this.todayISO); },
        get operasionalHariIni() { return this.operasional.filter(o => o.tanggal === this.todayISO); },

        exportToExcel(title, sections) {
            let html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8">';
            html += '<style>';
            html += 'body{font-family:Calibri,sans-serif;margin:20px;}';
            html += 'h1{color:#1F2937;font-size:20px;margin-bottom:4px;}';
            html += '.subtitle{color:#9ca3af;font-size:11px;margin-bottom:20px;}';
            html += 'h2{color:#374151;font-size:14px;margin:20px 0 8px 0;border-bottom:2px solid #e5e7eb;padding-bottom:4px;}';
            html += '.stat-grid{margin-bottom:16px;}';
            html += '.stat-grid td{padding:8px 14px;font-size:12px;font-weight:bold;color:#1F2937;background:#f9fafb;border:1px solid #e5e7eb;}';
            html += '.stat-grid .label{font-weight:normal;color:#6b7280;background:#fff;}';
            html += 'table{border-collapse:collapse;width:100%;margin-bottom:16px;}';
            html += 'th{background:#1F2937;color:#fff;padding:8px 12px;text-align:left;font-size:11px;font-weight:bold;}';
            html += 'td{padding:6px 12px;border:1px solid #e5e7eb;font-size:11px;}';
            html += 'tr:nth-child(even){background:#f9fafb;}';
            html += '</style></head><body>';
            html += '<h1>' + title + '</h1>';
            html += '<p class="subtitle">PERDATA — ' + new Date().toLocaleDateString('id-ID', { dateStyle: 'full' }) + '</p>';
            sections.forEach(s => {
                if (s.type === 'stats') {
                    html += '<h2>' + s.label + '</h2><table class="stat-grid"><tr>';
                    s.items.forEach(item => {
                        html += '<td class="label">' + item.label + '</td><td>' + item.value + '</td>';
                    });
                    html += '</tr></table>';
                } else if (s.type === 'breakdown') {
                    html += '<h2>' + s.label + '</h2><table><thead><tr>';
                    s.headers.forEach(h => { html += '<th>' + h + '</th>'; });
                    html += '</tr></thead><tbody>';
                    s.rows.forEach(row => {
                        html += '<tr>';
                        row.forEach(cell => { html += '<td>' + cell + '</td>'; });
                        html += '</tr>';
                    });
                    html += '</tbody></table>';
                } else if (s.type === 'table') {
                    html += '<h2>' + s.label + '</h2><table><thead><tr>';
                    s.headers.forEach(h => { html += '<th>' + h + '</th>'; });
                    html += '</tr></thead><tbody>';
                    s.rows.forEach(row => {
                        html += '<tr>';
                        row.forEach(cell => { html += '<td>' + cell + '</td>'; });
                        html += '</tr>';
                    });
                    html += '</tbody></table>';
                }
            });
            html += '</body></html>';
            const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
            window.open(URL.createObjectURL(blob), '_blank');
        },

        exportToWord(title, sections) {
            let html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word"><head><meta charset="UTF-8">';
            html += '<style>';
            html += 'body{font-family:Calibri,sans-serif;margin:20px;}';
            html += 'h1{color:#1F2937;font-size:20px;margin-bottom:4px;}';
            html += '.subtitle{color:#9ca3af;font-size:11px;margin-bottom:20px;}';
            html += 'h2{color:#374151;font-size:14px;margin:20px 0 8px 0;border-bottom:2px solid #e5e7eb;padding-bottom:4px;}';
            html += '.stat-grid td{padding:8px 14px;font-size:12px;font-weight:bold;color:#1F2937;background:#f9fafb;border:1px solid #e5e7eb;}';
            html += '.stat-grid .label{font-weight:normal;color:#6b7280;background:#fff;}';
            html += 'table{border-collapse:collapse;width:100%;margin-bottom:16px;}';
            html += 'th{background:#1F2937;color:#fff;padding:8px 12px;text-align:left;font-size:11px;}';
            html += 'td{padding:6px 12px;border:1px solid #e5e7eb;font-size:11px;}';
            html += 'tr:nth-child(even){background:#f9fafb;}';
            html += '</style></head><body>';
            html += '<h1>' + title + '</h1>';
            html += '<p class="subtitle">PERDATA — Dicetak pada ' + new Date().toLocaleDateString('id-ID', { dateStyle: 'full' }) + '</p>';
            sections.forEach(s => {
                if (s.type === 'stats') {
                    html += '<h2>' + s.label + '</h2><table class="stat-grid"><tr>';
                    s.items.forEach(item => {
                        html += '<td class="label">' + item.label + '</td><td>' + item.value + '</td>';
                    });
                    html += '</tr></table>';
                } else if (s.type === 'breakdown') {
                    html += '<h2>' + s.label + '</h2><table><thead><tr>';
                    s.headers.forEach(h => { html += '<th>' + h + '</th>'; });
                    html += '</tr></thead><tbody>';
                    s.rows.forEach(row => {
                        html += '<tr>';
                        row.forEach(cell => { html += '<td>' + cell + '</td>'; });
                        html += '</tr>';
                    });
                    html += '</tbody></table>';
                } else if (s.type === 'table') {
                    html += '<h2>' + s.label + '</h2><table><thead><tr>';
                    s.headers.forEach(h => { html += '<th>' + h + '</th>'; });
                    html += '</tr></thead><tbody>';
                    s.rows.forEach(row => {
                        html += '<tr>';
                        row.forEach(cell => { html += '<td>' + cell + '</td>'; });
                        html += '</tr>';
                    });
                    html += '</tbody></table>';
                }
            });
            html += '</body></html>';
            const blob = new Blob([html], { type: 'application/msword' });
            window.open(URL.createObjectURL(blob), '_blank');
        },

        exportRekap(type) {
            const isWord = type.endsWith('_word');
            const now = new Date().toLocaleDateString('id-ID', { dateStyle: 'long' });
            const absHariIni = this.absensiHariIni;
            const opHariIni = this.operasionalHariIni;
            const sections = [
                { type: 'stats', label: 'Ringkasan Harian', items: [
                    { label: 'Total Karyawan', value: this.karyawan.length },
                    { label: 'Karyawan Aktif', value: this.karyawan.filter(k => k.status === 'Aktif').length },
                    { label: 'Hadir Hari Ini', value: absHariIni.filter(a => a.status === 'Hadir').length },
                    { label: 'Izin/Sakit Hari Ini', value: absHariIni.filter(a => a.status === 'Izin' || a.status === 'Sakit').length },
                    { label: 'Penugasan Hari Ini', value: opHariIni.length },
                    { label: 'Selesai Hari Ini', value: opHariIni.filter(o => o.status === 'Selesai').length },
                    { label: 'Total Unit Inventaris', value: this.inventaris.reduce((s, v) => s + v.jumlah, 0) },
                    { label: 'Unit Perlu Perbaikan/Rusak', value: this.inventaris.filter(v => v.kondisi !== 'Baik').reduce((s, v) => s + v.jumlah, 0) },
                ]},
                { type: 'table', label: 'Data Karyawan', headers: ['No', 'Nama', 'NIK', 'Jabatan', 'No. HP', 'Status'], rows: this.karyawan.map((k, i) => [i + 1, k.nama, k.nik, k.jabatan, k.hp, k.status]) },
                { type: 'table', label: 'Absensi Hari Ini', headers: ['No', 'Nama', 'Jam', 'Status'], rows: absHariIni.map((a, i) => [i + 1, a.nama, a.jam, a.status]) },
                { type: 'table', label: 'Penugasan Hari Ini', headers: ['No', 'Teknisi', 'Jenis', 'Lokasi', 'Status'], rows: opHariIni.map((o, i) => [i + 1, o.teknisi, o.jenis, o.lokasi, o.status]) },
                { type: 'table', label: 'Data Inventaris', headers: ['No', 'Nama Barang', 'Jumlah', 'Kondisi', 'Penanggung Jawab'], rows: this.inventaris.map((v, i) => [i + 1, v.nama, v.jumlah, v.kondisi, v.pj]) },
            ];
            isWord ? this.exportToWord('Rekap Harian — ' + now, sections) : this.exportToExcel('Rekap Harian', sections);
        },

        recentActivity: [],

        updateRecentActivity() {
            const acts = [];
            this.operasional.slice().reverse().forEach(op => {
                const colors = {
                    'Pasang Baru': 'bg-blue-50 text-blue-600',
                    'Troubleshooting': 'bg-orange-50 text-orange-600',
                    'Maintenance': 'bg-teal-50 text-teal-600',
                };
                acts.push({
                    title: op.jenis + ' — ' + op.teknisi,
                    subtitle: op.lokasi,
                    time: op.status,
                    color: colors[op.jenis] || 'bg-gray-50 text-gray-600',
                    icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>',
                });
            });
            this.absensi.slice().reverse().forEach(a => {
                const statusColors = {
                    'Hadir': 'bg-emerald-50 text-emerald-600',
                    'Izin': 'bg-amber-50 text-amber-600',
                    'Sakit': 'bg-red-50 text-red-600',
                    'Tugas Lapangan': 'bg-blue-50 text-blue-600',
                };
                acts.push({
                    title: a.nama + ' — ' + a.status,
                    subtitle: a.tanggal + ' ' + a.jam,
                    time: a.status,
                    color: statusColors[a.status] || 'bg-gray-50 text-gray-600',
                    icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                });
            });
            this.recentActivity = acts.slice(0, 8);
        },

        async init() {
            this.hariIniLabel = new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });

            try {
                const [karyawan, absensi, operasional, inventaris, stats] = await Promise.all([
                    fetch('/karyawan').then(r => r.json()),
                    fetch('/absensi').then(r => r.json()),
                    fetch('/operasional').then(r => r.json()),
                    fetch('/inventaris').then(r => r.json()),
                    fetch('/stats').then(r => r.json()),
                ]);
                this.karyawan = karyawan;
                this.absensi = absensi;
                this.operasional = operasional;
                this.inventaris = inventaris;
                this.stats = stats;
            } catch (e) {
                console.error('Gagal memuat data:', e);
            }

            this.updateRecentActivity();
        },
    };
}
</script>
@endpush
