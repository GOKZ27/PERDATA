{{-- ================================================================== --}}
{{-- SHARED MODAL PARTIAL                                              --}}
{{-- Desktop: centered overlay   |   Mobile: bottom sheet               --}}
{{-- ================================================================== --}}

{{-- ======================== MODAL KARYAWAN ======================== --}}
{{-- Desktop --}}
<div x-show="showModalKaryawan" x-cloak
     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 hidden lg:flex items-center justify-center p-4 bg-black/50">
    <div @click.away="showModalKaryawan = false"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
         class="bg-white rounded-2xl shadow-2xl ring-1 ring-slate-100 w-full max-w-md p-6 max-h-[85vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-gray-900" x-text="editingKaryawan ? 'Edit Karyawan' : 'Tambah Karyawan'"></h4>
            <button @click="showModalKaryawan = false" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form @submit.prevent="saveKaryawan()" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap</label>
                <input x-model="formKaryawan.nama" type="text" required placeholder="Masukkan nama lengkap"
                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">NIK</label>
                    <input x-model="formKaryawan.nik" type="text" required placeholder="Nomor induk"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. HP</label>
                    <input x-model="formKaryawan.hp" type="text" required placeholder="08xxx"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jabatan</label>
                <select x-model="formKaryawan.jabatan" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                    <option value="">Pilih Jabatan</option>
                    <option>Teknisi FO</option>
                    <option>Teknisi Jaringan</option>
                    <option>Field Officer</option>
                    <option>Admin</option>
                    <option>Manager</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                <select x-model="formKaryawan.status" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                    <option>Aktif</option>
                    <option>Cuti</option>
                    <option>Keluar</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showModalKaryawan = false"
                        class="px-5 py-2.5 text-sm text-gray-600 hover:bg-gray-100 rounded-xl font-medium transition-colors">Batal</button>
                <button type="submit"
                        class="px-5 py-2.5 text-sm bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl font-semibold shadow-md shadow-blue-500/30 transition-all hover:-translate-y-0.5">Simpan</button>
            </div>
        </form>
    </div>
</div>
{{-- Mobile Bottom Sheet --}}
<div x-show="showModalKaryawan" x-cloak
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
     class="fixed inset-x-0 bottom-0 z-50 flex lg:hidden flex-col bg-white rounded-t-3xl shadow-2xl max-h-[90vh]">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <div class="w-10 h-1 bg-slate-200 rounded-full mx-auto absolute top-2 left-1/2 -translate-x-1/2"></div>
        <h4 class="text-base font-semibold text-slate-800" x-text="editingKaryawan ? 'Edit Karyawan' : 'Tambah Karyawan'"></h4>
        <button @click="showModalKaryawan = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <form @submit.prevent="saveKaryawan()" class="flex-1 overflow-y-auto px-5 py-4 space-y-3.5">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap</label>
            <input x-model="formKaryawan.nama" type="text" required placeholder="Masukkan nama"
                   class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">NIK</label>
                <input x-model="formKaryawan.nik" type="text" required placeholder="NIK"
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. HP</label>
                <input x-model="formKaryawan.hp" type="text" required placeholder="08xxx"
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jabatan</label>
            <select x-model="formKaryawan.jabatan" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                <option value="">Pilih Jabatan</option>
                <option>Teknisi FO</option>
                <option>Teknisi Jaringan</option>
                <option>Field Officer</option>
                <option>Admin</option>
                <option>Manager</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status</label>
            <select x-model="formKaryawan.status" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                <option>Aktif</option>
                <option>Cuti</option>
                <option>Keluar</option>
            </select>
        </div>
        <div class="pt-2 pb-4">
            <button type="submit"
                    class="w-full py-3 bg-primary hover:bg-blue-700 text-white rounded-xl font-semibold text-sm transition-colors">Simpan</button>
        </div>
    </form>
</div>

{{-- ======================== MODAL ABSENSI ======================== --}}
{{-- Desktop --}}
<div x-show="showModalAbsensi" x-cloak
     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 hidden lg:flex items-center justify-center p-4 bg-black/50">
    <div @click.away="showModalAbsensi = false"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
         class="bg-white rounded-2xl shadow-2xl ring-1 ring-slate-100 w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-gray-900">Input Absensi</h4>
            <button @click="showModalAbsensi = false" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form @submit.prevent="saveAbsensi()" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pilih Karyawan</label>
                <select x-model="formAbsensi.karyawan_id" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                    <option value="">-- Pilih Karyawan --</option>
                    <template x-for="k in karyawan.filter(x => x.status === 'Aktif')" :key="k.id">
                        <option :value="k.id" x-text="k.nama"></option>
                    </template>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal</label>
                    <input x-model="formAbsensi.tanggal" type="date" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Masuk</label>
                    <input x-model="formAbsensi.jam" type="time" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                <select x-model="formAbsensi.status" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                    <option>Hadir</option>
                    <option>Izin</option>
                    <option>Sakit</option>
                    <option>Tugas Lapangan</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showModalAbsensi = false"
                        class="px-5 py-2.5 text-sm text-gray-600 hover:bg-gray-100 rounded-xl font-medium transition-colors">Batal</button>
                <button type="submit"
                        class="px-5 py-2.5 text-sm bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl font-semibold shadow-md shadow-blue-500/30 transition-all hover:-translate-y-0.5">Simpan</button>
            </div>
        </form>
    </div>
