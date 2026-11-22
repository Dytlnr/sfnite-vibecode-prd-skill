<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\PointMember;
use App\Models\RiwayatPoin;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $pencarian = trim((string) $request->query('cari'));

        $members = Member::with('point')
            ->when($pencarian !== '', function ($query) use ($pencarian) {
                $query->where(function ($query) use ($pencarian) {
                    $query->where('nama', 'like', "%{$pencarian}%")
                        ->orWhere('telepon', 'like', "%{$pencarian}%")
                        ->orWhere('alamat', 'like', "%{$pencarian}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'total_member' => Member::count(),
            'total_poin' => PointMember::sum('total_point'),
            'member_aktif' => PointMember::where('total_point', '>', 0)->count(),
        ];

        return view('members.index', compact('members', 'pencarian', 'ringkasan'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:255',
        ]);

        Member::create($request->only(['nama', 'telepon', 'alamat']));

        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan');
    }

    public function edit(Member $member)
    {
        $member->load('point');

        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:255',
        ]);

        $member->update($request->all());

        return redirect()->route('members.index')->with('success', 'Data member diperbarui');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return back()->with('success', 'Member berhasil dihapus');
    }


    public function formTukarPoin($id)
    {
        Member::findOrFail($id);

        return redirect()->route('kasir.transaksi.barang', ['member_id' => $id])
            ->with('success', 'Poin ditukarkan sebagai potongan harga saat menyimpan pesanan member di Kasir.');
    }

    public function tukarPoin(Request $request, $id)
    {
        Member::findOrFail($id);

        return redirect()->route('kasir.transaksi.barang', ['member_id' => $id])
            ->with('success', 'Poin tidak dipotong terpisah. Tukarkan sebagai diskon saat pesanan disimpan di Kasir.');
    }

    public function riwayatPoin($id)
    {
        $member = Member::findOrFail($id);
        $totalPoin = (int) PointMember::firstOrCreate(
            ['member_id' => $id],
            ['total_point' => 0]
        )->total_point;
        $riwayat = RiwayatPoin::where('member_id', $id)->latest()->paginate(10);
        return view('members.riwayat-poin', compact('member', 'riwayat', 'totalPoin'));
    }
}
