@extends('layouts.admin')

@section('title', $test->exists ? 'Edit Jadwal Tes & Tarif' : 'Tambah Jadwal Tes & Tarif')

@section('content')
    @use('App\Support\Portal')

    @php
        $isEdit = $test->exists;
        $scheduleDate = old('schedule_date', $test->schedule_date ? \Illuminate\Support\Carbon::parse($test->schedule_date)->format('Y-m-d') : '');
        $startTime = old('start_time', substr((string) $test->start_time, 0, 5));
        $endTime = old('end_time', substr((string) $test->end_time, 0, 5));
        $selectedType = old('test_type', $test->test_type ?: 'TOEFL Prediction');
        $typeOptions = collect($testTypes);
        if ($selectedType && ! $typeOptions->contains($selectedType)) {
            $typeOptions->push($selectedType);
        }
        $thumbUrl = Portal::mediaUrl($test->thumbnail);
        $inputClass = 'w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
        $labelClass = 'font-label text-label-md text-on-surface';
    @endphp

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-body text-body-sm text-on-surface-muted">
            <a href="{{ route('admin.schedules.index') }}" class="transition-colors duration-150 hover:text-primary">Jadwal Tes &amp; Tarif</a>
            <span aria-hidden="true">/</span>
            <span class="font-label text-on-surface">{{ $isEdit ? 'Edit Jadwal Tes' : 'Tambah Jadwal Tes' }}</span>
        </nav>
        <a href="{{ route('admin.schedules.index') }}"
           class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2 font-label text-label-md text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <section class="rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
        <div class="flex flex-col gap-1 border-b border-outline pb-4">
            <h2 class="font-headline text-headline-sm text-on-surface">{{ $isEdit ? 'Edit Jadwal Tes Bahasa & Tarif' : 'Formulir Jadwal Tes Bahasa & Tarif' }}</h2>
            <p class="font-body text-body-sm text-on-surface-muted">Lengkapi detail pelaksanaan tes, kuota peserta, tarif internal/eksternal, dan publikasi.</p>
        </div>

        <form method="POST"
              action="{{ $isEdit ? route('admin.schedules.update', ['languageTest' => $test]) : route('admin.schedules.store') }}"
              enctype="multipart/form-data"
              class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Nama Jadwal Tes <span class="text-error">*</span></span>
                <input type="text" name="title" value="{{ old('title', $test->title) }}" required maxlength="150" placeholder="Contoh: TOEFL Prediction Gelombang II"
                       class="{{ $inputClass }} @error('title') border-error @enderror">
                @error('title') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Slug <span class="font-body text-body-sm text-on-surface-muted">(kosongkan untuk otomatis)</span></span>
                <input type="text" name="slug" value="{{ old('slug', $test->slug) }}" maxlength="160" placeholder="toefl-prediction-gelombang-ii"
                       class="{{ $inputClass }} @error('slug') border-error @enderror">
                @error('slug') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Jenis Tes <span class="text-error">*</span></span>
                <select name="test_type" required class="{{ $inputClass }} @error('test_type') border-error @enderror">
                    @foreach ($typeOptions as $type)
                        <option value="{{ $type }}" @selected($selectedType === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                @error('test_type') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Tanggal Pelaksanaan <span class="text-error">*</span></span>
                <input type="date" name="schedule_date" value="{{ $scheduleDate }}" required
                       class="{{ $inputClass }} tabular-nums @error('schedule_date') border-error @enderror">
                @error('schedule_date') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Jam Mulai &amp; Jam Selesai (WIB) <span class="text-error">*</span></span>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1">
                        <span class="font-body text-body-sm text-on-surface-muted">Jam Mulai</span>
                        <input type="time" name="start_time" value="{{ $startTime }}" required
                               class="{{ $inputClass }} tabular-nums @error('start_time') border-error @enderror">
                        @error('start_time') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-body text-body-sm text-on-surface-muted">Jam Selesai</span>
                        <input type="time" name="end_time" value="{{ $endTime }}" required
                               class="{{ $inputClass }} tabular-nums @error('end_time') border-error @enderror">
                        @error('end_time') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                    </label>
                </div>
            </div>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Mode Pelaksanaan <span class="text-error">*</span></span>
                <select name="mode" required class="{{ $inputClass }} @error('mode') border-error @enderror">
                    <option value="offline" @selected(old('mode', $test->mode) === 'offline')>Offline (Tatap Muka)</option>
                    <option value="online" @selected(old('mode', $test->mode) === 'online')>Online (Daring)</option>
                    <option value="hybrid" @selected(old('mode', $test->mode) === 'hybrid')>Hybrid</option>
                </select>
                @error('mode') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Lokasi / Ruangan <span class="text-error">*</span></span>
                <input type="text" name="location" value="{{ old('location', $test->location) }}" required maxlength="150" placeholder="Contoh: Ruang CBT Lt. 2 / Zoom Meeting"
                       class="{{ $inputClass }} @error('location') border-error @enderror">
                @error('location') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Kuota Peserta <span class="text-error">*</span></span>
                <input type="number" name="quota" value="{{ old('quota', $test->quota) }}" required min="1" step="1"
                       class="{{ $inputClass }} tabular-nums @error('quota') border-error @enderror">
                @error('quota') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Peserta Terdaftar</span>
                <input type="number" name="registered_count" value="{{ old('registered_count', $test->registered_count ?? 0) }}" min="0" step="1"
                       class="{{ $inputClass }} tabular-nums @error('registered_count') border-error @enderror">
                @error('registered_count') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Tarif Internal — Mahasiswa/Dosen (Rp) <span class="text-error">*</span></span>
                <input type="number" name="fee_internal" value="{{ old('fee_internal', $test->fee_internal) }}" required min="0" step="1"
                       class="{{ $inputClass }} tabular-nums @error('fee_internal') border-error @enderror">
                @error('fee_internal') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Tarif Eksternal — Umum (Rp) <span class="text-error">*</span></span>
                <input type="number" name="fee_external" value="{{ old('fee_external', $test->fee_external) }}" required min="0" step="1"
                       class="{{ $inputClass }} tabular-nums @error('fee_external') border-error @enderror">
                @error('fee_external') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Status Pendaftaran <span class="text-error">*</span></span>
                <select name="status" required class="{{ $inputClass }} @error('status') border-error @enderror">
                    <option value="open" @selected(old('status', $test->status) === 'open')>Buka</option>
                    <option value="full" @selected(old('status', $test->status) === 'full')>Penuh</option>
                    <option value="closed" @selected(old('status', $test->status) === 'closed')>Ditutup</option>
                </select>
                @error('status') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Tautan Pendaftaran <span class="font-body text-body-sm text-on-surface-muted">(opsional)</span></span>
                <input type="url" name="registration_link" value="{{ old('registration_link', $test->registration_link) }}" maxlength="255" placeholder="https://..."
                       class="{{ $inputClass }} @error('registration_link') border-error @enderror">
                @error('registration_link') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col justify-end gap-1.5">
                <span class="{{ $labelClass }}">Visibilitas Portal</span>
                <input type="hidden" name="is_published" value="0">
                <label class="flex items-center justify-between gap-3 rounded-lg border border-outline bg-surface px-3.5 py-2.5">
                    <span class="font-body text-body-md text-on-surface">Publikasikan jadwal di portal publik</span>
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $test->is_published ?? true))
                           class="h-4 w-4 shrink-0 rounded border-outline-strong text-primary focus:ring-primary">
                </label>
                @error('is_published') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </div>

            <div x-data="{ fileName: '', preview: null }" class="flex flex-col gap-2 md:col-span-2">
                <span class="{{ $labelClass }}">Thumbnail / Poster Tes <span class="font-body text-body-sm text-on-surface-muted">(opsional, JPG/PNG/WebP maks. 2 MB)</span></span>
                <div class="flex flex-col gap-3 rounded-md border border-dashed border-outline-strong bg-surface p-4 sm:flex-row sm:items-center">
                    <template x-if="preview">
                        <img :src="preview" alt="Pratinjau gambar baru" class="h-20 w-32 rounded-lg border border-outline object-cover">
                    </template>
                    @if ($thumbUrl)
                        <img src="{{ $thumbUrl }}" alt="Thumbnail saat ini" class="h-20 w-32 rounded-lg border border-outline object-cover" x-show="!preview">
                    @endif
                    <div class="min-w-0 flex-1">
                        <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                               @change="const f = $event.target.files[0]; fileName = f ? f.name : ''; preview = f ? URL.createObjectURL(f) : null"
                               class="block w-full min-w-0 text-body-sm text-on-surface-muted file:mr-3 file:rounded-lg file:border-0 file:bg-primary-container file:px-4 file:py-2 file:font-label file:text-label-md file:text-primary hover:file:bg-primary-container">
                        <p class="mt-1 break-words font-body text-body-sm text-on-surface-muted" x-text="fileName || 'Belum ada berkas baru dipilih.'">Belum ada berkas baru dipilih.</p>
                    </div>
                </div>
                @error('thumbnail') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </div>

            <label class="flex flex-col gap-1.5 md:col-span-2">
                <span class="{{ $labelClass }}">Syarat Peserta <span class="font-body text-body-sm text-on-surface-muted">(satu syarat per baris)</span></span>
                <textarea name="requirements" rows="4" placeholder="1. Membawa KTM/KTP asli..."
                          class="{{ $inputClass }} @error('requirements') border-error @enderror">{{ old('requirements', $test->requirements) }}</textarea>
                @error('requirements') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1.5 md:col-span-2">
                <span class="{{ $labelClass }}">Deskripsi Lengkap <span class="text-error">*</span></span>
                <textarea name="description" rows="5" required placeholder="Jelaskan pelaksanaan tes dan informasi pembayaran..."
                          class="{{ $inputClass }} @error('description') border-error @enderror">{{ old('description', $test->description) }}</textarea>
                @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="flex flex-col-reverse gap-2 border-t border-outline pt-5 sm:flex-row sm:justify-end md:col-span-2">
                <a href="{{ route('admin.schedules.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-5 py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-6 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal Tes' }}</span>
                </button>
            </div>
        </form>
    </section>
@endsection