</div>
{{-- Mobile Bottom Sheet --}}
<div x-show="showModalAbsensi" x-cloak
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
     class="fixed inset-x-0 bottom-0 z-50 flex lg:hidden flex-col bg-white rounded-t-3xl shadow-2xl max-h-[90vh]">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <div class="w-10 h-1 bg-slate-200 rounded-full mx-auto absolute top-2 left-1/2 -translate-x-1/2"></div>
        <h4 class="text-base font-semibold text-slate-800">Input Absensi</h4>
        <button @click="showModalAbsensi = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <form @submit.prevent="saveAbsensi()" class="flex-1 overflow-y-auto px-5 py-4 space-y-3.5">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Karyawan</label>
            <select x-model="formAbsensi.karyawan_id" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                <option value="">-- Pilih Karyawan --</option>
                <template x-for="k in karyawan.filter(x => x.status === 'Aktif')" :key="k.id">
                    <option :value="k.id" x-text="k.nama"></option>
                </template>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal</label>
                <input x-model="formAbsensi.tanggal" type="date" required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jam Masuk</label>
                <input x-model="formAbsensi.jam" type="time" required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status</label>
            <select x-model="formAbsensi.status" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                <option>Hadir</option>
                <option>Izin</option>
                <option>Sakit</option>
                <option>Tugas Lapangan</option>
            </select>
        </div>
        <div class="pt-2 pb-4">
            <button type="submit"
                    class="w-full py-3 bg-primary hover:bg-blue-700 text-white rounded-xl font-semibold text-sm transition-colors">Simpan</button>
        </div>
    </form>
</div>

{{-- ======================== MODAL INVENTARIS ======================== --}}
{{-- Desktop --}}
<div x-show="showModalInventaris" x-cloak
     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 hidden lg:flex items-center justify-center p-4 bg-black/50">
    <div @click.away="showModalInventaris = false"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
         class="bg-white rounded-2xl shadow-2xl ring-1 ring-slate-100 w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-gray-900" x-text="editingInventaris ? 'Edit Alat' : 'Tambah Alat'"></h4>
            <button @click="showModalInventaris = false" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form @submit.prevent="saveInventaris()" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Alat / Barang</label>
                <input x-model="formInventaris.nama" type="text" required placeholder="Contoh: Splicer, OTDR"
                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah</label>
                    <input x-model="formInventaris.jumlah" type="number" min="1" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kondisi</label>
                    <select x-model="formInventaris.kondisi" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                        <option>Baik</option>
                        <option>Perlu Perbaikan</option>
                        <option>Rusak</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Penanggung Jawab</label>
                <select x-model="formInventaris.pj" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                    <option value="">Pilih Karyawan</option>
                    <template x-for="k in karyawan.filter(x => x.status === 'Aktif')" :key="k.id">
                        <option :value="k.id" x-text="k.nama"></option>
                    </template>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showModalInventaris = false"
                        class="px-5 py-2.5 text-sm text-gray-600 hover:bg-gray-100 rounded-xl font-medium transition-colors">Batal</button>
                <button type="submit"
                        class="px-5 py-2.5 text-sm bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl font-semibold shadow-md shadow-blue-500/30 transition-all hover:-translate-y-0.5">Simpan</button>
            </div>
        </form>
    </div>
</div>
{{-- Mobile Bottom Sheet --}}
<div x-show="showModalInventaris" x-cloak
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
     class="fixed inset-x-0 bottom-0 z-50 flex lg:hidden flex-col bg-white rounded-t-3xl shadow-2xl max-h-[90vh]">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <div class="w-10 h-1 bg-slate-200 rounded-full mx-auto absolute top-2 left-1/2 -translate-x-1/2"></div>
        <h4 class="text-base font-semibold text-slate-800" x-text="editingInventaris ? 'Edit Alat' : 'Tambah Alat'"></h4>
        <button @click="showModalInventaris = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <form @submit.prevent="saveInventaris()" class="flex-1 overflow-y-auto px-5 py-4 space-y-3.5">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Alat / Barang</label>
            <input x-model="formInventaris.nama" type="text" required placeholder="Contoh: Splicer, OTDR"
                   class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah</label>
                <input x-model="formInventaris.jumlah" type="number" min="1" required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kondisi</label>
                <select x-model="formInventaris.kondisi" required
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                    <option>Baik</option>
                    <option>Perlu Perbaikan</option>
                    <option>Rusak</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Penanggung Jawab</label>
            <select x-model="formInventaris.pj" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                <option value="">Pilih Karyawan</option>
                <template x-for="k in karyawan.filter(x => x.status === 'Aktif')" :key="k.id">
                    <option :value="k.id" x-text="k.nama"></option>
                </template>
            </select>
        </div>
        <div class="pt-2 pb-4">
            <button type="submit"
                    class="w-full py-3 bg-primary hover:bg-blue-700 text-white rounded-xl font-semibold text-sm transition-colors">Simpan</button>
        </div>
    </form>
