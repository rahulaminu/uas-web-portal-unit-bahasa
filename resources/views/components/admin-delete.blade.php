@props(['action', 'name' => 'data ini', 'full' => false])

<div x-data="{ open: false }" {{ $attributes->merge(['class' => $full ? 'block w-full' : 'inline-block']) }}>
    <button type="button" @click="open = true"
            class="inline-flex items-center justify-center rounded-lg bg-error-container px-3 py-1.5 font-label text-label-md text-on-error-container transition-colors duration-150 hover:bg-error hover:text-on-error {{ $full ? 'w-full' : '' }}">
        Hapus
    </button>

    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Konfirmasi hapus">
        <div class="fixed inset-0 bg-black/40" @click="open = false"></div>
        <div class="relative z-10 w-full max-w-sm rounded-md border border-outline bg-surface-card p-6 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined shrink-0 text-[24px] text-error" aria-hidden="true">delete</span>
                <div class="min-w-0">
                    <h2 class="font-title text-title-lg text-on-surface">Hapus data?</h2>
                    <p class="mt-1 break-words font-body text-body-md text-on-surface-muted">
                        {{ $name }} akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" @click="open = false"
                        class="rounded-lg border border-outline-strong bg-surface-card px-4 py-2 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-subtle">
                    Batal
                </button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg bg-error px-4 py-2 font-label text-label-lg text-on-error transition-colors duration-150 hover:opacity-90">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
