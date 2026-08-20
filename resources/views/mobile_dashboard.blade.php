@extends('layouts.mobile_app')

@section('title', 'Dashboard — PERDATA')

@php
$bottomNav = [
    ['key' => 'home', 'label' => 'Home', 'active' => true, 'action' => "activeTab = 'home'",
     'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4"/></svg>'],
    ['key' => 'data', 'label' => 'Data', 'action' => "activeTab = 'karyawan'",
     'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>'],
    ['key' => 'report', 'label' => 'Report', 'action' => "activeTab = 'rekap'",
     'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>'],
    ['key' => 'profile', 'label' => 'Profile', 'action' => "activeTab = 'profile'",
     'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>'],
];

$centerAction = 'activeTab = \'karyawan\'; resetFormKaryawan(); showModalKaryawan = true';
$centerIcon = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>';
@endphp

@section('hero')
    <div class="bg-white rounded-2xl shadow-lg shadow-slate-200/80 p-4 relative overflow-hidden">
        {{-- Decorative circles --}}
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-primary/5 rounded-full"></div>
        <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-primary/5 rounded-full"></div>

        <div class="relative z-10">
            <p class="text-[11px] text-slate-400 font-medium uppercase tracking-wide">Status Jaringan Hari Ini</p>
            <div class="grid grid-cols-3 gap-3 mt-3">
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto bg-blue-50 rounded-xl flex items-center justify-center mb-1.5">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <p class="text-xl font-bold text-slate-800" x-text="stats.karyawanAktif"></p>
                    <p class="text-[10px] text-slate-400 font-medium">Karyawan</p>
                </div>
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto bg-green-50 rounded-xl flex items-center justify-center mb-1.5">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-xl font-bold text-slate-800" x-text="stats.hadirHariIni"></p>
                    <p class="text-[10px] text-slate-400 font-medium">Hadir</p>
                </div>
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto bg-orange-50 rounded-xl flex items-center justify-center mb-1.5">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <p class="text-xl font-bold text-slate-800" x-text="stats.penugasanAktif"></p>
                    <p class="text-[10px] text-slate-400 font-medium">Penugasan</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    {{-- ============================================================ --}}
    {{-- HOME TAB — Grid Menu                                         --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'home'" x-cloak>
        {{-- Grid Menu 4x2 --}}
        <div class="grid grid-cols-4 gap-3 mb-5">
            <button @click="activeTab = 'karyawan'" class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">Karyawan</span>
            </button>
            <button @click="activeTab = 'absensi'" class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="w-11 h-11 bg-green-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">Absensi</span>
            </button>
            <button @click="activeTab = 'inventaris'" class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="w-11 h-11 bg-purple-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">Inventaris</span>
            </button>
            <button @click="activeTab = 'operasional'" class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="w-11 h-11 bg-orange-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">Operasional</span>
            </button>
            <button @click="activeTab = 'rekap'" class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="w-11 h-11 bg-teal-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">Rekap</span>
            </button>
            <button class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100 opacity-60">
                <div class="w-11 h-11 bg-red-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">NOC Status</span>
            </button>
            <button class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100 opacity-60">
                <div class="w-11 h-11 bg-yellow-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">Tiket</span>
            </button>
            <button class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100 opacity-60">
                <div class="w-11 h-11 bg-indigo-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">Logbook</span>
            </button>
            <button @click="activeTab = 'profile'" class="grid-menu-item flex flex-col items-center gap-1.5 p-3 bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="w-11 h-11 bg-slate-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span class="text-[10px] font-semibold text-slate-600 text-center leading-tight">Pengaturan</span>
            </button>
        </div>

        {{-- Recent Activity --}}
        <div class="mb-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-slate-800">Aktivitas Terbaru</h3>
                <button @click="activeTab = 'rekap'" class="text-xs text-primary font-semibold">Lihat Semua</button>
            </div>
            <div class="space-y-2.5">
                <template x-for="(act, i) in recentActivity" :key="i">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100 flex items-center gap-3">
                        <div :class="act.color" class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" x-html="act.icon"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate" x-text="act.title"></p>
                            <p class="text-[11px] text-slate-400 mt-0.5" x-text="act.subtitle"></p>
                        </div>
                        <span class="text-[10px] text-slate-400 flex-shrink-0" x-text="act.time"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TAB: KARYAWAN                                                --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'karyawan'" x-cloak>
        <div class="flex items-center gap-2 mb-3">
            <button @click="activeTab = 'home'" class="w-8 h-8 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <h3 class="text-sm font-bold text-slate-800">Data Karyawan</h3>
            <button @click="showModalKaryawan = true; resetFormKaryawan()" class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center text-white shadow-sm shadow-primary/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </button>
        </div>
        <div class="space-y-2.5">
            <template x-for="(k, i) in karyawan" :key="k.id">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
                    <div class="flex items-start justify-between mb-2.5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xs font-bold" x-text="k.nama.split(' ').map(n=>n[0]).join('')"></div>
                            <div>
                                <p class="text-sm font-bold text-slate-800" x-text="k.nama"></p>
                                <p class="text-[11px] text-slate-400 font-mono" x-text="'NIK: ' + k.nik"></p>
                            </div>
                        </div>
                        <span :class="k.status === 'Aktif' ? 'bg-green-100 text-green-700' : k.status === 'Cut' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700'"
                              class="px-2 py-0.5 rounded-full text-[10px] font-semibold" x-text="k.status"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 rounded-xl p-2.5">
                        <div><span class="text-slate-400">Jabatan</span><p class="font-semibold text-slate-700" x-text="k.jabatan"></p></div>
                        <div><span class="text-slate-400">No. HP</span><p class="font-semibold text-slate-700 font-mono text-[11px]" x-text="k.hp"></p></div>
                    </div>
                    <div class="flex gap-2 mt-3">
                        <button @click="editKaryawan(k)" class="flex-1 py-2 text-xs font-semibold text-primary bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">Edit</button>
                        <button @click="deleteKaryawan(k.id)" class="flex-1 py-2 text-xs font-semibold text-red-500 bg-red-50 rounded-xl hover:bg-red-100 transition-colors">Hapus</button>
                    </div>
                </div>
            </template>
            <div x-show="karyawan.length === 0" class="py-12 text-center text-slate-400 text-sm">Belum ada data karyawan.</div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TAB: ABSENSI                                                 --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'absensi'" x-cloak>
        <div class="flex items-center gap-2 mb-3">
            <button @click="activeTab = 'home'" class="w-8 h-8 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <h3 class="text-sm font-bold text-slate-800">Absensi Harian</h3>
            <button @click="showModalAbsensi = true; resetFormAbsensi()" class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center text-white shadow-sm shadow-primary/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </button>
        </div>
        <div class="space-y-2.5">
            <template x-for="(a, i) in absensi" :key="a.id">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800" x-text="a.nama"></p>
                                <p class="text-[11px] text-slate-400" x-text="a.tanggal + ' / ' + a.jam"></p>
                            </div>
                        </div>
                        <span :class="{
                                'bg-green-100 text-green-700': a.status === 'Hadir',
                                'bg-yellow-100 text-yellow-700': a.status === 'Izin',
                                'bg-red-100 text-red-700': a.status === 'Sakit',
                                'bg-blue-100 text-blue-700': a.status === 'Tugas Lapangan'
                              }"
                              class="px-2 py-0.5 rounded-full text-[10px] font-semibold" x-text="a.status"></span>
                    </div>
                </div>
            </template>
            <div x-show="absensi.length === 0" class="py-12 text-center text-slate-400 text-sm">Belum ada data absensi.</div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TAB: INVENTARIS                                              --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'inventaris'" x-cloak>
        <div class="flex items-center gap-2 mb-3">
            <button @click="activeTab = 'home'" class="w-8 h-8 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <h3 class="text-sm font-bold text-slate-800">Inventaris Alat</h3>
            <button @click="showModalInventaris = true; resetFormInventaris()" class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center text-white shadow-sm shadow-primary/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </button>
        </div>
        <div class="space-y-2.5">
            <template x-for="(inv, i) in inventaris" :key="inv.id">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800" x-text="inv.nama"></p>
                                <p class="text-[11px] text-slate-400">PJ: <span class="text-slate-600" x-text="inv.pj"></span></p>
                            </div>
                        </div>
                        <span :class="{
                                'bg-green-100 text-green-700': inv.kondisi === 'Baik',
                                'bg-yellow-100 text-yellow-700': inv.kondisi === 'Perlu Perbaikan',
                                'bg-red-100 text-red-700': inv.kondisi === 'Rusak'
                              }"
                              class="px-2 py-0.5 rounded-full text-[10px] font-semibold" x-text="inv.kondisi"></span>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-slate-100">
                        <span class="text-xs text-slate-500">Jumlah: <span class="font-bold text-slate-800" x-text="inv.jumlah"></span></span>
                        <div class="flex gap-2">
                            <button @click="editInventaris(inv)" class="text-xs font-semibold text-primary">Edit</button>
                            <button @click="deleteInventaris(inv.id)" class="text-xs font-semibold text-red-500">Hapus</button>
                        </div>
                    </div>
                </div>
            </template>
            <div x-show="inventaris.length === 0" class="py-12 text-center text-slate-400 text-sm">Belum ada data inventaris.</div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TAB: OPERASIONAL                                             --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'operasional'" x-cloak>
        <div class="flex items-center gap-2 mb-3">
            <button @click="activeTab = 'home'" class="w-8 h-8 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <h3 class="text-sm font-bold text-slate-800">Data Operasional</h3>
            <button @click="showModalOperasional = true; resetFormOperasional()" class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center text-white shadow-sm shadow-primary/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </button>
        </div>
        <div class="space-y-2.5">
            <template x-for="(op, i) in operasional" :key="op.id">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
                    <div class="flex items-start justify-between mb-2">
                        <div>
                            <p class="text-sm font-bold text-slate-800" x-text="op.teknisi"></p>
                            <p class="text-[11px] text-slate-400 mt-0.5 truncate max-w-[200px]" x-text="op.lokasi"></p>
                        </div>
                        <span :class="{
                                'bg-green-100 text-green-700': op.status === 'Selesai',
                                'bg-yellow-100 text-yellow-700': op.status === 'Proses',
                                'bg-slate-100 text-slate-600': op.status === 'Belum Dikerjakan'
                              }"
                              class="px-2 py-0.5 rounded-full text-[10px] font-semibold" x-text="op.status"></span>
                    </div>
                    <div class="flex items-center gap-2 mb-3">
                        <span :class="{
                                'bg-blue-100 text-blue-700': op.jenis === 'Pasang Baru',
                                'bg-orange-100 text-orange-700': op.jenis === 'Troubleshooting',
                                'bg-teal-100 text-teal-700': op.jenis === 'Maintenance'
                              }"
                              class="px-2 py-0.5 rounded-full text-[10px] font-semibold" x-text="op.jenis"></span>
                    </div>
                    <div class="flex gap-2">
                        <button @click="editOperasional(op)" class="flex-1 py-2 text-xs font-semibold text-primary bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">Edit</button>
                        <button @click="deleteOperasional(op.id)" class="flex-1 py-2 text-xs font-semibold text-red-500 bg-red-50 rounded-xl hover:bg-red-100 transition-colors">Hapus</button>
                    </div>
                </div>
            </template>
            <div x-show="operasional.length === 0" class="py-12 text-center text-slate-400 text-sm">Belum ada penugasan.</div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TAB: REKAP                                                   --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'rekap'" x-cloak>
        <div class="flex items-center gap-2 mb-3">
            <button @click="activeTab = 'home'" class="w-8 h-8 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <h3 class="text-sm font-bold text-slate-800">Rekap Data</h3>
        </div>

        {{-- Sub-tabs --}}
        <div class="flex gap-1.5 mb-3 overflow-x-auto pb-1 -mx-1 px-1">
            <template x-for="tab in [
                {id:'karyawan',label:'Karyawan'},
                {id:'absensi',label:'Absensi'},
                {id:'operasional',label:'Operasional'},
                {id:'inventaris',label:'Inventaris'},
                {id:'mingguan',label:'Mingguan'}
            ]" :key="tab.id">
                <button @click="rekapTab = tab.id"
                    :class="rekapTab === tab.id ? 'bg-primary text-white' : 'bg-white text-slate-600 border border-slate-200'"
                    class="px-3 py-1.5 rounded-full text-[11px] font-semibold whitespace-nowrap shadow-sm" x-text="tab.label"></button>
            </template>
        </div>

        {{-- Export buttons --}}
        <div class="flex gap-2 mb-4">
            <button @click="exportRekap(rekapTab)" class="flex-1 flex items-center justify-center gap-1.5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-xs font-semibold shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Excel
            </button>
            <button @click="exportRekap(rekapTab + '_word')" class="flex-1 flex items-center justify-center gap-1.5 py-2.5 bg-blue-500 hover:bg-blue-600 text-white rounded-xl text-xs font-semibold shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Word
            </button>
        </div>

        {{-- ============ KARYAWAN ============ --}}
        <div x-show="rekapTab === 'karyawan'">
            <div class="grid grid-cols-3 gap-2 mb-4">
                <div class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Total</p>
                    <p class="text-2xl font-bold" x-text="karyawan.length"></p>
                </div>
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Aktif</p>
                    <p class="text-2xl font-bold" x-text="karyawan.filter(k => k.status === 'Aktif').length"></p>
                </div>
                <div class="bg-gradient-to-br from-amber-400 to-amber-500 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Cuti</p>
                    <p class="text-2xl font-bold" x-text="karyawan.filter(k => k.status === 'Cuti').length"></p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100 mb-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Per Jabatan</p>
                <template x-for="jbtn in [...new Set(karyawan.map(k => k.jabatan))]" :key="jbtn">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50 last:border-0">
                        <span class="text-xs text-slate-600" x-text="jbtn"></span>
                        <span class="text-xs font-bold text-slate-800" x-text="karyawan.filter(k => k.jabatan === jbtn).length + ' orang'"></span>
                    </div>
                </template>
            </div>
            <div class="space-y-2">
                <template x-for="(k, i) in karyawan" :key="k.id">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-xs font-bold text-slate-800" x-text="k.nama"></p>
                            <span class="text-[9px] font-semibold px-2 py-0.5 rounded-full" :class="k.status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'" x-text="k.status"></span>
                        </div>
                        <div class="grid grid-cols-2 gap-x-4 gap-y-0.5 text-[10px] text-slate-500">
                            <p>NIK: <span class="font-medium text-slate-700" x-text="k.nik"></span></p>
                            <p>Jabatan: <span class="font-medium text-slate-700" x-text="k.jabatan"></span></p>
                            <p>HP: <span class="font-medium text-slate-700" x-text="k.hp"></span></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ============ ABSENSI ============ --}}
        <div x-show="rekapTab === 'absensi'">
            <div class="grid grid-cols-2 gap-2 mb-4">
                <div class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Total</p>
                    <p class="text-2xl font-bold" x-text="absensi.length"></p>
                </div>
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Hadir</p>
                    <p class="text-2xl font-bold" x-text="absensi.filter(a => a.status === 'Hadir').length"></p>
                </div>
                <div class="bg-gradient-to-br from-blue-400 to-blue-500 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Tugas Lapangan</p>
                    <p class="text-2xl font-bold" x-text="absensi.filter(a => a.status === 'Tugas Lapangan').length"></p>
                </div>
                <div class="bg-gradient-to-br from-amber-400 to-amber-500 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Izin / Sakit</p>
                    <p class="text-2xl font-bold" x-text="absensi.filter(a => a.status === 'Izin' || a.status === 'Sakit').length"></p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100 mb-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Rincian per Status</p>
                <template x-for="sts in ['Hadir','Tugas Lapangan','Izin','Sakit']" :key="sts">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50 last:border-0">
                        <div class="flex items-center gap-1.5">
                            <span class="inline-block w-1.5 h-1.5 rounded-full" :class="{'bg-emerald-500':sts==='Hadir','bg-blue-500':sts==='Tugas Lapangan','bg-amber-500':sts==='Izin','bg-red-500':sts==='Sakit'}"></span>
                            <span class="text-xs text-slate-600" x-text="sts"></span>
                        </div>
                        <span class="text-xs font-bold text-slate-800" x-text="absensi.filter(a => a.status === sts).length"></span>
                    </div>
                </template>
            </div>
            <div class="space-y-2">
                <template x-for="(a, i) in absensi" :key="a.id">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-xs font-bold text-slate-800" x-text="a.nama"></p>
                            <span class="text-[9px] font-semibold px-2 py-0.5 rounded-full" :class="{'bg-emerald-50 text-emerald-700':a.status==='Hadir','bg-amber-50 text-amber-700':a.status==='Izin','bg-red-50 text-red-700':a.status==='Sakit','bg-blue-50 text-blue-700':a.status==='Tugas Lapangan'}" x-text="a.status"></span>
                        </div>
                        <div class="flex gap-4 text-[10px] text-slate-500">
                            <p>Tgl: <span class="font-medium text-slate-700" x-text="a.tanggal"></span></p>
                            <p>Jam: <span class="font-medium text-slate-700" x-text="a.jam"></span></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ============ OPERASIONAL ============ --}}
        <div x-show="rekapTab === 'operasional'">
            <div class="grid grid-cols-2 gap-2 mb-4">
                <div class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Total</p>
                    <p class="text-2xl font-bold" x-text="operasional.length"></p>
                </div>
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Selesai</p>
                    <p class="text-2xl font-bold" x-text="operasional.filter(o => o.status === 'Selesai').length"></p>
                </div>
                <div class="bg-gradient-to-br from-amber-400 to-amber-500 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Proses</p>
                    <p class="text-2xl font-bold" x-text="operasional.filter(o => o.status === 'Proses').length"></p>
                </div>
                <div class="bg-gradient-to-br from-slate-400 to-slate-500 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Belum</p>
                    <p class="text-2xl font-bold" x-text="operasional.filter(o => o.status === 'Belum Dikerjakan').length"></p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100 mb-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Per Jenis</p>
                <template x-for="jns in [{label:'Pasang Baru',color:'bg-blue-500'},{label:'Troubleshooting',color:'bg-orange-500'},{label:'Maintenance',color:'bg-teal-500'}]" :key="jns.label">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50 last:border-0">
                        <div class="flex items-center gap-1.5">
                            <span class="inline-block w-1.5 h-1.5 rounded-full" :class="jns.color"></span>
                            <span class="text-xs text-slate-600" x-text="jns.label"></span>
                        </div>
                        <span class="text-xs font-bold text-slate-800" x-text="operasional.filter(o => o.jenis === jns.label).length"></span>
                    </div>
                </template>
            </div>
            <div class="space-y-2">
                <template x-for="(o, i) in operasional" :key="o.id">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-xs font-bold text-slate-800" x-text="o.teknisi"></p>
                            <span class="text-[9px] font-semibold px-2 py-0.5 rounded-full" :class="{'bg-emerald-50 text-emerald-700':o.status==='Selesai','bg-amber-50 text-amber-700':o.status==='Proses','bg-slate-100 text-slate-600':o.status==='Belum Dikerjakan'}" x-text="o.status"></span>
                        </div>
                        <div class="grid grid-cols-2 gap-x-4 gap-y-0.5 text-[10px] text-slate-500">
                            <p>Jenis: <span class="font-medium text-slate-700" x-text="o.jenis"></span></p>
                            <p x-text="o.lokasi" class="col-span-2"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ============ INVENTARIS ============ --}}
        <div x-show="rekapTab === 'inventaris'">
            <div class="grid grid-cols-3 gap-2 mb-4">
                <div class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Total Unit</p>
                    <p class="text-2xl font-bold" x-text="inventaris.reduce((s,v)=>s+v.jumlah,0)"></p>
                </div>
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Baik</p>
                    <p class="text-2xl font-bold" x-text="inventaris.filter(v=>v.kondisi==='Baik').reduce((s,v)=>s+v.jumlah,0)"></p>
                </div>
                <div class="bg-gradient-to-br from-red-400 to-red-500 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Rusak/Perlu</p>
                    <p class="text-2xl font-bold" x-text="inventaris.filter(v=>v.kondisi!=='Baik').reduce((s,v)=>s+v.jumlah,0)"></p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100 mb-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Per Kondisi</p>
                <template x-for="knd in [{label:'Baik',color:'bg-emerald-500'},{label:'Perlu Perbaikan',color:'bg-amber-500'},{label:'Rusak',color:'bg-red-500'}]" :key="knd.label">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50 last:border-0">
                        <div class="flex items-center gap-1.5">
                            <span class="inline-block w-1.5 h-1.5 rounded-full" :class="knd.color"></span>
                            <span class="text-xs text-slate-600" x-text="knd.label"></span>
                        </div>
                        <span class="text-xs font-bold text-slate-800" x-text="inventaris.filter(v=>v.kondisi===knd.label).reduce((s,v)=>s+v.jumlah,0) + ' unit'"></span>
                    </div>
                </template>
            </div>
            <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100 mb-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Per Penanggung Jawab</p>
                <template x-for="p in [...new Set(inventaris.map(v => v.pj))]" :key="p">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50 last:border-0">
                        <span class="text-xs text-slate-600" x-text="p"></span>
                        <span class="text-xs font-bold text-slate-800" x-text="inventaris.filter(v=>v.pj===p).reduce((s,v)=>s+v.jumlah,0) + ' unit'"></span>
                    </div>
                </template>
            </div>
            <div class="space-y-2">
                <template x-for="(v, i) in inventaris" :key="v.id">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-xs font-bold text-slate-800" x-text="v.nama"></p>
                            <span class="text-[9px] font-semibold px-2 py-0.5 rounded-full" :class="{'bg-emerald-50 text-emerald-700':v.kondisi==='Baik','bg-amber-50 text-amber-700':v.kondisi==='Perlu Perbaikan','bg-red-50 text-red-700':v.kondisi==='Rusak'}" x-text="v.kondisi"></span>
                        </div>
                        <div class="grid grid-cols-2 gap-x-4 gap-y-0.5 text-[10px] text-slate-500">
                            <p>Jumlah: <span class="font-medium text-slate-700" x-text="v.jumlah"></span></p>
                            <p>PJ: <span class="font-medium text-slate-700" x-text="v.pj"></span></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ============ MINGGUAN ============ --}}
        <div x-show="rekapTab === 'mingguan'">
            <div class="grid grid-cols-3 gap-2 mb-4">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Pasang</p>
                    <p class="text-2xl font-bold" x-text="rekapStats.totalPasang"></p>
                </div>
                <div class="bg-gradient-to-br from-orange-400 to-orange-500 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Trouble</p>
                    <p class="text-2xl font-bold" x-text="rekapStats.totalTroubleshoot"></p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-3 text-white text-center shadow-sm">
                    <p class="text-[10px] opacity-80">Hadir</p>
                    <p class="text-2xl font-bold" x-text="rekapStats.totalHadir"></p>
                </div>
            </div>
            <div class="space-y-2">
                <template x-for="(r, i) in rekapMingguan" :key="i">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-slate-100">
                        <p class="text-xs font-bold text-slate-800 mb-2" x-text="r.hari"></p>
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="bg-blue-50 rounded-xl py-1.5"><p class="text-[10px] text-blue-400">Pasang</p><p class="text-base font-bold text-blue-700" x-text="r.pasang"></p></div>
                            <div class="bg-orange-50 rounded-xl py-1.5"><p class="text-[10px] text-orange-400">Trouble</p><p class="text-base font-bold text-orange-700" x-text="r.troubleshoot"></p></div>
                            <div class="bg-teal-50 rounded-xl py-1.5"><p class="text-[10px] text-teal-400">Maint</p><p class="text-base font-bold text-teal-700" x-text="r.maintenance"></p></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TAB: PROFILE                                                 --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'profile'" x-cloak>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-4 flex items-center gap-3 border-b border-slate-100">
                <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center text-white text-lg font-bold">SA</div>
                <div>
                    <p class="text-base font-bold text-slate-800">Superadmin</p>
                    <p class="text-xs text-slate-400">admin@perdata.local</p>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                <button class="w-full flex items-center gap-3 px-4 py-3.5 hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center"><svg class="w-4.5 h-4.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
                    <span class="flex-1 text-sm font-medium text-slate-700 text-left">Profil Saya</span>
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <button class="w-full flex items-center gap-3 px-4 py-3.5 hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 bg-green-50 rounded-xl flex items-center justify-center"><svg class="w-4.5 h-4.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                    <span class="flex-1 text-sm font-medium text-slate-700 text-left">Pengaturan</span>
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <button class="w-full flex items-center gap-3 px-4 py-3.5 hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 bg-slate-50 rounded-xl flex items-center justify-center"><svg class="w-4.5 h-4.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                    <span class="flex-1 text-sm font-medium text-slate-700 text-left">Tentang Aplikasi</span>
                    <span class="text-[11px] text-slate-400">v1.0</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ================================================================== --}}
    {{-- BOTTOM SHEET MODALS                                                --}}
    {{-- ================================================================== --}}
    @include('layouts._mobile_modals')
