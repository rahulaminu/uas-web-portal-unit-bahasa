@extends('layouts.admin')

@section('title', 'Pengaturan Situs')

@section('content')
    @use('App\Support\Portal')

    @php
        $groups = [
            'Identitas Portal' => [
                'site_name' => ['label' => 'Nama Unit', 'type' => 'text', 'hint' => 'Tampil di header, footer, dan judul halaman.'],
                'site_tagline' => ['label' => 'Tagline', 'type' => 'text', 'hint' => 'Frasa singkat pendamping nama unit.'],
                'site_institution' => ['label' => 'Nama Perguruan Tinggi', 'type' => 'text', 'hint' => 'Institusi induk Unit Bahasa.'],
                'site_description' => ['label' => 'Deskripsi Singkat', 'type' => 'textarea', 'rows' => 3, 'hint' => 'Deskripsi umum portal untuk metadata dan footer.'],
                'footer_description' => ['label' => 'Deskripsi Footer', 'type' => 'textarea', 'rows' => 3, 'hint' => 'Paragraf singkat pada footer portal publik.'],
                'address' => ['label' => 'Alamat Kantor', 'type' => 'textarea', 'rows' => 2, 'hint' => 'Alamat fisik Unit Bahasa.'],
                'phone' => ['label' => 'Telepon', 'type' => 'text', 'hint' => 'Nomor telepon/WhatsApp layanan.'],
                'email' => ['label' => 'Email', 'type' => 'email', 'hint' => 'Email resmi yang tampil di portal.'],
                'office_hours' => ['label' => 'Jam Layanan', 'type' => 'text', 'hint' => 'Contoh: Senin–Jumat, 08.00–15.30 WIB.'],
            ],
            'Hero Beranda' => [
                'hero_badge' => ['label' => 'Label Kecil Hero', 'type' => 'text', 'hint' => 'Teks kecil di atas judul utama hero.'],
                'hero_title' => ['label' => 'Judul Hero', 'type' => 'textarea', 'rows' => 2, 'hint' => 'Judul besar beranda.'],
                'hero_subtitle' => ['label' => 'Subjudul Hero', 'type' => 'textarea', 'rows' => 3, 'hint' => 'Penjelasan pendukung di bawah judul hero.'],
            ],
            'Sambutan Kepala Unit' => [
                'head_name' => ['label' => 'Nama Kepala Unit', 'type' => 'text', 'hint' => 'Nama lengkap dan gelar.'],
                'head_title' => ['label' => 'Jabatan', 'type' => 'text', 'hint' => 'Jabatan resmi di Unit Bahasa.'],
                'head_greeting' => ['label' => 'Sambutan Singkat', 'type' => 'textarea', 'rows' => 3, 'hint' => 'Ringkasan sambutan untuk beranda.'],
                'head_greeting_full' => ['label' => 'Sambutan Lengkap', 'type' => 'textarea', 'rows' => 6, 'hint' => 'Sambutan utuh untuk halaman profil.'],
            ],
            'Profil, Visi & Misi' => [
                'about' => ['label' => 'Tentang Unit', 'type' => 'textarea', 'rows' => 5, 'hint' => 'Deskripsi profil lengkap Unit Bahasa.'],
                'vision' => ['label' => 'Visi', 'type' => 'textarea', 'rows' => 3, 'hint' => 'Pernyataan visi unit.'],
                'mission' => ['label' => 'Misi', 'type' => 'textarea', 'rows' => 5, 'hint' => 'Satu butir misi per baris.'],
                'service_support' => ['label' => 'Layanan Pendukung', 'type' => 'textarea', 'rows' => 4, 'hint' => 'Satu poin layanan per baris.'],
            ],
            'Informasi Tarif & Pembayaran' => [
                'payment_terms' => ['label' => 'Ketentuan Pembayaran', 'type' => 'textarea', 'rows' => 4, 'hint' => 'Ketentuan umum pembayaran tes bahasa.'],
                'internal_fee_note' => ['label' => 'Catatan Tarif Internal', 'type' => 'textarea', 'rows' => 2, 'hint' => 'Keterangan tambahan untuk mahasiswa/dosen internal.'],
                'external_fee_note' => ['label' => 'Catatan Tarif Eksternal', 'type' => 'textarea', 'rows' => 2, 'hint' => 'Keterangan tambahan untuk peserta umum.'],
            ],
        ];
        $imageFields = [
            'hero_image' => ['label' => 'Gambar Hero Beranda', 'hint' => 'Rasio lanskap, JPG/PNG/WebP maks. 2 MB.'],
            'head_photo' => ['label' => 'Foto Kepala Unit', 'hint' => 'Rasio potret/rasio 3:4, JPG/PNG/WebP maks. 2 MB.'],
        ];
        $inputClass = 'w-full rounded-lg border border-outline-strong bg-surface-card px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
        $labelClass = 'font-label text-label-md text-on-surface';
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="flex flex-col gap-5">
        @csrf
        @method('PUT')

        <section class="rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
            <div class="flex flex-col gap-1 border-b border-outline pb-4">
                <h2 class="font-headline text-headline-sm text-on-surface">Pengaturan Konten Portal</h2>
                <p class="font-body text-body-sm text-on-surface-muted">Perubahan di sini langsung memengaruhi teks, sambutan, visi-misi, tarif, dan gambar di portal publik setelah disimpan.</p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
                @foreach ($imageFields as $field => $meta)
                    @php
                        $current = Portal::mediaUrl($settings[$field] ?? null);
                    @endphp
                    <div x-data="{ fileName: '', preview: null }" class="flex flex-col gap-2">
                        <span class="{{ $labelClass }}">{{ $meta['label'] }} <span class="font-body text-body-sm text-on-surface-muted">({{ $meta['hint'] }})</span></span>
                        <div class="flex flex-col gap-3 rounded-md border border-dashed border-outline-strong bg-surface p-4 sm:flex-row sm:items-center">
                            <template x-if="preview">
                                <img :src="preview" alt="Pratinjau gambar baru" class="h-20 w-32 rounded-lg border border-outline object-cover">
                            </template>
                            @if ($current)
                                <img src="{{ $current }}" alt="Gambar saat ini" class="h-20 w-32 rounded-lg border border-outline object-cover" x-show="!preview">
                            @endif
                            <div class="min-w-0 flex-1">
                                <input type="file" name="{{ $field }}" accept="image/jpeg,image/png,image/webp"
                                       @change="const f = $event.target.files[0]; fileName = f ? f.name : ''; preview = f ? URL.createObjectURL(f) : null"
                                       class="block w-full min-w-0 text-body-sm text-on-surface-muted file:mr-3 file:rounded-lg file:border-0 file:bg-primary-container file:px-4 file:py-2 file:font-label file:text-label-md file:text-primary hover:file:bg-primary-container">
                                <p class="mt-1 break-words font-body text-body-sm text-on-surface-muted" x-text="fileName || 'Belum ada berkas baru dipilih.'">Belum ada berkas baru dipilih.</p>
                            </div>
                        </div>
                        @error($field) <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                    </div>
                @endforeach
            </div>
        </section>

        @foreach ($groups as $groupTitle => $fields)
            <section class="rounded-md border border-outline bg-surface-card p-5 shadow-sm md:p-8">
                <div class="border-b border-outline pb-4">
                    <h2 class="font-headline text-headline-sm text-on-surface">{{ $groupTitle }}</h2>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
                    @foreach ($fields as $field => $meta)
                        @php
                            $value = old($field, $settings[$field] ?? '');
                            $isWide = $meta['type'] === 'textarea' && ($meta['rows'] ?? 2) >= 4;
                        @endphp
                        <label class="flex flex-col gap-1.5 {{ $isWide ? 'md:col-span-2' : '' }}">
                            <span class="{{ $labelClass }}">{{ $meta['label'] }} <span class="font-body text-body-sm text-on-surface-muted">({{ $meta['hint'] }})</span></span>
                            @if ($meta['type'] === 'textarea')
                                <textarea name="{{ $field }}" rows="{{ $meta['rows'] ?? 3 }}" placeholder="{{ $meta['label'] }}"
                                          class="{{ $inputClass }} @error($field) border-error @enderror">{{ $value }}</textarea>
                            @else
                                <input type="{{ $meta['type'] }}" name="{{ $field }}" value="{{ $value }}" placeholder="{{ $meta['label'] }}"
                                       class="{{ $inputClass }} @error($field) border-error @enderror">
                            @endif
                            @error($field) <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                        </label>
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="sticky bottom-4 z-10 flex flex-col-reverse gap-2 rounded-md border border-outline bg-surface-card p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between md:px-6">
            <p class="font-body text-body-sm text-on-surface-muted">Pastikan teks dan gambar sudah sesuai sebelum menyimpan.</p>
            <div class="flex flex-col-reverse gap-2 sm:flex-row">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-5 py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-6 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </div>
    </form>
@endsection
