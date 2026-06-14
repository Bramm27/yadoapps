<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\UnitTipe;
use App\Models\Unit;
use App\Models\Kontrak;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\PermohonanSewa;
use App\Models\LaporanKerusakan;
use App\Models\Notifikasi;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. UNIT TIPE ────────────────────────────────────────
        UnitTipe::insert([
            ['nama' => 'kontrakan'],
            ['nama' => 'kos'],
            ['nama' => 'ruko'],
        ]);

        // ── 2. USERS ─────────────────────────────────────────────
        // Manajer
        $manajer = User::create([
            'name' => 'Budi Santoso', 'email' => 'manajer@griya.test',
            'password' => Hash::make('password'), 'role' => 'manajer',
            'phone' => '081200000001', 'is_active' => 1,
        ]);

        // Pemilik (3 orang)
        $pemilik1 = User::create([
            'name' => 'Hendra Wijaya', 'email' => 'pemilik1@griya.test',
            'password' => Hash::make('password'), 'role' => 'pemilik',
            'phone' => '081200000002', 'is_active' => 1,
        ]);
        $pemilik2 = User::create([
            'name' => 'Sari Dewi', 'email' => 'pemilik2@griya.test',
            'password' => Hash::make('password'), 'role' => 'pemilik',
            'phone' => '081200000003', 'is_active' => 1,
        ]);
        $pemilik3 = User::create([
            'name' => 'Agus Pratama', 'email' => 'pemilik3@griya.test',
            'password' => Hash::make('password'), 'role' => 'pemilik',
            'phone' => '081200000004', 'is_active' => 1,
        ]);

        // Penyewa (8 orang)
        $penyewa = [];
        $dataPenyewa = [
            ['Andi Susanto',   'penyewa1@griya.test', '08130000001'],
            ['Rina Marlina',   'penyewa2@griya.test', '08130000002'],
            ['Doni Firmansyah','penyewa3@griya.test', '08130000003'],
            ['Fitri Handayani','penyewa4@griya.test', '08130000004'],
            ['Yoga Pratama',   'penyewa5@griya.test', '08130000005'],
            ['Dewi Lestari',   'penyewa6@griya.test', '08130000006'],
            ['Bagas Setiawan', 'penyewa7@griya.test', '08130000007'],
            ['Maya Sari',      'penyewa8@griya.test', '08130000008'],
        ];
        foreach ($dataPenyewa as $d) {
            $penyewa[] = User::create([
                'name' => $d[0], 'email' => $d[1],
                'password' => Hash::make('password'), 'role' => 'penyewa',
                'phone' => $d[2], 'is_active' => 1,
            ]);
        }

        // Teknisi (3 orang)
        $teknisi1 = User::create([
            'name' => 'Rudi Hermawan', 'email' => 'teknisi1@griya.test',
            'password' => Hash::make('password'), 'role' => 'teknisi',
            'phone' => '081200000010', 'is_active' => 1,
        ]);
        $teknisi2 = User::create([
            'name' => 'Joko Widodo', 'email' => 'teknisi2@griya.test',
            'password' => Hash::make('password'), 'role' => 'teknisi',
            'phone' => '081200000011', 'is_active' => 1,
        ]);
        $teknisi3 = User::create([
            'name' => 'Eko Nugroho', 'email' => 'teknisi3@griya.test',
            'password' => Hash::make('password'), 'role' => 'teknisi',
            'phone' => '081200000012', 'is_active' => 1,
        ]);

        // ── 3. UNITS (40 unit) ───────────────────────────────────
        $units = [];

        // Pemilik 1 — 15 unit (kontrakan & kos)
        $dataUnitP1 = [
            ['GRP-A01','Kontrakan Darmo 1',  1,'Jl. Raya Darmo No. 1, Surabaya',    36,1500000,1500000],
            ['GRP-A02','Kontrakan Darmo 2',  1,'Jl. Raya Darmo No. 2, Surabaya',    36,1500000,1500000],
            ['GRP-A03','Kontrakan Darmo 3',  1,'Jl. Raya Darmo No. 3, Surabaya',    36,1500000,1500000],
            ['GRP-A04','Kontrakan Darmo 4',  1,'Jl. Raya Darmo No. 4, Surabaya',    36,1500000,1500000],
            ['GRP-A05','Kontrakan Darmo 5',  1,'Jl. Raya Darmo No. 5, Surabaya',    36,1500000,1500000],
            ['GRP-B01','Kos Gubeng 1',       2,'Jl. Gubeng Pojok No. 1, Surabaya',  18,800000, 800000],
            ['GRP-B02','Kos Gubeng 2',       2,'Jl. Gubeng Pojok No. 2, Surabaya',  18,800000, 800000],
            ['GRP-B03','Kos Gubeng 3',       2,'Jl. Gubeng Pojok No. 3, Surabaya',  18,800000, 800000],
            ['GRP-B04','Kos Gubeng 4',       2,'Jl. Gubeng Pojok No. 4, Surabaya',  18,800000, 800000],
            ['GRP-B05','Kos Gubeng 5',       2,'Jl. Gubeng Pojok No. 5, Surabaya',  18,800000, 800000],
            ['GRP-B06','Kos Gubeng 6',       2,'Jl. Gubeng Pojok No. 6, Surabaya',  18,800000, 800000],
            ['GRP-B07','Kos Gubeng 7',       2,'Jl. Gubeng Pojok No. 7, Surabaya',  18,800000, 800000],
            ['GRP-C01','Ruko Pemuda 1',      3,'Jl. Pemuda No. 10, Surabaya',       60,3500000,3500000],
            ['GRP-C02','Ruko Pemuda 2',      3,'Jl. Pemuda No. 12, Surabaya',       60,3500000,3500000],
            ['GRP-C03','Ruko Pemuda 3',      3,'Jl. Pemuda No. 14, Surabaya',       60,3500000,3500000],
        ];
        foreach ($dataUnitP1 as $d) {
            $units[] = Unit::create([
                'pemilik_id' => $pemilik1->id, 'unit_tipe_id' => $d[2],
                'kode_unit' => $d[0], 'nama' => $d[1], 'alamat' => $d[3],
                'luas' => $d[4], 'harga_sewa' => $d[5], 'deposit' => $d[6],
                'status' => 'tersedia',
            ]);
        }

        // Pemilik 2 — 15 unit
        $dataUnitP2 = [
            ['GRP-D01','Kontrakan Semolowaru 1', 1,'Jl. Semolowaru No. 1, Surabaya', 40,1800000,1800000],
            ['GRP-D02','Kontrakan Semolowaru 2', 1,'Jl. Semolowaru No. 2, Surabaya', 40,1800000,1800000],
            ['GRP-D03','Kontrakan Semolowaru 3', 1,'Jl. Semolowaru No. 3, Surabaya', 40,1800000,1800000],
            ['GRP-D04','Kontrakan Semolowaru 4', 1,'Jl. Semolowaru No. 4, Surabaya', 40,1800000,1800000],
            ['GRP-D05','Kontrakan Semolowaru 5', 1,'Jl. Semolowaru No. 5, Surabaya', 40,1800000,1800000],
            ['GRP-E01','Kos Mulyosari 1',        2,'Jl. Mulyosari No. 1, Surabaya',  20,900000, 900000],
            ['GRP-E02','Kos Mulyosari 2',        2,'Jl. Mulyosari No. 2, Surabaya',  20,900000, 900000],
            ['GRP-E03','Kos Mulyosari 3',        2,'Jl. Mulyosari No. 3, Surabaya',  20,900000, 900000],
            ['GRP-E04','Kos Mulyosari 4',        2,'Jl. Mulyosari No. 4, Surabaya',  20,900000, 900000],
            ['GRP-E05','Kos Mulyosari 5',        2,'Jl. Mulyosari No. 5, Surabaya',  20,900000, 900000],
            ['GRP-E06','Kos Mulyosari 6',        2,'Jl. Mulyosari No. 6, Surabaya',  20,900000, 900000],
            ['GRP-F01','Ruko Kertajaya 1',       3,'Jl. Kertajaya No. 5, Surabaya',  72,4000000,4000000],
            ['GRP-F02','Ruko Kertajaya 2',       3,'Jl. Kertajaya No. 7, Surabaya',  72,4000000,4000000],
            ['GRP-F03','Ruko Kertajaya 3',       3,'Jl. Kertajaya No. 9, Surabaya',  72,4000000,4000000],
            ['GRP-F04','Ruko Kertajaya 4',       3,'Jl. Kertajaya No. 11, Surabaya', 72,4000000,4000000],
        ];
        foreach ($dataUnitP2 as $d) {
            $units[] = Unit::create([
                'pemilik_id' => $pemilik2->id, 'unit_tipe_id' => $d[2],
                'kode_unit' => $d[0], 'nama' => $d[1], 'alamat' => $d[3],
                'luas' => $d[4], 'harga_sewa' => $d[5], 'deposit' => $d[6],
                'status' => 'tersedia',
            ]);
        }

        // Pemilik 3 — 10 unit
        $dataUnitP3 = [
            ['GRP-G01','Kontrakan Wonokromo 1', 1,'Jl. Wonokromo No. 1, Surabaya', 32,1200000,1200000],
            ['GRP-G02','Kontrakan Wonokromo 2', 1,'Jl. Wonokromo No. 2, Surabaya', 32,1200000,1200000],
            ['GRP-G03','Kontrakan Wonokromo 3', 1,'Jl. Wonokromo No. 3, Surabaya', 32,1200000,1200000],
            ['GRP-G04','Kontrakan Wonokromo 4', 1,'Jl. Wonokromo No. 4, Surabaya', 32,1200000,1200000],
            ['GRP-H01','Kos Kenjeran 1',        2,'Jl. Kenjeran No. 1, Surabaya',  16,650000, 650000],
            ['GRP-H02','Kos Kenjeran 2',        2,'Jl. Kenjeran No. 2, Surabaya',  16,650000, 650000],
            ['GRP-H03','Kos Kenjeran 3',        2,'Jl. Kenjeran No. 3, Surabaya',  16,650000, 650000],
            ['GRP-H04','Kos Kenjeran 4',        2,'Jl. Kenjeran No. 4, Surabaya',  16,650000, 650000],
            ['GRP-H05','Kos Kenjeran 5',        2,'Jl. Kenjeran No. 5, Surabaya',  16,650000, 650000],
            ['GRP-H06','Kos Kenjeran 6',        2,'Jl. Kenjeran No. 6, Surabaya',  16,650000, 650000],
        ];
        foreach ($dataUnitP3 as $d) {
            $units[] = Unit::create([
                'pemilik_id' => $pemilik3->id, 'unit_tipe_id' => $d[2],
                'kode_unit' => $d[0], 'nama' => $d[1], 'alamat' => $d[3],
                'luas' => $d[4], 'harga_sewa' => $d[5], 'deposit' => $d[6],
                'status' => 'tersedia',
            ]);
        }

        // ── 4. KONTRAK AKTIF (8 kontrak — simulasi sudah berjalan 1 bulan) ──
        $kontrakData = [
            // [unit_index, penyewa_index, mulai, selesai]
            [0,  0, '2026-05-01', '2027-05-01'],  // Kontrakan Darmo 1   — Andi
            [1,  1, '2026-05-01', '2027-05-01'],  // Kontrakan Darmo 2   — Rina
            [2,  2, '2026-05-15', '2027-05-15'],  // Kontrakan Darmo 3   — Doni
            [5,  3, '2026-05-01', '2027-05-01'],  // Kos Gubeng 1        — Fitri
            [6,  4, '2026-05-10', '2027-05-10'],  // Kos Gubeng 2        — Yoga
            [15, 5, '2026-05-01', '2027-05-01'],  // Kontrakan Semo 1    — Dewi
            [16, 6, '2026-05-20', '2027-05-20'],  // Kontrakan Semo 2    — Bagas
            [20, 7, '2026-05-01', '2027-05-01'],  // Kos Mulyosari 1     — Maya
        ];

        $kontrakList = [];
        foreach ($kontrakData as $i => $d) {
            $unit     = $units[$d[0]];
            $penyewaX = $penyewa[$d[1]];

            $kontrak = Kontrak::create([
                'unit_id'            => $unit->id,
                'penyewa_id'         => $penyewaX->id,
                'manajer_id'         => $manajer->id,
                'nomor_kontrak'      => 'GRP/2026/' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'tanggal_mulai'      => $d[2],
                'tanggal_selesai'    => $d[3],
                'harga_sewa_kontrak' => $unit->harga_sewa,
                'jumlah_deposit'     => $unit->deposit,
                'status'             => 'aktif',
            ]);

            // Update unit status (manual karena seeder bypass observer)
            $unit->update(['status' => 'disewa']);

            $kontrakList[] = $kontrak;
        }

        // ── 5. PERMOHONAN (mix status) ───────────────────────────
        // Permohonan yang sudah jadi kontrak
        foreach ($kontrakList as $i => $kontrak) {
            PermohonanSewa::create([
                'unit_id'     => $kontrak->unit_id,
                'penyewa_id'  => $kontrak->penyewa_id,
                'dokumen_ktp' => 'dokumen/ktp/sample.jpg',
                'status'      => 'dibuat_kontrak',
                'created_at'  => Carbon::parse($kontrak->tanggal_mulai)->subDays(3),
            ]);
        }

        // Permohonan pending baru
        PermohonanSewa::create([
            'unit_id'    => $units[3]->id,  // Kontrakan Darmo 4 — tersedia
            'penyewa_id' => $penyewa[0]->id,
            'dokumen_ktp'=> 'dokumen/ktp/sample.jpg',
            'status'     => 'pending',
        ]);
        PermohonanSewa::create([
            'unit_id'    => $units[7]->id,  // Kos Gubeng 3
            'penyewa_id' => $penyewa[2]->id,
            'dokumen_ktp'=> 'dokumen/ktp/sample.jpg',
            'status'     => 'pending',
        ]);
        // Permohonan diverifikasi
        PermohonanSewa::create([
            'unit_id'    => $units[4]->id,  // Kontrakan Darmo 5
            'penyewa_id' => $penyewa[1]->id,
            'dokumen_ktp'=> 'dokumen/ktp/sample.jpg',
            'status'     => 'diverifikasi',
        ]);
        // Permohonan ditolak
        PermohonanSewa::create([
            'unit_id'     => $units[10]->id,
            'penyewa_id'  => $penyewa[3]->id,
            'dokumen_ktp' => 'dokumen/ktp/sample.jpg',
            'status'      => 'ditolak',
            'alasan_tolak'=> 'Dokumen KTP tidak valid.',
        ]);

        // ── 6. TAGIHAN BULAN MEI (sudah lunas — simulasi 1 bulan lalu) ──
        foreach ($kontrakList as $kontrak) {
            $mulai = Carbon::parse($kontrak->tanggal_mulai);
            if ($mulai->lte(Carbon::parse('2026-05-31'))) {
                $tagihan = Tagihan::create([
                    'kontrak_id'     => $kontrak->id,
                    'periode_bulan'  => '2026-05-01',
                    'jumlah_sewa'    => $kontrak->harga_sewa_kontrak,
                    'jumlah_listrik' => 75000,
                    'jumlah_air'     => 25000,
                    'jatuh_tempo'    => '2026-05-10',
                    'status'         => 'lunas',
                    'created_at'     => '2026-05-01',
                ]);

                Pembayaran::create([
                    'tagihan_id'        => $tagihan->id,
                    'dikonfirmasi_oleh' => $manajer->id,
                    'jumlah_dibayar'    => $kontrak->harga_sewa_kontrak + 100000,
                    'denda_dikenakan'   => 0,
                    'metode'            => 'transfer',
                    'tanggal_bayar'     => '2026-05-08',
                    'dikonfirmasi_at'   => '2026-05-09',
                ]);
            }
        }

        // ── 7. TAGIHAN BULAN JUNI (status mix) ───────────────────
        foreach ($kontrakList as $i => $kontrak) {
            $status = match(true) {
                $i < 3  => 'lunas',           // 3 sudah lunas
                $i < 5  => 'terlambat',        // 2 terlambat
                $i < 7  => 'menunggu_konfirmasi', // 2 menunggu
                default => 'belum_bayar',      // 1 belum bayar
            };

            $tagihan = Tagihan::create([
                'kontrak_id'     => $kontrak->id,
                'periode_bulan'  => '2026-06-01',
                'jumlah_sewa'    => $kontrak->harga_sewa_kontrak,
                'jumlah_listrik' => 75000,
                'jumlah_air'     => 25000,
                'jatuh_tempo'    => '2026-06-10',
                'status'         => $status,
                'created_at'     => '2026-06-01',
            ]);

            // Buat pembayaran untuk yang sudah ada bukti
            if (in_array($status, ['lunas', 'terlambat', 'menunggu_konfirmasi'])) {
                $denda = $status === 'terlambat' ? 150000 : 0;
                Pembayaran::create([
                    'tagihan_id'        => $tagihan->id,
                    'dikonfirmasi_oleh' => in_array($status, ['lunas','terlambat']) ? $manajer->id : null,
                    'jumlah_dibayar'    => $kontrak->harga_sewa_kontrak + 100000,
                    'denda_dikenakan'   => $denda,
                    'metode'            => 'transfer',
                    'tanggal_bayar'     => $status === 'terlambat' ? '2026-06-15' : '2026-06-08',
                    'dikonfirmasi_at'   => in_array($status, ['lunas','terlambat']) ? '2026-06-09' : null,
                ]);
            }
        }

        // ── 8. LAPORAN KERUSAKAN ─────────────────────────────────
        // Kerusakan selesai (ditutup)
        LaporanKerusakan::create([
            'kontrak_id'       => $kontrakList[0]->id,
            'teknisi_id'       => $teknisi1->id,
            'manajer_id'       => $manajer->id,
            'judul'            => 'Atap bocor di kamar utama',
            'deskripsi'        => 'Terdapat rembesan air saat hujan deras di sudut kamar.',
            'urgensi'          => 'tinggi',
            'status'           => 'ditutup',
            'biaya_perbaikan'  => 350000,
            'catatan_teknisi'  => 'Sudah diperbaiki dengan sealant anti bocor.',
            'tanggal_selesai'  => '2026-05-20',
            'konfirmasi_penyewa' => 1,
            'created_at'       => '2026-05-15',
        ]);

        LaporanKerusakan::create([
            'kontrak_id'       => $kontrakList[1]->id,
            'teknisi_id'       => $teknisi2->id,
            'manajer_id'       => $manajer->id,
            'judul'            => 'Pompa air tidak berfungsi',
            'deskripsi'        => 'Air tidak mengalir sejak 2 hari lalu.',
            'urgensi'          => 'darurat',
            'status'           => 'ditutup',
            'biaya_perbaikan'  => 500000,
            'catatan_teknisi'  => 'Pompa diganti dengan yang baru.',
            'tanggal_selesai'  => '2026-05-18',
            'konfirmasi_penyewa' => 1,
            'created_at'       => '2026-05-16',
        ]);

        // Kerusakan sedang dikerjakan
        LaporanKerusakan::create([
            'kontrak_id'  => $kontrakList[2]->id,
            'teknisi_id'  => $teknisi1->id,
            'manajer_id'  => $manajer->id,
            'judul'       => 'Pintu kamar mandi rusak',
            'deskripsi'   => 'Engsel pintu kamar mandi lepas dan susah ditutup.',
            'urgensi'     => 'sedang',
            'status'      => 'dikerjakan',
            'created_at'  => '2026-06-10',
        ]);

        // Kerusakan sudah ditugaskan
        LaporanKerusakan::create([
            'kontrak_id'  => $kontrakList[3]->id,
            'teknisi_id'  => $teknisi2->id,
            'manajer_id'  => $manajer->id,
            'judul'       => 'Lampu ruang tamu mati',
            'deskripsi'   => 'Lampu utama ruang tamu tidak menyala meski sudah ganti bohlam.',
            'urgensi'     => 'rendah',
            'status'      => 'ditugaskan',
            'created_at'  => '2026-06-11',
        ]);

        // Kerusakan baru dilaporkan (belum assign)
        LaporanKerusakan::create([
            'kontrak_id'  => $kontrakList[4]->id,
            'judul'       => 'AC tidak dingin',
            'deskripsi'   => 'AC sudah menyala tapi tidak mendinginkan ruangan.',
            'urgensi'     => 'sedang',
            'status'      => 'dilaporkan',
            'created_at'  => '2026-06-12',
        ]);

        LaporanKerusakan::create([
            'kontrak_id'  => $kontrakList[5]->id,
            'judul'       => 'Wastafel tersumbat',
            'deskripsi'   => 'Air wastafel kamar mandi tidak mau mengalir.',
            'urgensi'     => 'rendah',
            'status'      => 'dilaporkan',
            'created_at'  => '2026-06-12',
        ]);

        // ── 9. NOTIFIKASI SAMPLE ─────────────────────────────────
        foreach ($kontrakList as $i => $kontrak) {
            Notifikasi::create([
                'user_id' => $kontrak->penyewa_id,
                'judul'   => 'Kontrak Sewa Aktif',
                'pesan'   => "Kontrak {$kontrak->nomor_kontrak} untuk unit telah aktif.",
                'tipe'    => 'kontrak',
                'is_read' => 1,
                'created_at' => $kontrak->tanggal_mulai,
            ]);

            Notifikasi::create([
                'user_id' => $kontrak->penyewa_id,
                'judul'   => 'Tagihan Bulanan Tersedia',
                'pesan'   => 'Tagihan sewa periode Juni 2026 telah diterbitkan.',
                'tipe'    => 'tagihan',
                'is_read' => $i < 5 ? 1 : 0,
                'created_at' => '2026-06-01',
            ]);
        }

        // Notifikasi manajer
        Notifikasi::create([
            'user_id' => $manajer->id,
            'judul'   => 'Permohonan Baru Masuk',
            'pesan'   => '2 permohonan sewa baru menunggu verifikasi.',
            'tipe'    => 'sistem',
            'is_read' => 0,
            'created_at' => now(),
        ]);
    }
}