@endsection

@push('scripts')
<script>
function mobileDashboard() {
    return {
        activeTab: 'home',

        showModalKaryawan: false,
        showModalAbsensi: false,
        showModalInventaris: false,
        showModalOperasional: false,
        editingKaryawan: false,
        editingInventaris: false,
        editingOperasional: false,

        nextKaryawanId: 5, nextAbsensiId: 1, nextInventarisId: 5, nextOperasionalId: 1,

        stats: { karyawanAktif: 0, hadirHariIni: 0, penugasanAktif: 0 },

        recentActivity: [],

        karyawan: [], formKaryawan: { id: null, nama: '', nik: '', jabatan: '', hp: '', status: 'Aktif' },
        absensi: [], formAbsensi: { id: null, nama: '', tanggal: '', jam: '', status: 'Hadir' },
        inventaris: [], formInventaris: { id: null, nama: '', jumlah: 1, kondisi: 'Baik', pj: '' },
        operasional: [], formOperasional: { id: null, teknisi: '', jenis: 'Pasang Baru', lokasi: '', status: 'Belum Dikerjakan' },

        rekapMingguan: [], rekapStats: { totalPasang: 0, totalTroubleshoot: 0, totalHadir: 0 },
        rekapTab: 'mingguan',

        exportToExcel(title, sections) {
            let html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8">';
            html += '<style>';
            html += 'body{font-family:Calibri,sans-serif;margin:20px;}';
            html += 'h1{color:#1F2937;font-size:20px;margin-bottom:4px;}';
            html += '.subtitle{color:#9ca3af;font-size:11px;margin-bottom:20px;}';
            html += 'h2{color:#374151;font-size:14px;margin:20px 0 8px 0;border-bottom:2px solid #e5e7eb;padding-bottom:4px;}';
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

        resetFormKaryawan() { this.editingKaryawan = false; this.formKaryawan = { id: null, nama: '', nik: '', jabatan: '', hp: '', status: 'Aktif' }; },
        resetFormAbsensi() { this.formAbsensi = { id: null, nama: '', tanggal: new Date().toISOString().slice(0,10), jam: '08:00', status: 'Hadir' }; },
        resetFormInventaris() { this.editingInventaris = false; this.formInventaris = { id: null, nama: '', jumlah: 1, kondisi: 'Baik', pj: '' }; },
        resetFormOperasional() { this.editingOperasional = false; this.formOperasional = { id: null, teknisi: '', jenis: 'Pasang Baru', lokasi: '', status: 'Belum Dikerjakan' }; },

        saveKaryawan() {
            if (this.editingKaryawan) { const i = this.karyawan.findIndex(k => k.id === this.formKaryawan.id); if (i !== -1) this.karyawan[i] = { ...this.formKaryawan }; }
            else { this.formKaryawan.id = this.nextKaryawanId++; this.karyawan.push({ ...this.formKaryawan }); }
            this.showModalKaryawan = false; this.resetFormKaryawan(); this.updateStats();
        },
        editKaryawan(k) { this.editingKaryawan = true; this.formKaryawan = { ...k }; this.showModalKaryawan = true; },
        deleteKaryawan(id) { if (confirm('Hapus?')) { this.karyawan = this.karyawan.filter(k => k.id !== id); this.updateStats(); } },

        saveAbsensi() { this.formAbsensi.id = this.nextAbsensiId++; this.absensi.push({ ...this.formAbsensi }); this.showModalAbsensi = false; this.resetFormAbsensi(); this.updateStats(); this.updateRekap(); },
        deleteAbsensi(id) { if (confirm('Hapus?')) { this.absensi = this.absensi.filter(a => a.id !== id); this.updateStats(); this.updateRekap(); } },

        saveInventaris() {
            if (this.editingInventaris) { const i = this.inventaris.findIndex(v => v.id === this.formInventaris.id); if (i !== -1) this.inventaris[i] = { ...this.formInventaris }; }
            else { this.formInventaris.id = this.nextInventarisId++; this.inventaris.push({ ...this.formInventaris }); }
            this.showModalInventaris = false; this.resetFormInventaris();
        },
        editInventaris(v) { this.editingInventaris = true; this.formInventaris = { ...v }; this.showModalInventaris = true; },
        deleteInventaris(id) { if (confirm('Hapus?')) { this.inventaris = this.inventaris.filter(v => v.id !== id); } },

        saveOperasional() {
            if (this.editingOperasional) { const i = this.operasional.findIndex(o => o.id === this.formOperasional.id); if (i !== -1) this.operasional[i] = { ...this.formOperasional }; }
            else { this.formOperasional.id = this.nextOperasionalId++; this.operasional.push({ ...this.formOperasional }); }
            this.showModalOperasional = false; this.resetFormOperasional(); this.updateStats(); this.updateRekap();
        },
        editOperasional(o) { this.editingOperasional = true; this.formOperasional = { ...o }; this.showModalOperasional = true; },
        deleteOperasional(id) { if (confirm('Hapus?')) { this.operasional = this.operasional.filter(o => o.id !== id); this.updateStats(); this.updateRekap(); } },

        updateStats() {
            this.stats = {
                karyawanAktif: this.karyawan.filter(k => k.status === 'Aktif').length,
                hadirHariIni: this.absensi.filter(a => a.status === 'Hadir').length,
                penugasanAktif: this.operasional.filter(o => o.status !== 'Selesai').length,
            };
            this.recentActivity = [
                ...this.operasional.slice().reverse().map(o => ({
                    title: o.jenis + ' — ' + o.teknisi,
                    subtitle: o.lokasi,
                    time: o.status,
                    color: o.jenis === 'Pasang Baru' ? 'bg-blue-50 text-blue-600' : o.jenis === 'Troubleshooting' ? 'bg-orange-50 text-orange-600' : 'bg-teal-50 text-teal-600',
                    icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>'
                })),
                ...this.absensi.slice().reverse().map(a => ({
                    title: a.nama + ' — ' + a.status,
                    subtitle: a.tanggal + ' ' + a.jam,
                    time: a.status,
                    color: a.status === 'Hadir' ? 'bg-emerald-50 text-emerald-600' : a.status === 'Izin' ? 'bg-amber-50 text-amber-600' : a.status === 'Sakit' ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-blue-600',
                    icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
                })),
            ].slice(0, 8);
        },

        updateRekap() {
            const hari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            const today = new Date(), dow = today.getDay(), mo = dow === 0 ? -6 : 1 - dow;
            this.rekapMingguan = hari.map((h, i) => {
                const d = new Date(today); d.setDate(today.getDate() + mo + i);
                return {
                    hari: h + ' (' + d.toLocaleDateString('id-ID', { day:'2-digit', month:'short' }) + ')',
                    pasang: this.operasional.filter(o => o.jenis === 'Pasang Baru').length,
                    troubleshoot: this.operasional.filter(o => o.jenis === 'Troubleshooting').length,
                    maintenance: this.operasional.filter(o => o.jenis === 'Maintenance').length,
                    hadir: this.absensi.filter(a => a.status === 'Hadir').length,
                    izinsakit: this.absensi.filter(a => a.status === 'Izin' || a.status === 'Sakit').length,
                };
            });
            this.rekapStats = {
                totalPasang: this.rekapMingguan.reduce((s,r) => s + r.pasang, 0),
                totalTroubleshoot: this.rekapMingguan.reduce((s,r) => s + r.troubleshoot, 0),
                totalHadir: this.rekapMingguan.reduce((s,r) => s + r.hadir, 0),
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
                { id: 1, nama: 'Ahmad Fauzi', tanggal: new Date().toISOString().slice(0, 10), jam: '07:58', status: 'Hadir' },
                { id: 2, nama: 'Budi Santoso', tanggal: new Date().toISOString().slice(0, 10), jam: '08:05', status: 'Hadir' },
                { id: 3, nama: 'Citra Dewi', tanggal: new Date().toISOString().slice(0, 10), jam: '07:55', status: 'Hadir' },
                { id: 4, nama: 'Dedi Kurniawan', tanggal: new Date().toISOString().slice(0, 10), jam: '07:45', status: 'Tugas Lapangan' },
                { id: 5, nama: 'Eko Prasetyo', tanggal: new Date().toISOString().slice(0, 10), jam: '08:10', status: 'Hadir' },
                { id: 6, nama: 'Fajar Nugroho', tanggal: new Date().toISOString().slice(0, 10), jam: '08:02', status: 'Hadir' },
                { id: 7, nama: 'Gita Sari', tanggal: new Date().toISOString().slice(0, 10), jam: '07:50', status: 'Hadir' },
                { id: 8, nama: 'Hendra Wijaya', tanggal: new Date().toISOString().slice(0, 10), jam: '-', status: 'Izin' },
            ];
            this.nextAbsensiId = 9;

            this.updateStats();
            this.updateRekap();
        },
    };
}
</script>
@endpush
