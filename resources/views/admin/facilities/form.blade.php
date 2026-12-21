@extends('layouts.admin')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
    @use('App\Support\Portal')

    @php
        $isEdit = $facility->exists;
        $imageUrl = Portal::mediaUrl($facility->image);
        $inputClass = 'w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
        $labelClass = 'font-label text-label-md text-on-surface';
    @endphp

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-body text-body-sm text-on-surface-muted">
            <a href="{{ route('admin.facilities.index') }}" class="transition-colors duration-150 hover:text-primary">Fasilitas</a>
            <span aria-hidden="true">/</span>
            <span class="font-label text-on-surface">{{ $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}</span>
        </nav>
        <a href="{{ route('admin.facilities.index') }}"
           class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 font-label text-label-md text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <section class="rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
        <div class="flex flex-col gap-1 border-b border-outline pb-4">
            <h2 class="font-headline text-headline-sm text-on-surface">{{ $isEdit ? 'Edit Fasilitas Unit Bahasa' : 'Formulir Fasilitas Unit Bahasa' }}</h2>
            <p class="font-body text-body-sm text-on-surface-muted">Lengkapi informasi ruang, kapasitas, lokasi, dan foto fasilitas.</p>
        </div>

        <form method="POST"
              action="{{ $isEdit ? route('admin.facilities.update', ['facility' => $facility]) : route('admin.facilities.store') }}"
              enctype="multipart/form-data"
              class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Nama Fasilitas <span class="text-error">*</span></span>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" required maxlength="150" placeholder="Contoh: Lab Bahasa Multimedia"
                       class="{{ $inputClass }} @error('name') border-error @enderror">
                @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Slug <span class="font-body text-body-sm text-on-surface-muted">(kosongkan untuk otomatis)</span></span>
                <input type="text" name="slug" value="{{ old('slug', $facility->slug) }}" maxlength="180" placeholder="lab-bahasa-multimedia"
                       class="{{ $inputClass }} @error('slug') border-error @enderror">
                @error('slug') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Lokasi <span class="font-body text-body-sm text-on-surface-muted">(opsional)</span></span>
                <input type="text" name="location" value="{{ old('location', $facility->location) }}" maxlength="150" placeholder="Contoh: Gedung Bahasa Lt. 2"
                       class="{{ $inputClass }} @error('location') border-error @enderror">
                @error('location') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Kapasitas <span class="font-body text-body-sm text-on-surface-muted">(kursi, opsional)</span></span>
                <input type="number" name="capacity" value="{{ old('capacity', $facility->capacity) }}" min="0" step="1" placeholder="Contoh: 40"
                       class="{{ $inputClass }} tabular-nums @error('capacity') border-error @enderror">
                @error('capacity') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col justify-end gap-1.5">
                <span class="{{ $labelClass }}">Visibilitas Portal</span>
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center justify-between gap-3 rounded-lg border border-outline bg-surface px-3.5 py-2.5">
                    <span class="font-body text-body-md text-on-surface">Aktifkan fasilitas di portal publik</span>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility->is_active ?? true))
                           class="h-4 w-4 shrink-0 rounded border-outline-strong text-primary focus:ring-primary">
                </label>
                @error('is_active') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </div>

            <div x-data="{ fileName: '', preview: null }" class="flex flex-col gap-2 md:col-span-2">
                <span class="{{ $labelClass }}">Foto Fasilitas <span class="font-body text-body-sm text-on-surface-muted">(opsional, JPG/PNG/WebP maks. 2 MB)</span></span>
                <div class="flex flex-col gap-3 rounded-md border border-dashed border-outline-strong bg-surface p-4 sm:flex-row sm:items-center">
                    <template x-if="preview">
                        <img :src="preview" alt="Pratinjau gambar baru" class="h-20 w-32 rounded-lg border border-outline object-cover">
                    </template>
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="Foto saat ini" class="h-20 w-32 rounded-lg border border-outline object-cover" x-show="!preview">
                    @endif
                    <div class="min-w-0 flex-1">
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                               @change="const f = $event.target.files[0]; fileName = f ? f.name : ''; preview = f ? URL.createObjectURL(f) : null"
                               class="block w-full min-w-0 text-body-sm text-on-surface-muted file:mr-3 file:rounded-lg file:border-0 file:bg-primary-container file:px-4 file:py-2 file:font-label file:text-label-md file:text-primary hover:file:bg-primary-container">
                        <p class="mt-1 break-words font-body text-body-sm text-on-surface-muted" x-text="fileName || 'Belum ada berkas baru dipilih.'">Belum ada berkas baru dipilih.</p>
                    </div>
                </div>
                @error('image') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </div>

            <label class="flex flex-col gap-1.5 md:col-span-2">
                <span class="{{ $labelClass }}">Deskripsi Fasilitas <span class="text-error">*</span></span>
                <textarea name="description" rows="5" required placeholder="Jelaskan fungsi dan kegunaan fasilitas..."
                          class="{{ $inputClass }} @error('description') border-error @enderror">{{ old('description', $facility->description) }}</textarea>
                @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col-reverse gap-2 border-t border-outline pt-5 sm:flex-row sm:justify-end md:col-span-2">
                <a href="{{ route('admin.facilities.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-5 py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-6 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
                </button>
            </div>
        </form>
    </section>
@endsection
