@extends('layouts.app')

@section('title', 'Peran Pekerjaan — RITME')

@section('content')
<div class="space-y-5">
    <div>
        <p class="text-xs uppercase tracking-widest text-[#06B6D4]">Tata Kelola</p>
        <h1 class="text-2xl font-bold text-white">Peran / Pekerjaan Pengguna</h1>
        <p class="mt-1 text-sm text-slate-400">Kelola pilihan pekerjaan yang tampil saat pengguna mendaftar dan di pengaturan profil. Peran akun User/Admin tetap ditentukan oleh sistem.</p>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
            <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.occupations.store') }}" class="flex flex-col gap-3 rounded-2xl border border-[#252A3D] bg-[#181B28] p-5 sm:flex-row">
        @csrf
        <label class="flex-1 text-sm">Tambah pilihan pekerjaan
            <input name="label" required maxlength="100" value="{{ old('label') }}" placeholder="Contoh: Tenaga Kesehatan" class="mt-1 w-full rounded-xl bg-[#0F111A] p-3 text-white">
        </label>
        <button class="self-end rounded-xl bg-[#8B5CF6] px-5 py-3 text-sm font-semibold text-white hover:bg-violet-500">Tambah Pilihan</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-[#252A3D] bg-[#181B28]">
        <table class="w-full min-w-[800px] text-left text-sm">
            <thead class="text-xs text-slate-400"><tr><th class="p-4">Nama pilihan</th><th class="p-4">Kode</th><th class="p-4">Profil pengguna</th><th class="p-4">Status</th><th class="p-4">Aksi</th></tr></thead>
            <tbody>
                @forelse ($occupations as $occupation)
                    <tr class="border-t border-[#252A3D]">
                        <td class="p-3"><label class="sr-only" for="occupation-label-{{ $occupation->occupation_option_id }}">Nama pekerjaan</label><input id="occupation-label-{{ $occupation->occupation_option_id }}" form="occupation-form-{{ $occupation->occupation_option_id }}" name="label" value="{{ $occupation->label }}" required maxlength="100" class="w-full rounded-lg bg-[#0F111A] p-2"></td>
                        <td class="p-3 font-mono text-xs text-slate-400">{{ $occupation->slug }}</td>
                        <td class="p-3">{{ $occupation->profiles_count }}</td>
                        <td class="p-3"><label class="inline-flex items-center gap-2"><input form="occupation-form-{{ $occupation->occupation_option_id }}" type="checkbox" name="is_active" value="1" @checked($occupation->is_active)> Aktif</label></td>
                        <td class="p-3"><form id="occupation-form-{{ $occupation->occupation_option_id }}" method="POST" action="{{ route('admin.occupations.update', $occupation->occupation_option_id) }}">@csrf @method('PUT')<button class="rounded-lg bg-[#06B6D4]/20 px-3 py-2 font-semibold text-cyan-200">Simpan</button></form></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-slate-400">Belum ada pilihan pekerjaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="text-xs text-slate-500">Pilihan nonaktif tidak muncul pada pendaftaran baru. Profil lama tetap menyimpan nilai sebelumnya. Kode internal tidak berubah saat nama pilihan diedit.</p>
</div>
@endsection
