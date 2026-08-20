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
    ['divider' => true],
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>', 'label' => 'NOC Status', 'disabled' => true],
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>', 'label' => 'Tiket', 'disabled' => true],
    ['icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>', 'label' => 'Logbook', 'disabled' => true],
];
@endphp

@section('header-title', 'Dashboard Pendataan')

@section('content')
<div x-data="dashboard()" x-init="init()" x-effect="syncTab()">

    {{-- ================================================================== --}}
    {{-- DASHBOARD HOME                                                     --}}
    {{-- ================================================================== --}}
    <div x-show="$store.nav.current === 'dashboard'" x-cloak>

        {{-- Row 1: Statistic Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">

            {{-- Card 1: Total Pasang Baru + Mini Bar Chart --}}
            <div class="dash-card dash-card-hover p-5 anim-fade-scale anim-delay-1">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Pasang Baru</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" x-text="statsTotalPasang"></p>
                    </div>
                    <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <p class="text-xs text-emerald-600 font-semibold mb-2">+12% dari minggu lalu</p>
                <div class="flex items-end gap-1.5 h-12">
                    <template x-for="(h, i) in miniBarData" :key="i">
                        <div class="mini-chart-bar bg-emerald-400 flex-1" :style="'height:' + h + '%'"></div>
                    </template>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-[10px] text-gray-400">S</span>
                    <span class="text-[10px] text-gray-400">S</span>
                    <span class="text-[10px] text-gray-400">R</span>
                    <span class="text-[10px] text-gray-400">K</span>
                    <span class="text-[10px] text-gray-400">J</span>
                    <span class="text-[10px] text-gray-400">S</span>
                </div>
            </div>

            {{-- Card 2: Total Troubleshooting + Mini Line Chart --}}
            <div class="dash-card dash-card-hover p-5 anim-fade-scale anim-delay-2">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Troubleshooting Selesai</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" x-text="statsTotalTroubleshoot"></p>
                    </div>
                    <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-xs text-emerald-600 font-semibold mb-2">+8% dari minggu lalu</p>
                <div class="relative h-12">
                    <svg class="w-full h-full" viewBox="0 0 200 50" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                            points="0,40 33,25 66,30 100,15 133,20 166,10 200,5"/>
                        <polyline fill="url(#lineGrad)" stroke="none"
                            points="0,50 0,40 33,25 66,30 100,15 133,20 166,10 200,5 200,50"/>
                        <defs>
                            <linearGradient id="lineGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#10b981" stop-opacity="0.15"/>
                                <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-[10px] text-gray-400">M</span>
                    <span class="text-[10px] text-gray-400">T</span>
                    <span class="text-[10px] text-gray-400">W</span>
                    <span class="text-[10px] text-gray-400">T</span>
                    <span class="text-[10px] text-gray-400">F</span>
                    <span class="text-[10px] text-gray-400">S</span>
                </div>
            </div>

            {{-- Card 3: Target Operasional (Dark Card) --}}
            <div class="bg-gray-900 rounded-2xl p-5 text-white shadow-lg shadow-gray-900/10 dash-card-hover anim-fade-scale anim-delay-3">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-sm font-medium text-gray-400">Target Operasional Bulanan</p>
                        <p class="text-3xl font-bold text-white mt-1" x-text="targetProgress + '%'"></p>
                    </div>
                    <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-gray-400">Progress</span>
                        <span class="text-emerald-400 font-semibold" x-text="targetProgress + '%'"></span>
                    </div>
                    <div class="w-full bg-white/10 rounded-full h-2.5">
                        <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-600" :style="'width:' + targetProgress + '%'"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-4">
                    <div class="bg-white/5 rounded-xl p-3">
                        <p class="text-xs text-gray-400">Target</p>
                        <p class="text-lg font-bold text-white mt-0.5" x-text="targetOperasional"></p>
                    </div>
                    <div class="bg-white/5 rounded-xl p-3">
                        <p class="text-xs text-gray-400">Tercapai</p>
                        <p class="text-lg font-bold text-white mt-0.5" x-text="statsTotalPasang"></p>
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
                        <p class="text-xs text-gray-400 mt-0.5" x-text="Math.min(operasional.length, 5) + ' penugasan terbaru'"></p>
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
                            <template x-for="(op, i) in operasional.slice(0, 5)" :key="op.id">
                                <tr class="data-row border-b border-gray-50">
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
                                                'bg-amber-50 text-amber-700': op.status === 'Proses',
                                                'bg-gray-100 text-gray-600': op.status === 'Belum Dikerjakan'
                                              }"
                                              class="badge" x-text="op.status"></span>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="operasional.length === 0">
                                <td colspan="4" class="px-5 py-16 text-center text-gray-400 text-sm">Belum ada penugasan hari ini.</td>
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
                            <span class="text-sm font-bold text-gray-900" x-text="absensiHadirPct + '%'"></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill bg-gray-900" :style="'width:' + absensiHadirPct + '%'"></div>
                        </div>
                    </div>

                    {{-- Lapangan --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 bg-emerald-500 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Lapangan</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900" x-text="absensiLapanganPct + '%'"></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill bg-emerald-500" :style="'width:' + absensiLapanganPct + '%'"></div>
                        </div>
                    </div>

                    {{-- Izin --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 bg-blue-500 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Izin / Sakit</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900" x-text="absensiIzinPct + '%'"></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill bg-blue-500" :style="'width:' + absensiIzinPct + '%'"></div>
                        </div>
                    </div>

                    {{-- Tidak Hadir --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 bg-red-400 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Tidak Hadir</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900" x-text="absensiAlpaPct + '%'"></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill bg-red-400" :style="'width:' + absensiAlpaPct + '%'"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-400">Total Karyawan Aktif</p>
                            <p class="text-lg font-bold text-gray-900" x-text="karyawan.filter(k => k.status === 'Aktif').length"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400">Total Hadir Hari Ini</p>
                            <p class="text-lg font-bold text-emerald-600" x-text="absensi.filter(a => a.status === 'Hadir').length"></p>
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
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-600">Karyawan</span>
                    </button>
                    <button @click="$store.nav.go('absensi')" class="flex flex-col items-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-emerald-200 hover:bg-emerald-50/50 transition-all group">
                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-600">Absensi</span>
                    </button>
                    <button @click="$store.nav.go('inventaris')" class="flex flex-col items-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-purple-200 hover:bg-purple-50/50 transition-all group">
                        <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-600">Inventaris</span>
                    </button>
                    <button @click="$store.nav.go('operasional')" class="flex flex-col items-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-orange-200 hover:bg-orange-50/50 transition-all group">
                        <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center group-hover:bg-orange-100 transition-colors">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-600">Operasional</span>
                    </button>
                    <button @click="$store.nav.go('rekap')" class="col-span-2 flex items-center justify-center gap-2 p-3 rounded-xl border border-gray-100 hover:border-gray-900 hover:bg-gray-50 transition-all group">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span class="text-xs font-semibold text-gray-600">Lihat Rekap Mingguan</span>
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
            {{-- Desktop Tab Bar --}}
            <div class="border-b border-gray-100">
                <div class="flex">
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
                <div x-show="$store.nav.current === 'karyawan'" x-cloak>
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
                                    <tr class="data-row border-b border-gray-50">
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
                                            <span :class="k.status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : k.status === 'Cut' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700'"
                                                  class="badge" x-text="k.status"></span>
                                        </td>
                                        <td class="py-3 text-right">
                                            <button @click="editKaryawan(k)" class="action-btn text-blue-600 hover:bg-blue-50">Edit</button>
                                            <button @click="deleteKaryawan(k.id)" class="action-btn text-red-500 hover:bg-red-50 ml-1">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="karyawan.length === 0">
                                    <td colspan="7" class="py-16 text-center text-gray-400 text-sm">Belum ada data karyawan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ======================== TAB 2: ABSENSI ======================== --}}
                <div x-show="$store.nav.current === 'absensi'" x-cloak>
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs text-gray-400" x-text="absensi.length + ' data'"></p>
                        <button @click="showModalAbsensi = true; resetFormAbsensi()" class="btn-primary">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Input Absensi
                        </button>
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
                                    <tr class="data-row border-b border-gray-50">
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
                                    <td colspan="6" class="py-16 text-center text-gray-400 text-sm">Belum ada data absensi hari ini.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ======================== TAB 3: INVENTARIS ======================== --}}
                <div x-show="$store.nav.current === 'inventaris'" x-cloak>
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
                                    <tr class="data-row border-b border-gray-50">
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
                                    <td colspan="6" class="py-16 text-center text-gray-400 text-sm">Belum ada data inventaris.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ======================== TAB 4: OPERASIONAL ======================== --}}
                <div x-show="$store.nav.current === 'operasional'" x-cloak>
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
                                    <tr class="data-row border-b border-gray-50">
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
                                            <span :class="{
                                                    'bg-emerald-50 text-emerald-700': op.status === 'Selesai',
                                                    'bg-amber-50 text-amber-700': op.status === 'Proses',
                                                    'bg-gray-100 text-gray-600': op.status === 'Belum Dikerjakan'
                                                  }"
                                                  class="badge" x-text="op.status"></span>
                                        </td>
                                        <td class="py-3 text-right">
                                            <button @click="editOperasional(op)" class="action-btn text-blue-600 hover:bg-blue-50">Edit</button>
                                            <button @click="deleteOperasional(op.id)" class="action-btn text-red-500 hover:bg-red-50 ml-1">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="operasional.length === 0">
                                    <td colspan="6" class="py-16 text-center text-gray-400 text-sm">Belum ada penugasan hari ini.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ======================== TAB 5: REKAP ======================== --}}
                <div x-show="$store.nav.current === 'rekap'" x-cloak>

                    {{-- Sub-tabs --}}
                    <div class="flex items-center gap-1 mb-5 overflow-x-auto pb-1">
                        <template x-for="tab in [
                            {id:'karyawan',label:'Karyawan'},
                            {id:'absensi',label:'Absensi'},
                            {id:'operasional',label:'Operasional'},
                            {id:'inventaris',label:'Inventaris'},
                            {id:'mingguan',label:'Mingguan'}
                        ]" :key="tab.id">
                            <button @click="rekapTab = tab.id"
                                :class="rekapTab === tab.id ? 'bg-gray-900 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-100'"
                                class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-all" x-text="tab.label"></button>
                        </template>
                    </div>

                    {{-- ============ REKAP KARYAWAN ============ --}}
                    <div x-show="rekapTab === 'karyawan'">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-bold text-gray-900">Rekap Data Karyawan</h3>
                            <div class="flex gap-2">
                                <button @click="exportRekap('karyawan')" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Excel
                                </button>
                                <button @click="exportRekap('karyawan_word')" class="flex items-center gap-1.5 px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Word
                                </button>
                            </div>
                        </div>
                        {{-- Stat Cards --}}
                        <div class="grid grid-cols-3 gap-4 mb-5">
                            <div class="bg-gray-900 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-gray-400">Total Karyawan</p>
                                <p class="text-3xl font-bold mt-2" x-text="karyawan.length"></p>
                            </div>
                            <div class="bg-emerald-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-emerald-100">Aktif</p>
                                <p class="text-3xl font-bold mt-2" x-text="karyawan.filter(k => k.status === 'Aktif').length"></p>
                            </div>
                            <div class="bg-amber-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-amber-100">Cuti</p>
                                <p class="text-3xl font-bold mt-2" x-text="karyawan.filter(k => k.status === 'Cuti').length"></p>
                            </div>
                        </div>
                        {{-- Breakdown by Jabatan --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-5">
                            <div class="px-5 py-3 border-b border-gray-100">
                                <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Breakdown per Jabatan</p>
                            </div>
                            <div class="p-5">
                                <template x-for="jbtn in [...new Set(karyawan.map(k => k.jabatan))]" :key="jbtn">
                                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                        <span class="text-sm text-gray-700" x-text="jbtn"></span>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-gray-900" x-text="karyawan.filter(k => k.jabatan === jbtn).length"></span>
                                            <span class="text-[10px] text-gray-400">orang</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        {{-- Detail Table --}}
                        <div class="overflow-x-auto">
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
                                        <tr class="data-row border-b border-gray-50">
                                            <td class="py-3 pr-4 text-gray-500" x-text="i + 1"></td>
                                            <td class="py-3 pr-4 font-medium text-gray-900" x-text="k.nama"></td>
                                            <td class="py-3 pr-4 text-gray-600 font-mono text-xs" x-text="k.nik"></td>
                                            <td class="py-3 pr-4 text-gray-600" x-text="k.jabatan"></td>
                                            <td class="py-3 pr-4 text-gray-600 text-xs" x-text="k.hp"></td>
                                            <td class="py-3">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium"
                                                    :class="k.status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'"
                                                    x-text="k.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ============ REKAP ABSENSI ============ --}}
                    <div x-show="rekapTab === 'absensi'">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-bold text-gray-900">Rekap Absensi Karyawan</h3>
                            <div class="flex gap-2">
                                <button @click="exportRekap('absensi')" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Excel
                                </button>
                                <button @click="exportRekap('absensi_word')" class="flex items-center gap-1.5 px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Word
                                </button>
                            </div>
                        </div>
                        {{-- Stat Cards --}}
                        <div class="grid grid-cols-4 gap-4 mb-5">
                            <div class="bg-gray-900 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-gray-400">Total Absensi</p>
                                <p class="text-3xl font-bold mt-2" x-text="absensi.length"></p>
                            </div>
                            <div class="bg-emerald-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-emerald-100">Hadir</p>
                                <p class="text-3xl font-bold mt-2" x-text="absensi.filter(a => a.status === 'Hadir').length"></p>
                            </div>
                            <div class="bg-blue-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-blue-100">Tugas Lapangan</p>
                                <p class="text-3xl font-bold mt-2" x-text="absensi.filter(a => a.status === 'Tugas Lapangan').length"></p>
                            </div>
                            <div class="bg-amber-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-amber-100">Izin / Sakit</p>
                                <p class="text-3xl font-bold mt-2" x-text="absensi.filter(a => a.status === 'Izin' || a.status === 'Sakit').length"></p>
                            </div>
                        </div>
                        {{-- Breakdown by Status --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-5">
                            <div class="px-5 py-3 border-b border-gray-100">
                                <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Rincian per Status</p>
                            </div>
                            <div class="p-5">
                                <template x-for="sts in ['Hadir', 'Tugas Lapangan', 'Izin', 'Sakit']" :key="sts">
                                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-block w-2 h-2 rounded-full" :class="{'bg-emerald-500': sts==='Hadir','bg-blue-500': sts==='Tugas Lapangan','bg-amber-500': sts==='Izin','bg-red-500': sts==='Sakit'}"></span>
                                            <span class="text-sm text-gray-700" x-text="sts"></span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-24 bg-gray-100 rounded-full h-2">
                                                <div class="h-2 rounded-full" :class="{'bg-emerald-500': sts==='Hadir','bg-blue-500': sts==='Tugas Lapangan','bg-amber-500': sts==='Izin','bg-red-500': sts==='Sakit'}"
                                                    :style="'width:' + (absensi.length ? (absensi.filter(a => a.status === sts).length / absensi.length * 100) : 0) + '%'"></div>
                                            </div>
                                            <span class="text-sm font-bold text-gray-900 w-8 text-right" x-text="absensi.filter(a => a.status === sts).length"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        {{-- Detail Table --}}
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 text-left">
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider w-10">No</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Nama</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Tanggal</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Jam</th>
                                        <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(a, i) in absensi" :key="a.id">
                                        <tr class="data-row border-b border-gray-50">
                                            <td class="py-3 pr-4 text-gray-500" x-text="i + 1"></td>
                                            <td class="py-3 pr-4 font-medium text-gray-900" x-text="a.nama"></td>
                                            <td class="py-3 pr-4 text-gray-600" x-text="a.tanggal"></td>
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
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ============ REKAP OPERASIONAL ============ --}}
                    <div x-show="rekapTab === 'operasional'">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-bold text-gray-900">Rekap Penugasan Operasional</h3>
                            <div class="flex gap-2">
                                <button @click="exportRekap('operasional')" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Excel
                                </button>
                                <button @click="exportRekap('operasional_word')" class="flex items-center gap-1.5 px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Word
                                </button>
                            </div>
                        </div>
                        {{-- Stat Cards --}}
                        <div class="grid grid-cols-2 gap-4 mb-5">
                            <div class="bg-gray-900 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-gray-400">Total Penugasan</p>
                                <p class="text-3xl font-bold mt-2" x-text="operasional.length"></p>
                            </div>
                            <div class="bg-emerald-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-emerald-100">Selesai</p>
                                <p class="text-3xl font-bold mt-2" x-text="operasional.filter(o => o.status === 'Selesai').length"></p>
                            </div>
                            <div class="bg-amber-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-amber-100">Dalam Proses</p>
                                <p class="text-3xl font-bold mt-2" x-text="operasional.filter(o => o.status === 'Proses').length"></p>
                            </div>
                            <div class="bg-gray-400 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-gray-200">Belum Dikerjakan</p>
                                <p class="text-3xl font-bold mt-2" x-text="operasional.filter(o => o.status === 'Belum Dikerjakan').length"></p>
                            </div>
                        </div>
                        {{-- Breakdown by Jenis --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-5">
                            <div class="px-5 py-3 border-b border-gray-100">
                                <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Rincian per Jenis Pekerjaan</p>
                            </div>
                            <div class="p-5">
                                <template x-for="jns in [{label:'Pasang Baru',color:'bg-blue-500'},{label:'Troubleshooting',color:'bg-orange-500'},{label:'Maintenance',color:'bg-teal-500'}]" :key="jns.label">
                                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-block w-2 h-2 rounded-full" :class="jns.color"></span>
                                            <span class="text-sm text-gray-700" x-text="jns.label"></span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-24 bg-gray-100 rounded-full h-2">
                                                <div class="h-2 rounded-full" :class="jns.color"
                                                    :style="'width:' + (operasional.length ? (operasional.filter(o => o.jenis === jns.label).length / operasional.length * 100) : 0) + '%'"></div>
                                            </div>
                                            <span class="text-sm font-bold text-gray-900 w-8 text-right" x-text="operasional.filter(o => o.jenis === jns.label).length"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        {{-- Detail Table --}}
                        <div class="overflow-x-auto">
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
                                    <template x-for="(o, i) in operasional" :key="o.id">
                                        <tr class="data-row border-b border-gray-50">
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
                                                        'bg-amber-50 text-amber-700': o.status === 'Proses',
                                                        'bg-gray-100 text-gray-600': o.status === 'Belum Dikerjakan'
                                                    }"
                                                    x-text="o.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- ============ REKAP INVENTARIS ============ --}}
                    <div x-show="rekapTab === 'inventaris'">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-bold text-gray-900">Rekap Data Inventaris</h3>
                            <div class="flex gap-2">
                                <button @click="exportRekap('inventaris')" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Excel
                                </button>
                                <button @click="exportRekap('inventaris_word')" class="flex items-center gap-1.5 px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Word
                                </button>
                            </div>
                        </div>
                        {{-- Stat Cards --}}
                        <div class="grid grid-cols-3 gap-4 mb-5">
                            <div class="bg-gray-900 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-gray-400">Total Barang</p>
                                <p class="text-3xl font-bold mt-2" x-text="inventaris.reduce((s, v) => s + v.jumlah, 0)"></p>
                            </div>
                            <div class="bg-emerald-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-emerald-100">Kondisi Baik</p>
                                <p class="text-3xl font-bold mt-2" x-text="inventaris.filter(v => v.kondisi === 'Baik').reduce((s, v) => s + v.jumlah, 0)"></p>
                            </div>
                            <div class="bg-red-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-red-100">Perlu Perbaikan / Rusak</p>
                                <p class="text-3xl font-bold mt-2" x-text="inventaris.filter(v => v.kondisi !== 'Baik').reduce((s, v) => s + v.jumlah, 0)"></p>
                            </div>
                        </div>
                        {{-- Breakdown by Kondisi --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-5">
                            <div class="px-5 py-3 border-b border-gray-100">
                                <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Rincian per Kondisi</p>
                            </div>
                            <div class="p-5">
                                <template x-for="knd in [{label:'Baik',color:'bg-emerald-500'},{label:'Perlu Perbaikan',color:'bg-amber-500'},{label:'Rusak',color:'bg-red-500'}]" :key="knd.label">
                                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-block w-2 h-2 rounded-full" :class="knd.color"></span>
                                            <span class="text-sm text-gray-700" x-text="knd.label"></span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-24 bg-gray-100 rounded-full h-2">
                                                <div class="h-2 rounded-full" :class="knd.color"
                                                    :style="'width:' + (inventaris.length ? (inventaris.filter(v => v.kondisi === knd.label).reduce((s,v)=>s+v.jumlah,0) / inventaris.reduce((s,v)=>s+v.jumlah,0) * 100) : 0) + '%'"></div>
                                            </div>
                                            <span class="text-sm font-bold text-gray-900 w-8 text-right" x-text="inventaris.filter(v => v.kondisi === knd.label).reduce((s,v)=>s+v.jumlah,0)"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        {{-- Breakdown by PJ --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-5">
                            <div class="px-5 py-3 border-b border-gray-100">
                                <p class="text-xs font-bold text-gray-900 uppercase tracking-wider">Rincian per Penanggung Jawab</p>
                            </div>
                            <div class="p-5">
                                <template x-for="p in [...new Set(inventaris.map(v => v.pj))]" :key="p">
                                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                        <span class="text-sm text-gray-700" x-text="p"></span>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-gray-900" x-text="inventaris.filter(v => v.pj === p).reduce((s,v)=>s+v.jumlah,0)"></span>
                                            <span class="text-[10px] text-gray-400">unit</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        {{-- Detail Table --}}
                        <div class="overflow-x-auto">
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
                                        <tr class="data-row border-b border-gray-50">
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

                    {{-- ============ REKAP MINGGUAN ============ --}}
                    <div x-show="rekapTab === 'mingguan'">
                        <div class="grid grid-cols-3 gap-4 mb-5">
                            <div class="bg-gray-900 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-gray-400">Total Pasang Baru</p>
                                <p class="text-3xl font-bold mt-2" x-text="rekapStats.totalPasang"></p>
                            </div>
                            <div class="bg-emerald-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-emerald-100">Total Troubleshooting</p>
                                <p class="text-3xl font-bold mt-2" x-text="rekapStats.totalTroubleshoot"></p>
                            </div>
                            <div class="bg-blue-500 rounded-2xl p-5 text-white shadow-lg">
                                <p class="text-sm text-blue-100">Total Kehadiran</p>
                                <p class="text-3xl font-bold mt-2" x-text="rekapStats.totalHadir"></p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-bold text-gray-900">Rekap Mingguan</h3>
                            <div class="flex gap-2">
                                <button @click="exportRekap('mingguan')" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Excel
                                </button>
                                <button @click="exportRekap('mingguan_word')" class="flex items-center gap-1.5 px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Word
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 text-left">
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider">Hari</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider text-center">Pasang Baru</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider text-center">Troubleshooting</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider text-center">Maintenance</th>
                                        <th class="pb-3 pr-4 font-semibold text-gray-400 text-xs uppercase tracking-wider text-center">Hadir</th>
                                        <th class="pb-3 font-semibold text-gray-400 text-xs uppercase tracking-wider text-center">Izin/Sakit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(r, i) in rekapMingguan" :key="i">
                                        <tr class="data-row border-b border-gray-50">
                                            <td class="py-3 pr-4 font-medium text-gray-900" x-text="r.hari"></td>
                                            <td class="py-3 pr-4 text-center font-semibold text-blue-600" x-text="r.pasang"></td>
                                            <td class="py-3 pr-4 text-center font-semibold text-orange-600" x-text="r.troubleshoot"></td>
                                            <td class="py-3 pr-4 text-center font-semibold text-teal-600" x-text="r.maintenance"></td>
                                            <td class="py-3 pr-4 text-center">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700" x-text="r.hadir"></span>
                                            </td>
                                            <td class="py-3 text-center">
                                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700" x-text="r.izinsakit"></span>
                                            </td>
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
            { id: 'rekap', label: 'Rekap Mingguan' },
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

        nextKaryawanId: 5,
        nextAbsensiId: 1,
        nextInventarisId: 5,
        nextOperasionalId: 1,

        karyawan: [],
        formKaryawan: { id: null, nama: '', nik: '', jabatan: '', hp: '', status: 'Aktif' },

        resetFormKaryawan() {
            this.editingKaryawan = false;
            this.formKaryawan = { id: null, nama: '', nik: '', jabatan: '', hp: '', status: 'Aktif' };
        },
        saveKaryawan() {
            if (this.editingKaryawan) {
                const idx = this.karyawan.findIndex(k => k.id === this.formKaryawan.id);
                if (idx !== -1) this.karyawan[idx] = { ...this.formKaryawan };
            } else {
                this.formKaryawan.id = this.nextKaryawanId++;
                this.karyawan.push({ ...this.formKaryawan });
            }
            this.showModalKaryawan = false;
            this.resetFormKaryawan();
            this.updateStats();
        },
        editKaryawan(k) {
            this.editingKaryawan = true;
            this.formKaryawan = { ...k };
            this.showModalKaryawan = true;
        },
        deleteKaryawan(id) {
            if (confirm('Hapus data karyawan ini?')) {
                this.karyawan = this.karyawan.filter(k => k.id !== id);
                this.updateStats();
            }
        },

        absensi: [],
        formAbsensi: { id: null, nama: '', tanggal: '', jam: '', status: 'Hadir' },

        resetFormAbsensi() {
            this.formAbsensi = {
                id: null, nama: '',
                tanggal: new Date().toISOString().slice(0, 10),
                jam: '08:00', status: 'Hadir'
            };
        },
        saveAbsensi() {
            this.formAbsensi.id = this.nextAbsensiId++;
            this.absensi.push({ ...this.formAbsensi });
            this.showModalAbsensi = false;
            this.resetFormAbsensi();
            this.updateStats();
            this.updateRekap();
        },
        deleteAbsensi(id) {
            if (confirm('Hapus data absensi ini?')) {
                this.absensi = this.absensi.filter(a => a.id !== id);
                this.updateStats();
                this.updateRekap();
            }
        },

        inventaris: [],
        formInventaris: { id: null, nama: '', jumlah: 1, kondisi: 'Baik', pj: '' },

        resetFormInventaris() {
            this.editingInventaris = false;
            this.formInventaris = { id: null, nama: '', jumlah: 1, kondisi: 'Baik', pj: '' };
        },
        saveInventaris() {
            if (this.editingInventaris) {
                const idx = this.inventaris.findIndex(inv => inv.id === this.formInventaris.id);
                if (idx !== -1) this.inventaris[idx] = { ...this.formInventaris };
            } else {
                this.formInventaris.id = this.nextInventarisId++;
                this.inventaris.push({ ...this.formInventaris });
            }
            this.showModalInventaris = false;
            this.resetFormInventaris();
        },
        editInventaris(inv) {
            this.editingInventaris = true;
            this.formInventaris = { ...inv };
            this.showModalInventaris = true;
        },
        deleteInventaris(id) {
            if (confirm('Hapus data inventaris ini?')) {
                this.inventaris = this.inventaris.filter(inv => inv.id !== id);
            }
        },

        operasional: [],
        formOperasional: { id: null, teknisi: '', jenis: 'Pasang Baru', lokasi: '', status: 'Belum Dikerjakan' },

        resetFormOperasional() {
            this.editingOperasional = false;
            this.formOperasional = { id: null, teknisi: '', jenis: 'Pasang Baru', lokasi: '', status: 'Belum Dikerjakan' };
        },
        saveOperasional() {
            if (this.editingOperasional) {
                const idx = this.operasional.findIndex(op => op.id === this.formOperasional.id);
                if (idx !== -1) this.operasional[idx] = { ...this.formOperasional };
            } else {
                this.formOperasional.id = this.nextOperasionalId++;
                this.operasional.push({ ...this.formOperasional });
            }
            this.showModalOperasional = false;
            this.resetFormOperasional();
            this.updateStats();
            this.updateRekap();
        },
        editOperasional(op) {
            this.editingOperasional = true;
            this.formOperasional = { ...op };
            this.showModalOperasional = true;
        },
        deleteOperasional(id) {
            if (confirm('Hapus data penugasan ini?')) {
                this.operasional = this.operasional.filter(op => op.id !== id);
                this.updateStats();
                this.updateRekap();
            }
        },

        // Dashboard stats
        statsTotalPasang: 0,
        statsTotalTroubleshoot: 0,
        targetOperasional: 50,
        miniBarData: [60, 45, 75, 55, 80, 65],

        absensiHadirPct: 0,
        absensiLapanganPct: 0,
        absensiIzinPct: 0,
        absensiAlpaPct: 0,

        get targetProgress() {
            return Math.min(100, Math.round((this.statsTotalPasang / this.targetOperasional) * 100));
        },

        updateStats() {
            const totalKaryawan = this.karyawan.filter(k => k.status === 'Aktif').length;
            const hadir = this.absensi.filter(a => a.status === 'Hadir').length;
            const lapangan = this.absensi.filter(a => a.status === 'Tugas Lapangan').length;
            const izin = this.absensi.filter(a => a.status === 'Izin' || a.status === 'Sakit').length;
            const alpa = Math.max(0, totalKaryawan - hadir - lapangan - izin);

            this.statsTotalPasang = this.operasional.filter(op => op.jenis === 'Pasang Baru' && op.status === 'Selesai').length || this.operasional.filter(op => op.jenis === 'Pasang Baru').length;
            this.statsTotalTroubleshoot = this.operasional.filter(op => op.jenis === 'Troubleshooting' && op.status === 'Selesai').length || this.operasional.filter(op => op.jenis === 'Troubleshooting').length;

            const pctBase = totalKaryawan || 1;
            this.absensiHadirPct = Math.round((hadir / pctBase) * 100);
            this.absensiLapanganPct = Math.round((lapangan / pctBase) * 100);
            this.absensiIzinPct = Math.round((izin / pctBase) * 100);
            this.absensiAlpaPct = Math.max(0, 100 - this.absensiHadirPct - this.absensiLapanganPct - this.absensiIzinPct);

            // Mini bar chart from operasional data
            const opCounts = [0, 0, 0, 0, 0, 0];
            this.operasional.forEach(op => {
                const day = new Date().getDay();
                const offset = day === 0 ? 6 : day - 1;
                if (offset < 6) opCounts[offset]++;
            });
            const maxOp = Math.max(...opCounts, 1);
            this.miniBarData = opCounts.map(c => Math.round((c / maxOp) * 100) || 15);

            this.updateRecentActivity();
        },

        rekapMingguan: [],
        rekapStats: { totalPasang: 0, totalTroubleshoot: 0, totalHadir: 0 },
        rekapTab: 'mingguan',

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
            const key = isWord ? type.replace('_word', '') : type;
            const now = new Date().toLocaleDateString('id-ID', { dateStyle: 'long' });
            const sections = [];

            if (key === 'karyawan') {
                const aktif = this.karyawan.filter(k => k.status === 'Aktif').length;
                const cuti = this.karyawan.filter(k => k.status === 'Cuti').length;
                sections.push({ type: 'stats', label: 'Ringkasan Karyawan', items: [
                    { label: 'Total Karyawan', value: this.karyawan.length },
                    { label: 'Aktif', value: aktif },
                    { label: 'Cuti', value: cuti },
                ]});
                const jabatan = [...new Set(this.karyawan.map(k => k.jabatan))];
                sections.push({ type: 'breakdown', label: 'Breakdown per Jabatan', headers: ['Jabatan', 'Jumlah'], rows: jabatan.map(j => [j, this.karyawan.filter(k => k.jabatan === j).length + ' orang']) });
                sections.push({ type: 'table', label: 'Data Karyawan', headers: ['No', 'Nama', 'NIK', 'Jabatan', 'No. HP', 'Status'], rows: this.karyawan.map((k, i) => [i + 1, k.nama, k.nik, k.jabatan, k.hp, k.status]) });
                isWord ? this.exportToWord('Rekap Karyawan — ' + now, sections) : this.exportToExcel('Rekap Karyawan', sections);
            } else if (key === 'absensi') {
                const hadir = this.absensi.filter(a => a.status === 'Hadir').length;
                const tl = this.absensi.filter(a => a.status === 'Tugas Lapangan').length;
                const izin = this.absensi.filter(a => a.status === 'Izin').length;
                const sakit = this.absensi.filter(a => a.status === 'Sakit').length;
                sections.push({ type: 'stats', label: 'Ringkasan Absensi', items: [
                    { label: 'Total Absensi', value: this.absensi.length },
                    { label: 'Hadir', value: hadir },
                    { label: 'Tugas Lapangan', value: tl },
                    { label: 'Izin', value: izin },
                    { label: 'Sakit', value: sakit },
                ]});
                const total = this.absensi.length || 1;
                sections.push({ type: 'breakdown', label: 'Rincian per Status', headers: ['Status', 'Jumlah', 'Persentase'], rows: [
                    ['Hadir', hadir, (hadir / total * 100).toFixed(1) + '%'],
                    ['Tugas Lapangan', tl, (tl / total * 100).toFixed(1) + '%'],
                    ['Izin', izin, (izin / total * 100).toFixed(1) + '%'],
                    ['Sakit', sakit, (sakit / total * 100).toFixed(1) + '%'],
                ]});
                sections.push({ type: 'table', label: 'Data Absensi', headers: ['No', 'Nama', 'Tanggal', 'Jam', 'Status'], rows: this.absensi.map((a, i) => [i + 1, a.nama, a.tanggal, a.jam, a.status]) });
                isWord ? this.exportToWord('Rekap Absensi — ' + now, sections) : this.exportToExcel('Rekap Absensi', sections);
            } else if (key === 'operasional') {
                const selesai = this.operasional.filter(o => o.status === 'Selesai').length;
                const proses = this.operasional.filter(o => o.status === 'Proses').length;
                const belum = this.operasional.filter(o => o.status === 'Belum Dikerjakan').length;
                sections.push({ type: 'stats', label: 'Ringkasan Operasional', items: [
                    { label: 'Total Penugasan', value: this.operasional.length },
                    { label: 'Selesai', value: selesai },
                    { label: 'Dalam Proses', value: proses },
                    { label: 'Belum Dikerjakan', value: belum },
                ]});
                const total = this.operasional.length || 1;
                sections.push({ type: 'breakdown', label: 'Rincian per Jenis', headers: ['Jenis', 'Jumlah', 'Persentase'], rows: [
                    ['Pasang Baru', this.operasional.filter(o => o.jenis === 'Pasang Baru').length, (this.operasional.filter(o => o.jenis === 'Pasang Baru').length / total * 100).toFixed(1) + '%'],
                    ['Troubleshooting', this.operasional.filter(o => o.jenis === 'Troubleshooting').length, (this.operasional.filter(o => o.jenis === 'Troubleshooting').length / total * 100).toFixed(1) + '%'],
                    ['Maintenance', this.operasional.filter(o => o.jenis === 'Maintenance').length, (this.operasional.filter(o => o.jenis === 'Maintenance').length / total * 100).toFixed(1) + '%'],
                ]});
                sections.push({ type: 'table', label: 'Data Operasional', headers: ['No', 'Teknisi', 'Jenis', 'Lokasi', 'Status'], rows: this.operasional.map((o, i) => [i + 1, o.teknisi, o.jenis, o.lokasi, o.status]) });
                isWord ? this.exportToWord('Rekap Operasional — ' + now, sections) : this.exportToExcel('Rekap Operasional', sections);
            } else if (key === 'inventaris') {
                const totalUnit = this.inventaris.reduce((s, v) => s + v.jumlah, 0);
                const baik = this.inventaris.filter(v => v.kondisi === 'Baik').reduce((s, v) => s + v.jumlah, 0);
                const perlu = this.inventaris.filter(v => v.kondisi === 'Perlu Perbaikan').reduce((s, v) => s + v.jumlah, 0);
                const rusak = this.inventaris.filter(v => v.kondisi === 'Rusak').reduce((s, v) => s + v.jumlah, 0);
                sections.push({ type: 'stats', label: 'Ringkasan Inventaris', items: [
                    { label: 'Total Barang', value: totalUnit + ' unit' },
                    { label: 'Kondisi Baik', value: baik + ' unit' },
                    { label: 'Perlu Perbaikan', value: perlu + ' unit' },
                    { label: 'Rusak', value: rusak + ' unit' },
                ]});
                sections.push({ type: 'breakdown', label: 'Rincian per Kondisi', headers: ['Kondisi', 'Jumlah Item', 'Jumlah Unit'], rows: [
                    ['Baik', this.inventaris.filter(v => v.kondisi === 'Baik').length, baik],
                    ['Perlu Perbaikan', this.inventaris.filter(v => v.kondisi === 'Perlu Perbaikan').length, perlu],
                    ['Rusak', this.inventaris.filter(v => v.kondisi === 'Rusak').length, rusak],
                ]});
                const pjList = [...new Set(this.inventaris.map(v => v.pj))];
                sections.push({ type: 'breakdown', label: 'Rincian per Penanggung Jawab', headers: ['Penanggung Jawab', 'Jumlah Item', 'Jumlah Unit'], rows: pjList.map(p => [p, this.inventaris.filter(v => v.pj === p).length, this.inventaris.filter(v => v.pj === p).reduce((s, v) => s + v.jumlah, 0)]) });
                sections.push({ type: 'table', label: 'Data Inventaris', headers: ['No', 'Nama Barang', 'Jumlah', 'Kondisi', 'Penanggung Jawab'], rows: this.inventaris.map((v, i) => [i + 1, v.nama, v.jumlah, v.kondisi, v.pj]) });
                isWord ? this.exportToWord('Rekap Inventaris — ' + now, sections) : this.exportToExcel('Rekap Inventaris', sections);
            } else if (key === 'mingguan') {
                sections.push({ type: 'stats', label: 'Ringkasan Mingguan', items: [
                    { label: 'Total Pasang Baru', value: this.rekapStats.totalPasang },
                    { label: 'Total Troubleshooting', value: this.rekapStats.totalTroubleshoot },
                    { label: 'Total Maintenance', value: this.rekapMingguan.reduce((s, r) => s + r.maintenance, 0) },
                    { label: 'Total Kehadiran', value: this.rekapStats.totalHadir },
                    { label: 'Total Izin/Sakit', value: this.rekapMingguan.reduce((s, r) => s + r.izinsakit, 0) },
                ]});
                sections.push({ type: 'table', label: 'Data Mingguan', headers: ['No', 'Hari', 'Pasang Baru', 'Troubleshooting', 'Maintenance', 'Hadir', 'Izin/Sakit'], rows: this.rekapMingguan.map((r, i) => [i + 1, r.hari, r.pasang, r.troubleshoot, r.maintenance, r.hadir, r.izinsakit]) });
                isWord ? this.exportToWord('Rekap Mingguan — ' + now, sections) : this.exportToExcel('Rekap Mingguan', sections);
            }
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

        updateRekap() {
            const hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const today = new Date();
            const dayOfWeek = today.getDay();
            const mondayOffset = dayOfWeek === 0 ? -6 : 1 - dayOfWeek;

            this.rekapMingguan = hari.map((h, i) => {
                const date = new Date(today);
                date.setDate(today.getDate() + mondayOffset + i);
                return {
                    hari: h + ' (' + date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }) + ')',
                    pasang: this.operasional.filter(op => op.jenis === 'Pasang Baru').length,
                    troubleshoot: this.operasional.filter(op => op.jenis === 'Troubleshooting').length,
                    maintenance: this.operasional.filter(op => op.jenis === 'Maintenance').length,
                    hadir: this.absensi.filter(a => a.status === 'Hadir').length,
                    izinsakit: this.absensi.filter(a => a.status === 'Izin' || a.status === 'Sakit').length,
                };
            });

            this.rekapStats = {
                totalPasang: this.rekapMingguan.reduce((s, r) => s + r.pasang, 0),
                totalTroubleshoot: this.rekapMingguan.reduce((s, r) => s + r.troubleshoot, 0),
                totalHadir: this.rekapMingguan.reduce((s, r) => s + r.hadir, 0),
            };
        },

        init() {
            this.karyawan = [
                { id: 1, nama: 'Ahmad Fauzi', nik: '1001', jabatan: 'Teknisi FO', hp: '081234567890', status: 'Aktif' },
                { id: 2, nama: 'Budi Santoso', nik: '1002', jabatan: 'Teknisi Jaringan', hp: '081234567891', status: 'Aktif' },
                { id: 3, nama: 'Citra Dewi', nik: '1003', jabatan: 'Admin', hp: '081234567892', status: 'Aktif' },
                { id: 4, nama: 'Dedi Kurniawan', nik: '1004', jabatan: 'Field Officer', hp: '081234567893', status: 'Aktif' },
                { id: 5, nama: 'Eko Prasetyo', nik: '1005', jabatan: 'Teknisi FO', hp: '081234567894', status: 'Aktif' },
                { id: 6, nama: 'Fajar Nugroho', nik: '1006', jabatan: 'Teknisi Jaringan', hp: '081234567895', status: 'Aktif' },
                { id: 7, nama: 'Gita Sari', nik: '1007', jabatan: 'Admin', hp: '081234567896', status: 'Aktif' },
                { id: 8, nama: 'Hendra Wijaya', nik: '1008', jabatan: 'Field Officer', hp: '081234567897', status: 'Cuti' },
            ];
            this.nextKaryawanId = 9;

            this.inventaris = [
                { id: 1, nama: 'Splicer Fujikura 60S', jumlah: 2, kondisi: 'Baik', pj: 'Ahmad Fauzi' },
                { id: 2, nama: 'OTDR EXFO FLS-300', jumlah: 1, kondisi: 'Baik', pj: 'Budi Santoso' },
                { id: 3, nama: 'Power Meter TL1', jumlah: 4, kondisi: 'Baik', pj: 'Eko Prasetyo' },
                { id: 4, nama: 'Kabel Tester Fluke', jumlah: 2, kondisi: 'Perlu Perbaikan', pj: 'Fajar Nugroho' },
                { id: 5, nama: 'Drill Bosch GBH 2-26', jumlah: 3, kondisi: 'Baik', pj: 'Dedi Kurniawan' },
                { id: 6, nama: 'OTDR AQ7280', jumlah: 1, kondisi: 'Rusak', pj: 'Budi Santoso' },
            ];
            this.nextInventarisId = 7;

            this.operasional = [
                { id: 1, teknisi: 'Ahmad Fauzi', jenis: 'Pasang Baru', lokasi: 'ODP-RT05, Jl. Mawar No.12', status: 'Selesai' },
                { id: 2, teknisi: 'Budi Santoso', jenis: 'Troubleshooting', lokasi: 'ODP-RT03, Jl. Melati No.7', status: 'Proses' },
                { id: 3, teknisi: 'Ahmad Fauzi', jenis: 'Pasang Baru', lokasi: 'ODP-RT01, Jl. Kenanga No.20', status: 'Belum Dikerjakan' },
                { id: 4, teknisi: 'Budi Santoso', jenis: 'Maintenance', lokasi: 'ODP-RT02, Jl. Anggrek No.5', status: 'Selesai' },
                { id: 5, teknisi: 'Eko Prasetyo', jenis: 'Pasang Baru', lokasi: 'ODP-RT07, Jl. Cempaka No.3', status: 'Selesai' },
                { id: 6, teknisi: 'Fajar Nugroho', jenis: 'Troubleshooting', lokasi: 'ODP-RT04, Jl. Dahlia No.15', status: 'Selesai' },
                { id: 7, teknisi: 'Eko Prasetyo', jenis: 'Pasang Baru', lokasi: 'ODP-RT06, Jl. Kamboja No.9', status: 'Proses' },
                { id: 8, teknisi: 'Ahmad Fauzi', jenis: 'Maintenance', lokasi: 'ODP-RT08, Jl. Teratai No.21', status: 'Selesai' },
                { id: 9, teknisi: 'Fajar Nugroho', jenis: 'Pasang Baru', lokasi: 'ODP-RT09, Jl. Sakura No.4', status: 'Selesai' },
                { id: 10, teknisi: 'Dedi Kurniawan', jenis: 'Troubleshooting', lokasi: 'ODP-RT10, Jl. Bougenville No.11', status: 'Belum Dikerjakan' },
            ];
            this.nextOperasionalId = 11;

            this.absensi = [
                { id: 1, nama: 'Ahmad Fauzi', tanggal: new Date().toISOString().slice(0,10), jam: '07:58', status: 'Hadir' },
                { id: 2, nama: 'Budi Santoso', tanggal: new Date().toISOString().slice(0,10), jam: '08:05', status: 'Hadir' },
                { id: 3, nama: 'Citra Dewi', tanggal: new Date().toISOString().slice(0,10), jam: '07:55', status: 'Hadir' },
                { id: 4, nama: 'Dedi Kurniawan', tanggal: new Date().toISOString().slice(0,10), jam: '07:45', status: 'Tugas Lapangan' },
                { id: 5, nama: 'Eko Prasetyo', tanggal: new Date().toISOString().slice(0,10), jam: '08:10', status: 'Hadir' },
                { id: 6, nama: 'Fajar Nugroho', tanggal: new Date().toISOString().slice(0,10), jam: '08:02', status: 'Hadir' },
                { id: 7, nama: 'Gita Sari', tanggal: new Date().toISOString().slice(0,10), jam: '07:50', status: 'Hadir' },
                { id: 8, nama: 'Hendra Wijaya', tanggal: new Date().toISOString().slice(0,10), jam: '-', status: 'Izin' },
            ];
            this.nextAbsensiId = 9;

            this.updateStats();
            this.updateRekap();
            this.updateRecentActivity();
        },
    };
}
</script>
@endpush
