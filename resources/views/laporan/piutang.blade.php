@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-rose-700 via-red-700 to-orange-700 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-32 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-rose-100">Kontrol Tagihan</span><h1 class="mt-3 text-2xl font-bold sm:text-3xl">Laporan Piutang</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-rose-100/80">Pantau tagihan yang belum lunas dan prioritaskan pembayaran yang sudah melewati tanggal selesai.</p></div>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Piutang', 'value' => 'Rp'.number_format($ringkasan['total_piutang'], 0, ',', '.'), 'class' => 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-300'],
            ['label' => 'Jumlah Tagihan', 'value' => number_format($ringkasan['jumlah_tagihan'], 0, ',', '.'), 'class' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300'],
            ['label' => 'Lewat Tenggat', 'value' => number_format($ringkasan['jatuh_tempo'], 0, ',', '.'), 'class' => 'bg-orange-50 text-orange-600 dark:bg-orange-900/30 dark:text-orange-300'],
            ['label' => 'Pelanggan', 'value' => number_format($ringkasan['pelanggan'], 0, ',', '.'), 'class' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300'],
        ] as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-gray-700 dark:bg-gray-800"><div class="flex items-center justify-between gap-3"><div class="min-w-0"><p class="text-xs font-medium text-gray-500 sm:text-sm dark:text-gray-400">{{ $item['label'] }}</p><p class="mt-2 truncate text-xl font-bold text-gray-900 sm:text-2xl dark:text-white" title="{{ $item['value'] }}">{{ $item['value'] }}</p></div><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $item['class'] }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span></div></article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-700">
            <div><h2 class="text-lg font-bold text-gray-900 dark:text-white">Daftar Tagihan Aktif</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Sisa tagihan diperbarui setiap kali pembayaran dicatat.</p></div>
            <form action="{{ route('laporan.piutang') }}" method="GET" class="flex w-full gap-2 sm:w-auto">
                <div class="relative flex-1 sm:w-72"><svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg><input type="search" name="cari" value="{{ $pencarian }}" placeholder="Cari pelanggan / kode order..." class="w-full rounded-lg border-gray-300 py-2.5 pl-10 pr-3 text-sm focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 dark:bg-red-700">Cari</button>
                @if($pencarian !== '')<a href="{{ route('laporan.piutang') }}" class="inline-flex items-center rounded-lg border border-gray-200 px-3 text-sm font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Reset</a>@endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/40 dark:text-gray-400"><tr><th class="px-6 py-3.5">Order</th><th class="px-6 py-3.5">Pelanggan</th><th class="px-6 py-3.5">Tanggal Order</th><th class="px-6 py-3.5">Tenggat</th><th class="px-6 py-3.5 text-right">Sisa Tagihan</th><th class="px-6 py-3.5 text-center">Status</th><th class="px-6 py-3.5 text-right">Aksi</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($data as $order)
                        @php
                            $lewatTenggat = $order->tanggal_selesai && \Carbon\Carbon::parse($order->tanggal_selesai)->lt(today());
                            $statusPiutang = $order->status_bayar === 'piutang';
                        @endphp
                        <tr class="text-gray-600 transition hover:bg-red-50/30 dark:text-gray-300 dark:hover:bg-gray-700/30">
                            <td class="whitespace-nowrap px-6 py-4"><a href="{{ route('kasir.data', ['search' => $order->kode_order]) }}" class="group inline-flex items-center gap-1.5 font-mono text-xs font-bold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300"><span>{{ $order->kode_order }}</span><svg class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7M7 7h10v10"/></svg></a></td>
                            <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white"><a href="{{ route('kasir.data', ['search' => $order->kode_order]) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">{{ $order->nama_pelanggan }}</a></td>
                            <td class="whitespace-nowrap px-6 py-4">{{ \Carbon\Carbon::parse($order->tanggal)->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-6 py-4"><span class="{{ $lewatTenggat ? 'font-semibold text-red-600 dark:text-red-400' : '' }}">{{ $order->tanggal_selesai ? \Carbon\Carbon::parse($order->tanggal_selesai)->format('d/m/Y') : '-' }}</span>@if($lewatTenggat)<p class="mt-1 text-xs text-red-500">Lewat tenggat</p>@endif</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-base font-bold text-red-600 dark:text-red-400">Rp{{ number_format($order->sisa_piutang, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $statusPiutang ? 'bg-orange-50 text-orange-700 dark:bg-orange-900/25 dark:text-orange-300' : 'bg-red-50 text-red-700 dark:bg-red-900/25 dark:text-red-300' }}">{{ $statusPiutang ? 'Pembayaran Sebagian' : 'Belum Dibayar' }}</span></td>
                            <td class="whitespace-nowrap px-6 py-4 text-right"><button type="button" data-payment-url="{{ route('kasir.bayar', $order->id) }}" data-kode="{{ $order->kode_order }}" data-pelanggan="{{ $order->nama_pelanggan }}" data-sisa="{{ $order->sisa_piutang }}" onclick="openPiutangPayment(this)" class="inline-flex items-center rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-900/25 dark:text-emerald-300">Bayar / Lunasi</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-14 text-center"><svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg><p class="mt-4 font-semibold text-gray-700 dark:text-gray-200">Tidak ada tagihan piutang</p><p class="mt-1 text-sm text-gray-400">Semua order sudah lunas atau pencarian tidak ditemukan.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($data->hasPages())<div class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">{{ $data->links() }}</div>@endif
    </section>
</div>

<div id="piutangPaymentModal" class="fixed inset-0 z-[1000] hidden items-center justify-center overflow-y-auto p-4" style="background: rgba(15, 23, 42, .62); backdrop-filter: blur(9px); -webkit-backdrop-filter: blur(9px);">
    <div class="my-auto w-full overflow-hidden border bg-white dark:border-gray-700 dark:bg-gray-900" style="max-width: 760px; border-radius: 24px; border-color: rgba(255,255,255,.7); box-shadow: 0 28px 80px rgba(15,23,42,.3);">
        <div class="px-6 py-6 text-white sm:px-8" style="background-color: #047857;">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-4"><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/10"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7.5A2.5 2.5 0 0 1 5.5 5H20v14H5.5A2.5 2.5 0 0 1 3 16.5z"/><path d="M3 8h17M16 13h4"/><circle cx="16" cy="13" r=".5" fill="currentColor"/></svg></span><div><span class="text-[10px] font-bold uppercase tracking-[.16em] text-emerald-100">Pembayaran piutang</span><h2 id="piutangModalKode" class="mt-2 text-xl font-bold sm:text-2xl">Order</h2><p id="piutangModalPelanggan" class="mt-1 text-sm text-emerald-100"></p></div></div>
                <button type="button" onclick="closePiutangPayment()" class="p-2 text-white/90 transition hover:bg-white/20" style="border: 1px solid rgba(255,255,255,.28); border-radius: 12px; background: rgba(255,255,255,.1)" aria-label="Tutup"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
            </div>
        </div>
        <form id="piutangPaymentForm" method="POST" class="p-5 sm:p-8">
            @csrf
            <div class="grid gap-6 md:grid-cols-[.85fr_1.15fr]">
                <aside class="p-5 dark:from-rose-950/40 dark:to-orange-950/30" style="border-radius: 18px; background: #fff4f2;">
                    <p class="text-xs font-bold uppercase tracking-wider text-rose-600 dark:text-rose-300">Sisa tagihan saat ini</p><strong id="piutangModalSisa" class="mt-2 block text-2xl font-black tracking-tight text-slate-900 dark:text-white sm:text-3xl"></strong>
                    <div class="my-5 h-px bg-rose-200/80 dark:bg-rose-800/60"></div>
                    <div class="flex items-center justify-between gap-3"><span class="text-xs font-medium text-slate-500 dark:text-slate-400">Setelah pembayaran</span><span id="piutangSisaSetelah" class="text-right text-sm font-extrabold text-slate-800 dark:text-white">—</span></div>
                    <div id="piutangLunasBadge" class="mt-4 hidden items-center gap-2 px-3 py-2 text-xs font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300" style="border-radius: 12px; background: #d1fae5"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-600 text-white">✓</span>Tagihan akan lunas</div>
                </aside>
                <div class="space-y-4">
                    <div><div class="mb-1.5 flex items-center justify-between gap-2"><label for="piutangJumlahBayar" class="text-sm font-bold text-slate-700 dark:text-slate-200">Jumlah pembayaran</label><button id="piutangLunasiButton" type="button" onclick="setPiutangFullAmount()" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 dark:text-emerald-300">Lunasi penuh</button></div><div class="piutang-amount-field"><span class="piutang-amount-prefix">Rp</span><input id="piutangJumlahBayar" type="number" name="jumlah_bayar" min="1" step="1" required class="piutang-amount-input"><span class="piutang-amount-suffix">IDR</span></div><p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">Nominal lebih kecil akan dicatat sebagai pembayaran sebagian.</p></div>
                    <div class="grid gap-3 sm:grid-cols-2"><div><label for="piutangMetode" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Metode</label><select id="piutangMetode" name="metode" required class="w-full rounded-xl border-slate-200 bg-white py-2.5 text-sm font-semibold text-slate-800 focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-700 dark:bg-gray-950 dark:text-white"><option value="cash">Tunai / Cash</option><option value="transfer">Transfer</option><option value="qris">QRIS</option></select></div><div><label for="piutangWhatsapp" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">WhatsApp <span class="normal-case font-medium">(opsional)</span></label><input id="piutangWhatsapp" type="text" name="no_whatsapp" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border-slate-200 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-700 dark:bg-gray-950 dark:text-white"></div></div>
                    <div><label for="piutangKeterangan" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Catatan <span class="normal-case font-medium">(opsional)</span></label><input id="piutangKeterangan" type="text" name="keterangan" placeholder="Contoh: pelunasan pesanan" class="w-full rounded-xl border-slate-200 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-700 dark:bg-gray-950 dark:text-white"></div>
                </div>
            </div>
            <div class="mt-5 rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-4 dark:border-gray-700 dark:bg-gray-800/50"><label class="flex cursor-pointer items-start gap-3"><input type="checkbox" name="is_dp" id="piutangIsDp" value="1" onchange="togglePiutangDueDate()" class="mt-0.5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"><span><span class="block text-sm font-bold text-slate-700 dark:text-slate-200">Atur jatuh tempo berikutnya</span><span class="mt-0.5 block text-xs text-slate-500 dark:text-slate-400">Centang jika pembayaran ini sebagian dan sisa tagihan akan dibayar nanti.</span></span></label><div id="piutangDueDateWrap" class="mt-3 hidden max-w-xs"><label for="piutangDueDate" class="mb-1 block text-xs font-bold text-slate-600 dark:text-slate-300">Tanggal jatuh tempo</label><input id="piutangDueDate" type="date" name="jatuh_tempo" class="w-full rounded-xl border-slate-200 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-700 dark:bg-gray-950 dark:text-white"></div></div>
            <div class="mt-6 flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row dark:border-gray-800"><button type="button" onclick="closePiutangPayment()" class="px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800" style="border: 1px solid #e2e8f0; border-radius: 12px;">Batal</button><button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800" style="border-radius: 12px; background-color: #047857;"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>Simpan Pembayaran</button></div>
        </form>
    </div>
</div>

<script>
    function openPiutangPayment(button) {
        const modal = document.getElementById('piutangPaymentModal');
        const amount = Number(button.dataset.sisa) || 0;
        document.getElementById('piutangPaymentForm').action = button.dataset.paymentUrl;
        document.getElementById('piutangModalKode').textContent = button.dataset.kode;
        document.getElementById('piutangModalPelanggan').textContent = button.dataset.pelanggan;
        document.getElementById('piutangModalSisa').textContent = 'Rp' + amount.toLocaleString('id-ID');
        const amountInput = document.getElementById('piutangJumlahBayar');
        amountInput.max = amount;
        amountInput.value = amount;
        amountInput.dataset.outstanding = amount;
        amountInput.oninput = updatePiutangBalancePreview;
        document.getElementById('piutangSisaSetelah').textContent = 'Rp0 · Lunas';
        document.getElementById('piutangLunasBadge').classList.remove('hidden');
        document.getElementById('piutangLunasBadge').classList.add('flex');
        document.getElementById('piutangIsDp').checked = false;
        togglePiutangDueDate();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        updatePiutangBalancePreview();
    }

    function closePiutangPayment() {
        const modal = document.getElementById('piutangPaymentModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function togglePiutangDueDate() {
        const checked = document.getElementById('piutangIsDp').checked;
        const wrap = document.getElementById('piutangDueDateWrap');
        const date = document.getElementById('piutangDueDate');
        wrap.classList.toggle('hidden', !checked);
        date.required = checked;
        if (checked && !date.value) {
            const dueDate = new Date();
            dueDate.setDate(dueDate.getDate() + 7);
            date.value = dueDate.toISOString().slice(0, 10);
        }
    }

    function setPiutangFullAmount() {
        const amountInput = document.getElementById('piutangJumlahBayar');
        amountInput.value = amountInput.dataset.outstanding || 0;
        document.getElementById('piutangIsDp').checked = false;
        togglePiutangDueDate();
        updatePiutangBalancePreview();
    }

    function updatePiutangBalancePreview() {
        const input = document.getElementById('piutangJumlahBayar');
        const outstanding = Number(input.dataset.outstanding) || 0;
        const paid = Math.max(0, Math.min(Number(input.value) || 0, outstanding));
        const remaining = outstanding - paid;
        const isPaidOff = remaining === 0;
        document.getElementById('piutangSisaSetelah').textContent = isPaidOff ? 'Rp0 · Lunas' : 'Rp' + remaining.toLocaleString('id-ID');
        document.getElementById('piutangLunasBadge').classList.toggle('hidden', !isPaidOff);
        document.getElementById('piutangLunasBadge').classList.toggle('flex', isPaidOff);
    }
</script>
<style>
    .piutang-amount-field {
        display: flex;
        align-items: stretch;
        width: 100%;
        min-height: 54px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        background: #fff;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .piutang-amount-field:focus-within {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, .12);
    }
    .piutang-amount-prefix,
    .piutang-amount-suffix {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-weight: 700;
    }
    .piutang-amount-prefix {
        min-width: 56px;
        border-right: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .piutang-amount-suffix {
        padding: 0 16px 0 8px;
        color: #94a3b8;
        font-size: 12px;
    }
    .piutang-amount-input {
        display: block !important;
        flex: 1 1 auto !important;
        width: 0 !important;
        min-width: 0 !important;
        margin: 0 !important;
        padding: 12px 16px !important;
        border: 0 !important;
        border-radius: 0 !important;
        outline: 0 !important;
        box-shadow: none !important;
        background: transparent !important;
        color: #0f172a !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        appearance: textfield;
        -moz-appearance: textfield;
    }
    .piutang-amount-input:focus {
        border: 0 !important;
        outline: 0 !important;
        box-shadow: none !important;
    }
    .piutang-amount-input::-webkit-inner-spin-button,
    .piutang-amount-input::-webkit-outer-spin-button {
        margin: 0;
        appearance: none;
        -webkit-appearance: none;
    }
    .dark .piutang-amount-field { border-color: #475569; background: #030712; }
    .dark .piutang-amount-prefix { border-color: #334155; background: #1f2937; color: #cbd5e1; }
    .dark .piutang-amount-input { color: #f8fafc !important; }
</style>
@endsection
