@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    @php
        $q = $filters['q'];
        $role = $filters['role'];
        $currentUserId = auth()->id();
    @endphp

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="flex flex-col gap-1 rounded-md border border-outline bg-surface-card p-4 shadow-sm">
            <span class="font-label text-label-md text-on-surface-muted">Total Pengguna</span>
            <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['total'] }}</span>
        </div>
        <div class="flex flex-col gap-1 rounded-md border border-outline bg-surface-card p-4 shadow-sm">
            <span class="font-label text-label-md text-on-surface-muted">Admin</span>
            <span class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['admin'] }}</span>
        </div>
        <div class="flex flex-col gap-1 rounded-md border border-outline bg-surface-card p-4 shadow-sm">
            <span class="font-label text-label-md text-on-surface-muted">Editor</span>
            <span class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['editor'] }}</span>
        </div>
    </section>

    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 rounded-md border border-outline bg-surface-card p-4 shadow-sm md:flex-row md:flex-wrap md:items-end">
        <label class="flex min-w-0 flex-1 flex-col gap-1.5 md:min-w-[220px]">
            <span class="font-label text-label-md text-on-surface">Cari Pengguna</span>
            <span class="relative flex min-w-0 items-center">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-on-surface-muted" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email..."
                       class="w-full rounded-lg border border-outline-strong bg-surface-card py-2.5 pl-10 pr-3.5 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
            </span>
        </label>

        <label class="flex flex-col gap-1.5 md:w-44">
            <span class="font-label text-label-md text-on-surface">Role</span>
            <select name="role" class="w-full rounded-lg border border-outline-strong bg-surface-card px-3 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">Semua Role</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="editor" @selected($role === 'editor')>Editor</option>
            </select>
        </label>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_list</span>
                <span>Filter</span>
            </button>
            @if ($q !== '' || $role !== '')
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-4 py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                    Reset
                </a>
            @endif
        </div>

        <a href="{{ route('admin.users.create') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover md:ml-auto md:w-auto">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person_add</span>
            <span>Tambah Pengguna</span>
        </a>
    </form>

    <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
        @if ($users->total() > 0)
            {{ $users->total() }} pengguna ditemukan
        @else
            Tidak ada pengguna yang sesuai
        @endif
    </p>

    @if ($users->isNotEmpty())
        <div class="hidden overflow-hidden rounded-md border border-outline bg-surface-card shadow-sm lg:block">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline bg-surface">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Nama &amp; Email</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Role</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-muted">Terdaftar</th>
                            <th scope="col" class="px-4 py-3 text-right font-label text-label-md text-on-surface-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @foreach ($users as $user)
                            @php
                                $isSelf = $user->id === $currentUserId;
                            @endphp
                            <tr class="hover:bg-surface">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <span class="break-words font-title text-title-md text-on-surface">{{ $user->name }}</span>
                                        @if ($isSelf)
                                            <span class="shrink-0 rounded-full bg-primary-container px-2 py-0.5 font-label text-label-sm text-on-primary-container">Anda</span>
                                        @endif
                                    </div>
                                    <div class="break-all font-body text-body-sm text-on-surface-muted">{{ $user->email }}</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="rounded-full px-2.5 py-0.5 font-label text-label-md {{ $user->role === 'admin' ? 'bg-primary-container text-on-primary-container' : 'bg-surface-subtle text-on-surface-muted' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-body text-body-md text-on-surface-muted tabular-nums">
                                    {{ $user->created_at ? \App\Support\Portal::dateShort($user->created_at) : '-' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.users.edit', ['user' => $user]) }}"
                                           class="inline-flex items-center rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                                            Edit
                                        </a>
                                        @if ($isSelf)
                                            <span class="inline-flex cursor-not-allowed items-center rounded-lg border border-outline bg-surface px-3 py-1.5 font-label text-label-md text-on-surface-muted" title="Akun yang sedang dipakai tidak dapat dihapus">Akun Anda</span>
                                        @else
                                            <x-admin-delete :action="route('admin.users.destroy', ['user' => $user])" :name="$user->name" />
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:hidden">
            @foreach ($users as $user)
                @php
                    $isSelf = $user->id === $currentUserId;
                @endphp
                <article class="flex flex-col gap-3 rounded-md border border-outline bg-surface-card p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="break-words font-title text-title-md text-on-surface">{{ $user->name }}</h2>
                            <p class="break-all font-body text-body-sm text-on-surface-muted">{{ $user->email }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $user->role === 'admin' ? 'bg-primary-container text-on-primary-container' : 'bg-surface-subtle text-on-surface-muted' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                    <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
                        Terdaftar: {{ $user->created_at ? \App\Support\Portal::dateShort($user->created_at) : '-' }}
                        @if ($isSelf) &bull; Akun Anda @endif
                    </p>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.users.edit', ['user' => $user]) }}"
                           class="inline-flex w-full items-center justify-center rounded-lg border border-outline-strong bg-surface-card px-3 py-1.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                            Edit
                        </a>
                        @if ($isSelf)
                            <span class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-lg border border-outline bg-surface px-3 py-1.5 font-label text-label-md text-on-surface-muted">Akun Anda</span>
                        @else
                            <x-admin-delete :action="route('admin.users.destroy', ['user' => $user])" :name="$user->name" :full="true" />
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-1">
            {{ $users->links('partials.pagination', ['label' => 'pengguna']) }}
        </div>
    @else
        <div class="flex flex-col items-center gap-3 rounded-md border border-dashed border-outline-strong bg-surface-card px-6 py-12 text-center">
            <span class="material-symbols-outlined text-[40px] text-on-surface-muted" aria-hidden="true">group_off</span>
            <h2 class="font-title text-title-lg text-on-surface">Pengguna tidak ditemukan</h2>
            <p class="max-w-md font-body text-body-md text-on-surface-muted">Ubah filter pencarian atau tambahkan akun pengguna baru.</p>
            <a href="{{ route('admin.users.create') }}" class="mt-1 inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    @endif
@endsection
