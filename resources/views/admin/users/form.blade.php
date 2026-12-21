@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
    @php
        $isEdit = $user->exists;
        $isSelf = $isEdit && $user->id === auth()->id();
        $inputClass = 'w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
        $labelClass = 'font-label text-label-md text-on-surface';
    @endphp

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-body text-body-sm text-on-surface-muted">
            <a href="{{ route('admin.users.index') }}" class="transition-colors duration-150 hover:text-primary">Manajemen Pengguna</a>
            <span aria-hidden="true">/</span>
            <span class="font-label text-on-surface">{{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' }}</span>
        </nav>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 font-label text-label-md text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <section class="mx-auto w-full max-w-3xl rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
        <div class="flex flex-col gap-1 border-b border-outline pb-4">
            <h2 class="font-headline text-headline-sm text-on-surface">{{ $isEdit ? 'Edit Akun Pengguna' : 'Formulir Pengguna Baru' }}</h2>
            <p class="font-body text-body-sm text-on-surface-muted">
                @if ($isSelf)
                    Anda sedang mengubah akun sendiri. Jika mengganti role menjadi editor, Anda akan kehilangan akses modul khusus admin.
                @else
                    Tentukan identitas, email login, role, dan password akun pengelola portal.
                @endif
            </p>
        </div>

        @if ($isSelf)
            <div class="mt-5 flex items-start gap-2.5 rounded-lg border border-secondary-dark bg-teal-container p-3.5 text-on-teal-container" role="note">
                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px]" aria-hidden="true">info</span>
                <p class="font-body text-body-sm">Ini akun yang sedang Anda gunakan. Akun ini tidak dapat dihapus dari daftar pengguna.</p>
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('admin.users.update', ['user' => $user]) : route('admin.users.store') }}"
              class="mt-6 flex flex-col gap-5">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Nama Lengkap <span class="text-error">*</span></span>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="150" placeholder="Nama dan gelar pengguna"
                       class="{{ $inputClass }} @error('name') border-error @enderror">
                @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Email <span class="text-error">*</span></span>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" placeholder="nama@kampus.ac.id" autocomplete="off"
                       class="{{ $inputClass }} @error('email') border-error @enderror">
                @error('email') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <fieldset class="flex flex-col gap-1.5">
                <legend class="{{ $labelClass }}">Role <span class="text-error">*</span></legend>
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-outline-strong bg-surface-card p-3.5 transition-colors duration-150 hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-primary-container/40">
                        <input type="radio" name="role" value="admin" required @checked(old('role', $user->role) === 'admin') class="mt-1 h-4 w-4 shrink-0 text-primary focus:ring-primary">
                        <span class="min-w-0">
                            <span class="block font-label text-label-lg text-on-surface">Admin</span>
                            <span class="block font-body text-body-sm text-on-surface-muted">Akses penuh: seluruh konten, pengaturan situs, dan manajemen pengguna.</span>
                        </span>
                    </label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-outline-strong bg-surface-card p-3.5 transition-colors duration-150 hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-primary-container/40">
                        <input type="radio" name="role" value="editor" required @checked(old('role', $user->role) === 'editor') class="mt-1 h-4 w-4 shrink-0 text-primary focus:ring-primary">
                        <span class="min-w-0">
                            <span class="block font-label text-label-lg text-on-surface">Editor</span>
                            <span class="block font-body text-body-sm text-on-surface-muted">Mengelola jadwal tes, berita/pengumuman, program, dan fasilitas.</span>
                        </span>
                    </label>
                </div>
                @error('role') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </fieldset>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">
                    Password
                    @if ($isEdit)
                        <span class="font-body text-body-sm text-on-surface-muted">(kosongkan jika tidak ingin mengganti)</span>
                    @else
                        <span class="text-error">*</span>
                    @endif
                </span>
                <input type="password" name="password" {{ $isEdit ? '' : 'required' }} minlength="8" placeholder="{{ $isEdit ? 'Minimal 8 karakter (opsional)' : 'Minimal 8 karakter' }}" autocomplete="new-password"
                       class="{{ $inputClass }} @error('password') border-error @enderror">
                @error('password') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col-reverse gap-2 border-t border-outline pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-5 py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-6 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
                </button>
            </div>
        </form>
    </section>
@endsection
