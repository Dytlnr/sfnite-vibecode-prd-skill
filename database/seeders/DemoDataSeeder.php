<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->insert([
            [
                'name' => 'Kasir Sfinate',
                'email' => 'kasir@sfinate.com',
                'email_verified_at' => $now,
                'password' => Hash::make('bismillah'),
                'role' => 'kasir',
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Kasir Gudang',
                'email' => 'gudang@sfinate.com',
                'email_verified_at' => $now,
                'password' => Hash::make('bismillah'),
                'role' => 'kasir',
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('kode_gramasi')->insert([
            ['kode' => 'G24', 'nama' => 'Cotton Combed 24s', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'G30', 'nama' => 'Cotton Combed 30s', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'G20', 'nama' => 'Cotton Combed 20s', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('kode_tinta_sablon')->insert([
            ['kode' => 'PL', 'nama' => 'Plastisol', 'harga' => 7000, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'RB', 'nama' => 'Rubber', 'harga' => 5000, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'DTF', 'nama' => 'DTF Premium', 'harga' => 12000, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('kode_size_dewasa')->insert([
            ['kode' => 'S', 'nama' => 'S', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'M', 'nama' => 'M', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'L', 'nama' => 'L', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'XL', 'nama' => 'XL', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'XXL', 'nama' => 'XXL', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('kode_size_anak')->insert([
            ['kode' => 'S', 'nama' => 'S', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'M', 'nama' => 'M', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'L', 'nama' => 'L', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'XL', 'nama' => 'XL', 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'XXL', 'nama' => 'XXL', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('kode_jenis_warna')->insert([
            ['kode' => 'W1', 'nama' => 'Satu Warna', 'harga' => 3000, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'W2', 'nama' => 'Dua Warna', 'harga' => 6000, 'created_at' => $now, 'updated_at' => $now],
            ['kode' => 'FC', 'nama' => 'Full Color', 'harga' => 15000, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $barangIds = [];
        $barangs = [
            ['TS-001', 'Kaos Polos Hitam 30s', 'pcs', 48, 42000, 'Hitam', 'L', 'Kaos Polos', 28000, 52000, 47000, 1],
            ['TS-002', 'Kaos Polos Putih 30s', 'pcs', 36, 40000, 'Putih', 'M', 'Kaos Polos', 26000, 50000, 45000, 1],
            ['HD-001', 'Hoodie Fleece Navy', 'pcs', 12, 135000, 'Navy', 'XL', 'Hoodie', 90000, 165000, 150000, 2],
            ['PD-001', 'Polo Shirt Maroon', 'pcs', 22, 78000, 'Maroon', 'L', 'Polo', 52000, 95000, 88000, 2],
            ['JS-001', 'Jasa Sablon', 'pcs', 999, 25000, null, null, 'Jasa', 0, 25000, 25000, 3],
            ['TP-001', 'Totebag Canvas Natural', 'pcs', 4, 35000, 'Natural', '-', 'Totebag', 22000, 45000, 40000, 3],
            ['CP-001', 'Topi Custom Bordir', 'pcs', 3, 55000, 'Hitam', '-', 'Topi', 35000, 70000, 65000, 4],
        ];

        foreach ($barangs as $barang) {
            $barangIds[$barang[0]] = DB::table('barangs')->insertGetId([
                'kode_barang' => $barang[0],
                'nama_barang' => $barang[1],
                'satuan' => $barang[2],
                'stok' => $barang[3],
                'harga_satuan' => $barang[4],
                'warna' => $barang[5],
                'ukuran' => $barang[6],
                'jenis_kaos' => $barang[7],
                'harga_modal' => $barang[8],
                'harga_jual' => $barang[9],
                'harga_diskon' => $barang[10],
                'lokasi' => $barang[11],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $memberIds = [];
        $members = [
            ['Alya Studio', '081234567801', 'Jl. Melati No. 17'],
            ['Bima Clothing', '081234567802', 'Ruko Tekstil Blok B2'],
            ['Citra Event Organizer', '081234567803', 'Jl. Merdeka Raya'],
            ['Dimas Komunitas Motor', '081234567804', 'Jl. Garuda Selatan'],
        ];

        foreach ($members as $member) {
            $memberIds[] = DB::table('members')->insertGetId([
                'nama' => $member[0],
                'telepon' => $member[1],
                'alamat' => $member[2],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $memberPoints = [120, 85, 45, 30];
        foreach ($memberIds as $index => $memberId) {
            DB::table('point_members')->insert([
                'member_id' => $memberId,
                'total_point' => $memberPoints[$index] ?? 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('riwayat_poin')->insert([
                'member_id' => $memberId,
                'orderan_id' => null,
                'poin' => $memberPoints[$index] ?? 0,
                'tipe' => 'tambah',
                'keterangan' => 'Saldo awal poin demo',
                'created_at' => $now->copy()->subDays(10 - $index),
                'updated_at' => $now->copy()->subDays(10 - $index),
            ]);
        }

        $orders = [
            ['ORD-DEMO-001', 'Alya Studio', $memberIds[0], 'sudah', 842000, 50000, 0, now()->subDays(12), now()->subDays(9), [
                ['TS-001', 12, 52000, 624000, 624000, 25000, 0, 1, 1, 3, null, '1'],
                ['PD-001', 3, 95000, 285000, 285000, 25000, 0, 2, 2, 2, null, '2'],
            ], 842000],
            ['ORD-DEMO-002', 'Bima Clothing', $memberIds[1], 'belum', 525000, 0, 150000, now()->subDays(6), now()->subDays(2), [
                ['HD-001', 5, 135000, 675000, 675000, 0, 150000, 1, 3, 4, null, '2'],
            ], 150000],
            ['ORD-DEMO-003', 'Citra Event Organizer', $memberIds[2], 'sudah', 960000, 40000, 0, now()->subDays(3), now()->addDays(2), [
                ['TS-002', 18, 50000, 900000, 900000, 20000, 0, 2, 1, 2, null, '3'],
                ['TP-001', 3, 35000, 105000, 105000, 20000, 0, 1, 2, null, 2, '1'],
            ], 960000],
            ['ORD-DEMO-004', 'Dimas Komunitas Motor', $memberIds[3], 'belum', 1315000, 35000, 300000, now()->subDay(), now()->addDays(5), [
                ['TS-001', 20, 52000, 1040000, 1040000, 35000, 300000, 2, 2, 3, null, '2'],
                ['CP-001', 10, 55000, 550000, 550000, 0, 0, 3, 1, null, null, '3'],
            ], 300000],
            ['ORD-DEMO-005', 'Walk In Customer', null, 'sudah', 185000, 0, 0, now(), now()->addDays(4), [
                ['JS-001', 5, 25000, 125000, 125000, 0, 0, 1, 1, null, null, '1'],
                ['TP-001', 2, 35000, 70000, 70000, 0, 0, 1, 2, null, 1, '1'],
            ], 185000],
        ];

        foreach ($orders as $index => $order) {
            $orderId = DB::table('orderans')->insertGetId([
                'kode_order' => $order[0],
                'nama_pelanggan' => $order[1],
                'member_id' => $order[2],
                'harga_total' => $order[4],
                'status_bayar' => $order[3],
                'tanggal' => $order[7]->toDateString(),
                'tanggal_selesai' => $order[8]->toDateString(),
                'dp' => $order[6],
                'diskon' => $order[5],
                'created_at' => $order[7],
                'updated_at' => $order[7],
            ]);

            foreach ($order[9] as $detail) {
                DB::table('orderan_details')->insert([
                    'orderan_id' => $orderId,
                    'barang_id' => $barangIds[$detail[0]],
                    'jumlah' => $detail[1],
                    'harga_satuan' => $detail[2],
                    'subtotal' => $detail[3],
                    'subtotal_kotor' => $detail[4],
                    'diskon' => $detail[5],
                    'dp' => $detail[6],
                    'kd_gramasi' => $detail[7],
                    'kd_tinta' => $detail[8],
                    'kd_size_dewasa' => $detail[9],
                    'kd_size_anak' => $detail[10],
                    'warna' => $detail[11],
                    'created_at' => $order[7],
                    'updated_at' => $order[7],
                ]);
            }

            DB::table('pembayarans')->insert([
                'orderan_id' => $orderId,
                'no_nota' => 'INV-DEMO-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'tanggal_pembayaran' => $order[7]->toDateString(),
                'jatuh_tempo' => $order[8]->toDateString(),
                'jumlah_bayar' => $order[10],
                'jenis_pembayaran' => $order[3] === 'sudah' ? 'lunas' : 'dp',
                'metode' => $index % 2 === 0 ? 'transfer' : 'tunai',
                'no_telepon' => $order[2] ? $members[$index % count($members)][1] : '081200000000',
                'nama_orderan' => $order[1],
                'keterangan' => $order[3] === 'sudah' ? 'Pembayaran lunas demo' : 'DP order demo',
                'created_at' => $order[7],
                'updated_at' => $order[7],
            ]);
        }

        DB::table('keuangans')->insert([
            ['tanggal' => now()->subDays(12)->toDateString(), 'keterangan' => 'Pembayaran order Alya Studio', 'jenis' => 'masuk', 'jumlah' => 842000, 'sumber' => 'order', 'sumber_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => now()->subDays(8)->toDateString(), 'keterangan' => 'Pembelian bahan kaos combed', 'jenis' => 'keluar', 'jumlah' => 650000, 'sumber' => 'operasional', 'sumber_id' => null, 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => now()->subDays(6)->toDateString(), 'keterangan' => 'DP order Bima Clothing', 'jenis' => 'masuk', 'jumlah' => 150000, 'sumber' => 'order', 'sumber_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => now()->subDays(4)->toDateString(), 'keterangan' => 'Biaya tinta sablon', 'jenis' => 'keluar', 'jumlah' => 275000, 'sumber' => 'operasional', 'sumber_id' => null, 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => now()->subDays(3)->toDateString(), 'keterangan' => 'Pelunasan Citra Event Organizer', 'jenis' => 'masuk', 'jumlah' => 960000, 'sumber' => 'order', 'sumber_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => now()->subDay()->toDateString(), 'keterangan' => 'DP Dimas Komunitas Motor', 'jenis' => 'masuk', 'jumlah' => 300000, 'sumber' => 'order', 'sumber_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => now()->toDateString(), 'keterangan' => 'Walk in jasa sablon', 'jenis' => 'masuk', 'jumlah' => 185000, 'sumber' => 'order', 'sumber_id' => 5, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
