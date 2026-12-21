@use('App\Support\Portal')

<footer class="bg-primary text-on-primary">
    <div class="mx-auto max-w-[1240px] px-4 py-10 md:px-8 md:py-16">
        <div class="grid grid-cols-1 gap-8 border-b border-primary-hover pb-8 md:grid-cols-12 md:pb-10">
            <div class="flex flex-col gap-4 md:col-span-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-surface-card text-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                    </span>
                    <span class="min-w-0">
                        <span class="block font-headline text-title-lg text-on-primary">{{ Portal::setting('site_institution', 'Unit Bahasa Perguruan Tinggi') }}</span>
                        <span class="block font-body text-body-sm text-primary-container">{{ Portal::setting('footer_description') }}</span>
                    </span>
                </div>
                <p class="max-w-prose font-body text-body-md text-primary-container">{{ Portal::setting('address') }}</p>
            </div>

            <div class="flex flex-col gap-2 md:col-span-3">
                <h2 class="mb-1 font-title text-title-md text-on-primary">Tautan Cepat</h2>
                <a href="{{ route('schedules.index') }}" class="font-body text-body-md text-primary-container transition-colors duration-150 hover:text-on-primary">Jadwal Tes &amp; Info Tarif</a>
                <a href="{{ route('programs.index') }}" class="font-body text-body-md text-primary-container transition-colors duration-150 hover:text-on-primary">Program Layanan Bahasa</a>
                <a href="{{ route('facilities.index') }}" class="font-body text-body-md text-primary-container transition-colors duration-150 hover:text-on-primary">Fasilitas &amp; Ruang CBT</a>
                <a href="{{ route('posts.index') }}" class="font-body text-body-md text-primary-container transition-colors duration-150 hover:text-on-primary">Berita &amp; Pengumuman</a>
            </div>

            <div class="flex flex-col gap-2 md:col-span-4">
                <h2 class="mb-1 font-title text-title-md text-on-primary">Jam Operasional &amp; Kontak</h2>
                <p class="font-body text-body-md text-primary-container tabular-nums">{{ Portal::setting('office_hours') }}</p>
                <p class="break-words font-body text-body-md text-primary-container">
                    Email: <a href="mailto:{{ Portal::setting('email') }}" class="hover:text-on-primary">{{ Portal::setting('email') }}</a>
                </p>
                <p class="font-body text-body-md text-primary-container tabular-nums">Telepon: {{ Portal::setting('phone') }}</p>
            </div>
        </div>

        <div class="flex flex-col gap-2 pt-6 font-body text-body-sm text-primary-container sm:flex-row sm:items-center sm:justify-between">
            <span>&copy; {{ date('Y') }} {{ Portal::setting('site_institution', 'Unit Bahasa Perguruan Tinggi') }}. Seluruh hak cipta dilindungi.</span>
            <a href="{{ route('admin.dashboard') }}" class="underline transition-colors duration-150 hover:text-on-primary">Portal Pengelola Admin</a>
        </div>
    </div>
</footer>
