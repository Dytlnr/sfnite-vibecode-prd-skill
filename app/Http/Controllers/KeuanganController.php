<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use App\Exports\KeuanganExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $pencarian = trim((string) $request->query('cari'));
        $jenis = $request->query('jenis');

        $query = $this->filteredKeuanganQuery($pencarian, $jenis);

        $ringkasanData = (clone $query)->get();
        $keuangans = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(10)->withQueryString();
        $totalMasuk = $ringkasanData->where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar = $ringkasanData->where('jenis', 'keluar')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;
        $jumlahTransaksi = $ringkasanData->count();
        $rasioPengeluaran = $totalMasuk > 0 ? min(100, round(($totalKeluar / $totalMasuk) * 100)) : 0;

        return view('keuangan.index', compact('keuangans', 'totalMasuk', 'totalKeluar', 'saldo', 'jumlahTransaksi', 'rasioPengeluaran', 'pencarian', 'jenis'));
    }

    public function create()
    {
        return view('keuangan.create');
    }

    public function exportExcel(Request $request)
    {
        $pencarian = trim((string) $request->query('cari'));
        $jenis = $request->query('jenis');
        $keuangans = $this->filteredKeuanganQuery($pencarian, $jenis)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $labelJenis = match ($jenis) {
            'masuk' => 'pemasukan',
            'keluar' => 'pengeluaran',
            default => 'semua',
        };

        return Excel::download(new KeuanganExport($keuangans, $labelJenis), 'laporan-keuangan-'.$labelJenis.'.xlsx');
    }

    private function filteredKeuanganQuery(string $pencarian, ?string $jenis)
    {
        return Keuangan::query()
            ->when($pencarian !== '', fn ($query) => $query->where(function ($query) use ($pencarian) {
                $query->where('keterangan', 'like', "%{$pencarian}%")
                    ->orWhere('catatan', 'like', "%{$pencarian}%");
            }))
            ->when(in_array($jenis, ['masuk', 'keluar'], true), fn ($query) => $query->where('jenis', $jenis));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'bukti_camera' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['catatan'] = filled($validated['catatan'] ?? null) ? trim($validated['catatan']) : null;
        $fileBukti = $validated['bukti_camera'] ?? $validated['bukti'] ?? null;
        unset($validated['bukti'], $validated['bukti_camera']);

        if ($fileBukti) {
            $validated['bukti_path'] = $fileBukti->store('pengeluaran-bukti', 'local');
        }

        Keuangan::create($validated + ['jenis' => 'keluar', 'sumber' => 'manual']);

        return redirect()->route('keuangan.index')->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function bukti(Keuangan $keuangan)
    {
        abort_unless($keuangan->jenis === 'keluar' && $keuangan->bukti_path, 404);
        abort_unless(Storage::disk('local')->exists($keuangan->bukti_path), 404);

        return response()->file(Storage::disk('local')->path($keuangan->bukti_path));
    }
}
