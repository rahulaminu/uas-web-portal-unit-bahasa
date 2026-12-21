@if (session('status'))
    <div role="status" class="flex items-start gap-3 rounded-md border border-secondary-dark bg-teal-container p-4 text-on-teal-container">
        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px]" aria-hidden="true">check_circle</span>
        <p class="min-w-0 break-words font-body text-body-md">{{ session('status') }}</p>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="flex items-start gap-3 rounded-md border border-error bg-error-container p-4 text-on-error-container">
        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px]" aria-hidden="true">error</span>
        <p class="min-w-0 break-words font-body text-body-md">{{ session('error') }}</p>
    </div>
@endif
