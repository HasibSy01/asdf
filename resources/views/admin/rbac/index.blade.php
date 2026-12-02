@extends('layouts.app')

@section('title', 'Manajemen Pengguna & RBAC')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="page-header">
        <h1 class="page-title">Manajemen Pengguna &amp; RBAC</h1>
        <p class="page-subtitle">
            Kelola akun pengguna, role, dan hak akses sistem &bull; {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </p>
    </div>

    {{-- Stat Cards --}}
    <div class="grid-3">
        <div class="stat-card">
            <div class="stat-label">Total Pengguna</div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-sub">Seluruh akun aktif di sistem</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Admin SPPG</div>
            <div class="stat-value">{{ $totalAdmin }}</div>
            <div class="stat-sub">Hak akses penuh operasional</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Ahli Gizi</div>
            <div class="stat-value">{{ $totalGizi }}</div>
            <div class="stat-sub">Hak akses validasi &amp; gizi</div>
        </div>
    </div>

    {{-- Role Matrix (Langsung Bisa Diedit) --}}
    <div class="card">
        <form method="POST" action="{{ route('admin.rbac.permissions.update') }}">
            @csrf
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="card-title mb-0">Kontrol Hak Akses Role (RBAC)</h2>
                    <p class="text-xs text-[#666666] mt-0.5">Ubah tingkat akses (Penuh, Baca, atau Tidak Ada) per modul lalu klik Simpan Hak Akses.</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="resetRbacDefault()" class="gizi-btn-secondary">
                        Reset Default
                    </button>
                    <button type="submit" class="gizi-btn-primary">
                        Simpan Hak Akses
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="data-table text-xs">
                    <thead>
                        <tr>
                            <th>Modul / Fitur</th>
                            <th class="text-center" style="width: 170px;">Admin SPPG</th>
                            <th class="text-center" style="width: 170px;">Ahli Gizi</th>
                            <th class="text-center" style="width: 170px;">Publik</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rbacMatrix as $row)
                            @php
                                $k = $row['key'];
                                $styleFor = fn ($val) => match ($val) {
                                    'penuh' => 'background:#DCFCE7;color:#166534;border-color:#86EFAC;font-weight:700;',
                                    'baca'  => 'background:#EEF2FF;color:#3730A3;border-color:#C7D2FE;font-weight:700;',
                                    default => 'background:#F1F5F9;color:#64748B;border-color:#CBD5E1;font-weight:600;',
                                };
                            @endphp
                            <tr>
                                <td class="font-semibold text-[#0F172A]">{{ $row['label'] }}</td>
                                <td class="text-center">
                                    @if(!empty($row['locked_admin']))
                                        <input type="hidden" name="permissions[{{ $k }}][admin]" value="penuh">
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold bg-[#DCFCE7] text-[#166534] border border-[#86EFAC]">
                                            Penuh (Terkunci)
                                        </span>
                                    @else
                                        <select name="permissions[{{ $k }}][admin]" onchange="styleRbacSelect(this)"
                                                class="gizi-input text-xs text-center rbac-perm-select"
                                                style="height:32px;padding:0 10px;{{ $styleFor($row['admin']) }}">
                                            <option value="penuh" {{ $row['admin'] === 'penuh' ? 'selected' : '' }}>Penuh</option>
                                            <option value="baca" {{ $row['admin'] === 'baca' ? 'selected' : '' }}>Baca</option>
                                            <option value="none" {{ $row['admin'] === 'none' ? 'selected' : '' }}>Tidak Ada</option>
                                        </select>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <select name="permissions[{{ $k }}][ahli_gizi]" onchange="styleRbacSelect(this)"
                                            class="gizi-input text-xs text-center rbac-perm-select"
                                            style="height:32px;padding:0 10px;{{ $styleFor($row['ahli_gizi']) }}">
                                        <option value="penuh" {{ $row['ahli_gizi'] === 'penuh' ? 'selected' : '' }}>Penuh</option>
                                        <option value="baca" {{ $row['ahli_gizi'] === 'baca' ? 'selected' : '' }}>Baca</option>
                                        <option value="none" {{ $row['ahli_gizi'] === 'none' ? 'selected' : '' }}>Tidak Ada</option>
                                    </select>
                                </td>
                                <td class="text-center">
                                    <select name="permissions[{{ $k }}][publik]" onchange="styleRbacSelect(this)"
                                            class="gizi-input text-xs text-center rbac-perm-select"
                                            style="height:32px;padding:0 10px;{{ $styleFor($row['publik']) }}">
                                        <option value="penuh" {{ $row['publik'] === 'penuh' ? 'selected' : '' }}>Penuh</option>
                                        <option value="baca" {{ $row['publik'] === 'baca' ? 'selected' : '' }}>Baca</option>
                                        <option value="none" {{ $row['publik'] === 'none' ? 'selected' : '' }}>Tidak Ada</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
        <form id="form-reset-rbac" method="POST" action="{{ route('admin.rbac.permissions.reset') }}" class="hidden">
            @csrf
        </form>
    </div>

    {{-- Search & Filter + Tambah Pengguna --}}
    <div class="card">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h2 class="card-title mb-0">Daftar Pengguna</h2>
            <button type="button"
                onclick="document.getElementById('modal-tambah').classList.remove('hidden')"
                class="btn-primary text-sm px-4 py-2 rounded-xl font-bold flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Pengguna
            </button>
        </div>

        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('admin.rbac.index') }}" class="flex flex-col sm:flex-row gap-2 mb-4">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, username, atau email…"
                class="form-input flex-1 text-sm">
            <select name="role" class="form-input text-sm sm:w-48">
                <option value="">Semua Role</option>
                <option value="admin" {{ $roleFilter === 'admin' ? 'selected' : '' }}>Admin SPPG</option>
                <option value="ahli_gizi" {{ $roleFilter === 'ahli_gizi' ? 'selected' : '' }}>Ahli Gizi</option>
            </select>
            <button type="submit" class="btn-primary text-sm px-4 py-2 rounded-xl font-bold">Filter</button>
            @if($search || $roleFilter)
                <a href="{{ route('admin.rbac.index') }}" class="btn-secondary text-sm px-4 py-2 rounded-xl font-bold flex items-center">Reset</a>
            @endif
        </form>

        {{-- Tabel Pengguna --}}
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $user)
                    <tr class="{{ $user->id === auth()->id() ? 'bg-[#5027EF]/5' : '' }}">
                        <td class="text-[#666666]">{{ $users->firstItem() + $i }}</td>
                        <td class="font-semibold">
                            {{ $user->name }}
                            @if($user->id === auth()->id())
                                <span class="ml-1 text-[10px] bg-[#FFBD17] text-black font-bold px-1.5 py-0.5 rounded-full">Anda</span>
                            @endif
                        </td>
                        <td class="text-[#666666] font-mono text-xs">{{ $user->username }}</td>
                        <td class="text-[#666666] text-xs">{{ $user->email }}</td>
                        <td>
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($user->role === 'admin')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-[#5027EF]/10 text-[#5027EF]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#5027EF]"></span>
                                        Admin SPPG
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-[#164863]/10 text-[#164863]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#164863]"></span>
                                        Ahli Gizi
                                    </span>
                                @endif
                                @if(in_array($user->id, $customPermUserIds ?? [], true))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]" title="Pengguna ini memiliki pengaturan hak akses modul khusus">
                                        Akses Kustom
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="text-xs text-[#666666]">{{ $user->created_at?->format('d/m/Y') ?? '—' }}</td>
                        <td>
                            <div class="flex items-center justify-center gap-1.5">
                                {{-- Edit --}}
                                <button type="button"
                                    onclick="openEditModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->username }}', '{{ $user->email }}', '{{ $user->role }}', {{ $user->id === auth()->id() ? 'true' : 'false' }})"
                                    class="p-1.5 rounded-lg text-[#5027EF] hover:bg-[#5027EF]/10 transition" title="Edit pengguna &amp; kontrol akses">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                {{-- Reset Password --}}
                                <button type="button"
                                    onclick="openResetModal({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                    class="p-1.5 rounded-lg text-[#FFBD17] hover:bg-[#FFBD17]/10 transition" title="Reset password">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                    </svg>
                                </button>
                                {{-- Hapus --}}
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.rbac.destroy', $user) }}"
                                    onsubmit="return mbgConfirmForm(event, 'Pengguna {{ addslashes($user->name) }} akan dihapus permanen dari sistem.', 'Hapus Pengguna?', 'danger')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus pengguna">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                                        </svg>
                                    </button>
                                </form>
                                @else
                                <span class="p-1.5 opacity-30 cursor-not-allowed" title="Tidak bisa hapus akun sendiri">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                    </svg>
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-[#666666] py-8">
                            Tidak ada pengguna ditemukan
                            @if($search || $roleFilter)
                                untuk filter yang dipilih.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
        <div class="mt-4">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>

{{-- ============================================================ --}}
{{-- MODAL: Tambah Pengguna                                        --}}
{{-- ============================================================ --}}
<div id="modal-tambah" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
        <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-[#E5E5E5]">
            <div>
                <span class="text-xs font-bold text-[#5027EF] uppercase tracking-wider">Tambah Pengguna</span>
                <h3 class="text-lg font-extrabold text-[#000000] mt-0.5">Buat Akun Baru</h3>
            </div>
            <button type="button" onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                class="p-1.5 rounded-xl text-[#666666] hover:text-[#000000] hover:bg-[#F7F6F2] transition" aria-label="Tutup">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.rbac.store') }}" class="px-6 py-5 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="form-input" placeholder="Contoh: Budi Santoso" required maxlength="100">
                </div>
                <div>
                    <label class="form-label">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" class="form-input" placeholder="Contoh: budi.santoso" required maxlength="50">
                </div>
                <div>
                    <label class="form-label">Role <span class="text-red-500">*</span></label>
                    <select name="role" class="form-input" required>
                        <option value="admin">Admin SPPG</option>
                        <option value="ahli_gizi">Ahli Gizi</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" class="form-input" placeholder="Contoh: budi@email.com" required>
                </div>
                <div>
                    <label class="form-label">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter" required minlength="8">
                </div>
                <div>
                    <label class="form-label">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required minlength="8">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                    class="btn-secondary text-sm px-4 py-2 rounded-xl font-bold">Batal</button>
                <button type="submit" class="btn-primary text-sm px-4 py-2 rounded-xl font-bold">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL: Edit Pengguna & Kontrol Akses Modul                   --}}
{{-- ============================================================ --}}
<div id="modal-edit" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-[#E5E5E5] shrink-0">
            <div>
                <span class="text-xs font-bold text-[#5027EF] uppercase tracking-wider">Edit Pengguna</span>
                <h3 class="text-lg font-extrabold text-[#000000] mt-0.5">Perbarui Data Akun &amp; Kontrol Akses</h3>
            </div>
            <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')"
                class="p-1.5 rounded-xl text-[#666666] hover:text-[#000000] hover:bg-[#F7F6F2] transition" aria-label="Tutup">✕</button>
        </div>
        <form id="form-edit" method="POST" action="" class="flex flex-col flex-1 min-h-0">
            @csrf
            <div class="px-6 py-5 space-y-5 overflow-y-auto flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="edit-name" name="name" class="form-input" required maxlength="100">
                    </div>
                    <div>
                        <label class="form-label">Username <span class="text-red-500">*</span></label>
                        <input type="text" id="edit-username" name="username" class="form-input" required maxlength="50">
                    </div>
                    <div>
                        <label class="form-label">Role <span class="text-red-500">*</span></label>
                        <select id="edit-role" name="role" class="form-input" required>
                            <option value="admin">Admin SPPG</option>
                            <option value="ahli_gizi">Ahli Gizi</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="edit-email" name="email" class="form-input" required>
                    </div>
                </div>

                {{-- Kontrol Akses Modul / Fitur Khusus Pengguna --}}
                <div class="pt-4 border-t border-[#E5E5E5]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                        <div>
                            <h4 class="text-sm font-extrabold text-[#0F172A]">Kontrol Akses Modul / Fitur</h4>
                            <p class="text-xs text-[#666666] mt-0.5">
                                Atur hak akses pengguna ini per modul: <strong>Penuh</strong> (kelola), <strong>Baca</strong> (lihat saja), atau <strong>Tidak Ada</strong>.
                            </p>
                        </div>
                        <button type="button" onclick="applyRoleDefaultPerms()" class="gizi-btn-secondary text-xs shrink-0" style="height:32px;padding:0 12px;">
                            Ikuti Default Role
                        </button>
                    </div>

                    <div class="border border-[#E2E8F0] rounded-xl overflow-hidden">
                        <table class="data-table text-xs mb-0">
                            <thead>
                                <tr>
                                    <th>Modul / Fitur</th>
                                    <th class="text-center" style="width: 175px;">Tingkat Akses</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rbacMatrix as $row)
                                    @php $k = $row['key']; @endphp
                                    <tr>
                                        <td class="font-semibold text-[#0F172A]">
                                            {{ $row['label'] }}
                                            @if($k === 'rbac')
                                                <span id="edit-rbac-self-note" class="hidden ml-1 text-[10px] font-semibold text-[#166534]">(Terkunci untuk akun sendiri)</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <select id="edit-perm-{{ $k }}"
                                                    name="user_permissions[{{ $k }}]"
                                                    onchange="styleRbacSelect(this)"
                                                    class="gizi-input text-xs text-center edit-user-perm-select"
                                                    data-module="{{ $k }}"
                                                    style="height:32px;padding:0 10px;">
                                                <option value="penuh">Penuh</option>
                                                <option value="baca">Baca</option>
                                                <option value="none">Tidak Ada</option>
                                            </select>
                                            @if($k === 'rbac')
                                                <input type="hidden" id="edit-perm-rbac-hidden" name="user_permissions[rbac]" value="penuh" disabled>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2 px-6 py-4 border-t border-[#E5E5E5] bg-[#FAFAFA] shrink-0">
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')"
                    class="btn-secondary text-sm px-4 py-2 rounded-xl font-bold">Batal</button>
                <button type="submit" class="btn-primary text-sm px-4 py-2 rounded-xl font-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL: Reset Password                                         --}}
{{-- ============================================================ --}}
<div id="modal-reset" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
        <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-[#E5E5E5]">
            <div>
                <span class="text-xs font-bold text-[#FFBD17] uppercase tracking-wider">Reset Password</span>
                <h3 id="reset-modal-title" class="text-lg font-extrabold text-[#000000] mt-0.5">Reset Password Pengguna</h3>
            </div>
            <button type="button" onclick="document.getElementById('modal-reset').classList.add('hidden')"
                class="p-1.5 rounded-xl text-[#666666] hover:text-[#000000] hover:bg-[#F7F6F2] transition" aria-label="Tutup">✕</button>
        </div>
        <form id="form-reset" method="POST" action="" class="px-6 py-5 space-y-4">
            @csrf
            <div>
                <label class="form-label">Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="new_password" class="form-input" placeholder="Min. 8 karakter" required minlength="8">
            </div>
            <div>
                <label class="form-label">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="new_password_confirmation" class="form-input" placeholder="Ulangi password baru" required minlength="8">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-reset').classList.add('hidden')"
                    class="btn-secondary text-sm px-4 py-2 rounded-xl font-bold">Batal</button>
                <button type="submit" class="bg-[#FFBD17] hover:brightness-95 text-black text-sm px-4 py-2 rounded-xl font-bold transition">Reset Password</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const RBAC_USER_PERMS = @json($userPermMap ?? []);
const RBAC_ROLE_DEFAULTS = @json($roleDefaultsMap ?? []);
let currentEditIsSelf = false;

function populateEditPermissions(perms, isSelf) {
    const rbacSelfNote = document.getElementById('edit-rbac-self-note');
    const rbacHidden = document.getElementById('edit-perm-rbac-hidden');

    document.querySelectorAll('.edit-user-perm-select').forEach(function (sel) {
        const modKey = sel.getAttribute('data-module');
        let val = (perms && perms[modKey]) ? perms[modKey] : 'none';

        if (modKey === 'rbac' && isSelf) {
            val = 'penuh';
            sel.value = 'penuh';
            sel.disabled = true;
            if (rbacHidden) rbacHidden.disabled = false;
            if (rbacSelfNote) rbacSelfNote.classList.remove('hidden');
        } else {
            sel.disabled = false;
            sel.value = val;
            if (modKey === 'rbac') {
                if (rbacHidden) rbacHidden.disabled = true;
                if (rbacSelfNote) rbacSelfNote.classList.add('hidden');
            }
        }
        styleRbacSelect(sel);
    });
}

function applyRoleDefaultPerms() {
    const selectedRole = document.getElementById('edit-role').value;
    const roleDefaults = RBAC_ROLE_DEFAULTS[selectedRole] || {};
    populateEditPermissions(roleDefaults, currentEditIsSelf);
}

function openEditModal(id, name, username, email, role, isSelf) {
    currentEditIsSelf = Boolean(isSelf);
    const form = document.getElementById('form-edit');
    form.action = '/admin/manajemen-pengguna/' + id + '/update';
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-username').value = username;
    document.getElementById('edit-email').value = email;
    document.getElementById('edit-role').value = role;

    const perms = RBAC_USER_PERMS[id] || RBAC_ROLE_DEFAULTS[role] || {};
    populateEditPermissions(perms, currentEditIsSelf);

    document.getElementById('modal-edit').classList.remove('hidden');
}

function styleRbacSelect(el) {
    if (el.value === 'penuh') {
        el.style.background = '#DCFCE7';
        el.style.color = '#166534';
        el.style.borderColor = '#86EFAC';
        el.style.fontWeight = '700';
    } else if (el.value === 'baca') {
        el.style.background = '#EEF2FF';
        el.style.color = '#3730A3';
        el.style.borderColor = '#C7D2FE';
        el.style.fontWeight = '700';
    } else {
        el.style.background = '#F1F5F9';
        el.style.color = '#64748B';
        el.style.borderColor = '#CBD5E1';
        el.style.fontWeight = '600';
    }
}

function resetRbacDefault() {
    mbgOpenModal({
        title: 'Reset Hak Akses RBAC?',
        message: 'Kembalikan seluruh pengaturan matriks hak akses Admin, Ahli Gizi, dan Publik ke konfigurasi default?',
        variant: 'info',
        confirmText: 'Ya, Reset Default',
        onConfirm: function () {
            document.getElementById('form-reset-rbac').submit();
        }
    });
}

function openResetModal(id, name) {
    const form = document.getElementById('form-reset');
    form.action = '/admin/manajemen-pengguna/' + id + '/reset-password';
    document.getElementById('reset-modal-title').textContent = 'Reset Password: ' + name;
    document.getElementById('modal-reset').classList.remove('hidden');
}

// Close on backdrop click
['modal-tambah', 'modal-edit', 'modal-reset'].forEach(function(id) {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) this.classList.add('hidden');
    });
});

// Close on ESC (supplement layout's global listener)
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        ['modal-tambah', 'modal-edit', 'modal-reset'].forEach(function(id) {
            document.getElementById(id).classList.add('hidden');
        });
    }
});

// Auto-open tambah modal if validation error was for a store action
@if($errors->any() && old('password'))
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('modal-tambah').classList.remove('hidden');
});
@endif
</script>
@endpush
