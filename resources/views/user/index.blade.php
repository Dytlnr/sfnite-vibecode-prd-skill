@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div><div class="absolute -bottom-20 right-32 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between"><div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-100">Akses & Keamanan</span><h1 class="mt-3 text-2xl font-bold sm:text-3xl">Manajemen User</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-blue-100/80">Kelola akun pengguna dan tentukan hak akses sesuai tanggung jawab setiap tim.</p></div><a href="{{ route('user.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-md transition hover:-translate-y-0.5 hover:bg-blue-50"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6M22 11h-6"/></svg> Tambah User</a></div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Akun', 'value' => $ringkasan['total'], 'class' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300'],
            ['label' => 'Administrator', 'value' => $ringkasan['admin'], 'class' => 'bg-violet-50 text-violet-600 dark:bg-violet-900/30 dark:text-violet-300'],
            ['label' => 'Kasir', 'value' => $ringkasan['kasir'], 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300'],
        ] as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-gray-700 dark:bg-gray-800"><div class="flex items-center justify-between"><div><p class="text-xs font-medium text-gray-500 sm:text-sm dark:text-gray-400">{{ $item['label'] }}</p><p class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl dark:text-white">{{ number_format($item['value'], 0, ',', '.') }}</p></div><span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $item['class'] }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8"/></svg></span></div></article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-700">
            <div><h2 class="text-lg font-bold text-gray-900 dark:text-white">Daftar Pengguna</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Akun yang memiliki akses ke dalam sistem.</p></div>
            <form action="{{ route('user.index') }}" method="GET" class="flex w-full gap-2 sm:w-auto"><div class="relative flex-1 sm:w-72"><svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg><input type="search" name="cari" value="{{ $pencarian }}" placeholder="Cari nama, email, atau role..." class="w-full rounded-lg border-gray-300 py-2.5 pl-10 pr-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div><button type="submit" class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 dark:bg-indigo-600">Cari</button>@if($pencarian !== '')<a href="{{ route('user.index') }}" class="inline-flex items-center rounded-lg border border-gray-200 px-3 text-sm font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Reset</a>@endif</form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/40 dark:text-gray-400"><tr><th class="px-6 py-3.5">Pengguna</th><th class="px-6 py-3.5">Email</th><th class="px-6 py-3.5 text-center">Hak Akses</th><th class="px-6 py-3.5">Dibuat</th><th class="px-6 py-3.5 text-right">Aksi</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($users as $user)
                        @php
                            $isCurrentUser = auth()->id() === $user->id;
                            $roleClass = match($user->role) {
                                'admin' => 'bg-violet-50 text-violet-700 dark:bg-violet-900/25 dark:text-violet-300',
                                'kasir' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/25 dark:text-emerald-300',
                                default => 'bg-blue-50 text-blue-700 dark:bg-blue-900/25 dark:text-blue-300',
                            };
                        @endphp
                        <tr class="text-gray-600 transition hover:bg-indigo-50/30 dark:text-gray-300 dark:hover:bg-gray-700/30">
                            <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 font-bold uppercase text-white shadow-sm">{{ mb_substr($user->name, 0, 1) }}</span><div><div class="flex items-center gap-2"><p class="font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>@if($isCurrentUser)<span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">Anda</span>@endif</div><p class="mt-0.5 text-xs text-gray-400">ID #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p></div></div></td>
                            <td class="whitespace-nowrap px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-center"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold capitalize {{ $roleClass }}">{{ $user->role }}</span></td>
                            <td class="whitespace-nowrap px-6 py-4">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right"><div class="flex items-center justify-end gap-1"><a href="{{ route('user.edit', $user) }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-bold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>Edit</a>@if(!$isCurrentUser)<form action="{{ route('user.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }}?')">@csrf @method('DELETE')<button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20" title="Hapus user"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg></button></form>@else<span class="px-2 text-xs text-gray-400" title="Akun yang sedang digunakan tidak dapat dihapus">Aktif</span>@endif</div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-14 text-center"><svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8"/></svg><p class="mt-4 font-semibold text-gray-700 dark:text-gray-200">User tidak ditemukan</p><p class="mt-1 text-sm text-gray-400">Coba gunakan kata pencarian yang berbeda.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())<div class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">{{ $users->links() }}</div>@endif
    </section>
</div>
@endsection