</div>

{{-- ======================== MODAL OPERASIONAL ======================== --}}
{{-- Desktop --}}
<div x-show="showModalOperasional" x-cloak
     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 hidden lg:flex items-center justify-center p-4 bg-black/50">
    <div @click.away="showModalOperasional = false"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
         class="bg-white rounded-2xl shadow-2xl ring-1 ring-slate-100 w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-gray-900" x-text="editingOperasional ? 'Edit Penugasan' : 'Tambah Penugasan'"></h4>
            <button @click="showModalOperasional = false" class="p-1.5 rounded-xl hover:bg-gray-100 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form @submit.prevent="saveOperasional()" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pilih Teknisi</label>
                <select x-model="formOperasional.karyawan_id" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                    <option value="">-- Pilih Teknisi --</option>
                    <template x-for="k in karyawan.filter(x => x.status === 'Aktif' && (x.jabatan === 'Teknisi FO' || x.jabatan === 'Teknisi Jaringan' || x.jabatan === 'Field Officer'))" :key="k.id">
                        <option :value="k.id" x-text="k.nama + ' (' + k.jabatan + ')'"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Pekerjaan</label>
                <select x-model="formOperasional.jenis" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                    <option>Pasang Baru</option>
                    <option>Troubleshooting</option>
                    <option>Maintenance</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Lokasi / ODP</label>
                <input x-model="formOperasional.lokasi" type="text" required placeholder="Contoh: ODP-RT05, Jl. Mawar No.12"
                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal</label>
                    <input x-model="formOperasional.tanggal" type="date" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status Pekerjaan</label>
                    <select x-model="formOperasional.status" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-400 outline-none transition">
                        <option>Belum Dikerjakan</option>
                        <option>Proses</option>
                        <option>Selesai</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showModalOperasional = false"
                        class="px-5 py-2.5 text-sm text-gray-600 hover:bg-gray-100 rounded-xl font-medium transition-colors">Batal</button>
                <button type="submit"
                        class="px-5 py-2.5 text-sm bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl font-semibold shadow-md shadow-blue-500/30 transition-all hover:-translate-y-0.5">Simpan</button>
            </div>
        </form>
    </div>
</div>
{{-- Mobile Bottom Sheet --}}
<div x-show="showModalOperasional" x-cloak
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
     class="fixed inset-x-0 bottom-0 z-50 flex lg:hidden flex-col bg-white rounded-t-3xl shadow-2xl max-h-[90vh]">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <div class="w-10 h-1 bg-slate-200 rounded-full mx-auto absolute top-2 left-1/2 -translate-x-1/2"></div>
        <h4 class="text-base font-semibold text-slate-800" x-text="editingOperasional ? 'Edit Penugasan' : 'Tambah Penugasan'"></h4>
        <button @click="showModalOperasional = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <form @submit.prevent="saveOperasional()" class="flex-1 overflow-y-auto px-5 py-4 space-y-3.5">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Teknisi</label>
            <select x-model="formOperasional.karyawan_id" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                <option value="">-- Pilih Teknisi --</option>
                <template x-for="k in karyawan.filter(x => x.status === 'Aktif' && (x.jabatan === 'Teknisi FO' || x.jabatan === 'Teknisi Jaringan' || x.jabatan === 'Field Officer'))" :key="k.id">
                    <option :value="k.id" x-text="k.nama + ' (' + k.jabatan + ')'"></option>
                </template>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jenis Pekerjaan</label>
            <select x-model="formOperasional.jenis" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                <option>Pasang Baru</option>
                <option>Troubleshooting</option>
                <option>Maintenance</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lokasi / ODP</label>
            <input x-model="formOperasional.lokasi" type="text" required placeholder="ODP-RT05, Jl. Mawar No.12"
                   class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal</label>
                <input x-model="formOperasional.tanggal" type="date" required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Pekerjaan</label>
                <select x-model="formOperasional.status" required
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-slate-50 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                    <option>Belum Dikerjakan</option>
                    <option>Proses</option>
                    <option>Selesai</option>
                </select>
            </div>
        </div>
        <div class="pt-2 pb-4">
            <button type="submit"
                    class="w-full py-3 bg-primary hover:bg-blue-700 text-white rounded-xl font-semibold text-sm transition-colors">Simpan</button>
        </div>
    </form>
</div>
