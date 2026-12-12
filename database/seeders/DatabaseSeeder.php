<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Login awal: admin / admin123 (segera ganti setelah online)
        DB::table('users')->insert([
            'name' => 'Owner SIMTOKO',
            'email' => 'admin@simtoko.test',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'Owner / Admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (['Baju Gamis', 'Sweater', 'Celana', 'Rok', 'Jilbab'] as $nama) {
            DB::table('kategori')->insert(['nama' => $nama]);
        }

        // [sku, nama, kategori_id, harga, stok, deskripsi]
        $produk = [
            ['SKU-GMS-001', 'Pastel Floral Gamis', 1, 189000, 14, 'Gamis motif floral warna pastel, bahan adem dan jatuh, nyaman untuk acara santai maupun semi formal.'],
            ['SKU-GMS-002', 'Classic Black Abaya', 1, 249000, 9, 'Abaya hitam klasik dengan potongan longgar dan bahan tidak menerawang.'],
            ['SKU-GMS-003', 'Floral Embroidery Gamis', 1, 239000, 4, 'Gamis dengan bordir bunga halus di bagian dada dan lengan.'],
            ['SKU-GMS-004', 'Vintage Floral Gamis', 1, 229000, 11, 'Gamis motif floral gaya vintage dengan kerah sederhana.'],
            ['SKU-SWT-001', 'Cute Cat Fluffy Sweater', 2, 149000, 7, 'Sweater berbulu lembut dengan gambar kucing lucu, hangat dan tidak gerah.'],
            ['SKU-SWT-002', 'Collage Letter Knit Sweater', 2, 159000, 0, 'Sweater rajut dengan tulisan kolase di bagian depan. Bahan premium cotton tebal namun tidak panas.'],
            ['SKU-SWT-003', 'Ribbon Knit Sweater', 2, 149000, 18, 'Sweater rajut dengan aksen pita di bagian depan.'],
            ['SKU-SWT-004', 'Navy Minimalist Sweater', 2, 179000, 12, 'Sweater polos warna navy, cocok dipadukan dengan celana apa saja.'],
            ['SKU-CLN-001', 'Basic Wide Leg Jogger Pants', 3, 129000, 5, 'Celana jogger wide leg bahan lembut, karet pinggang nyaman.'],
            ['SKU-CLN-002', 'High Waist Belt Shorts', 3, 119000, 16, 'Celana pendek high waist dengan sabuk, tampilan rapi dan santai.'],
            ['SKU-CLN-003', 'Wide Leg Formal Pants', 3, 199000, 0, 'Celana formal wide leg untuk kerja atau kuliah.'],
            ['SKU-CLN-004', 'Casual Cotton Shorts', 3, 109000, 6, 'Celana pendek katun kasual berwarna pastel.'],
            ['SKU-ROK-001', 'Layered White Long Skirt', 4, 179000, 8, 'Rok panjang putih bertingkat, ringan dan jatuh.'],
            ['SKU-ROK-002', 'Floral Tiered Long Skirt', 4, 189000, 3, 'Rok panjang bertingkat dengan motif bunga.'],
            ['SKU-JLB-001', 'Basic Khimar Hijab', 5, 99000, 25, 'Khimar polos bahan jersey, menutup dada dan nyaman dipakai seharian.'],
            ['SKU-JLB-002', 'Premium Jersey Hijab', 5, 89000, 2, 'Hijab jersey premium, elastis dan tidak mudah kusut.'],
            ['SKU-JLB-003', 'Premium Pashmina Scarf', 5, 89000, 13, 'Pashmina premium dengan warna gradasi lembut.'],
        ];
        foreach ($produk as [$sku, $nama, $kat, $harga, $stok, $desk]) {
            DB::table('produk')->insert([
                'kode_sku' => $sku, 'nama' => $nama, 'kategori_id' => $kat, 'harga' => $harga,
                'stok' => $stok, 'deskripsi' => $desk, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        // Transaksi contoh
        $trx = [
            [1, 'TRX-DEMO-0001', now()->subHours(3), 'Siti Rahma', 258000, 'Lunas'],
            [2, 'TRX-DEMO-0002', now()->subHours(5), 'Umum', 129000, 'Lunas'],
            [3, 'TRX-DEMO-0003', now()->subDay(), 'Dewi Lestari', 249000, 'Lunas'],
            [4, 'TRX-DEMO-0004', now()->subDays(2), 'Nur Aini', 99000, 'Batal'],
        ];
        foreach ($trx as [$id, $kode, $tgl, $pel, $total, $status]) {
            DB::table('transaksi')->insert(['id' => $id, 'kode' => $kode, 'tanggal' => $tgl, 'pelanggan' => $pel, 'total' => $total, 'status' => $status, 'user_id' => 1]);
        }
        $items = [
            [1, 10, 'High Waist Belt Shorts', 1, 119000],
            [1, 8, 'Navy Minimalist Sweater', 1, 139000],
            [2, 9, 'Basic Wide Leg Jogger Pants', 1, 129000],
            [3, 2, 'Classic Black Abaya', 1, 249000],
            [4, 15, 'Basic Khimar Hijab', 1, 99000],
        ];
        foreach ($items as [$tid, $pid, $nama, $qty, $harga]) {
            DB::table('transaksi_item')->insert(['transaksi_id' => $tid, 'produk_id' => $pid, 'nama_produk' => $nama, 'qty' => $qty, 'harga' => $harga]);
        }
    }
}
