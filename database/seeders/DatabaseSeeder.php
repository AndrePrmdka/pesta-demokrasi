<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Kandidat;
use App\Models\Pemilihan;
use App\Models\Vote;
use App\Models\Pengaturan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('pestademokrasi25'),
        ]);

        // $pemilihanOsis = Pemilihan::create([
        //     'nama' => 'Pemilihan Ketua OSIS 2025',
        //     'periode' => '2025/2026',
        //     'dibuka_pada' => now(),
        //     'ditutup_pada' => now()->addMonth(),
        // ]);

        // $pemilihanIpnu = Pemilihan::create([
        //     'nama' => 'Pemilihan Ketua IPNU 2025',
        //     'periode' => '2025/2026',
        //     'dibuka_pada' => now(),
        //     'ditutup_pada' => now()->addMonth(),
        // ]);

        // $osis1 = Kandidat::create([
        //     'pemilihan_id' => $pemilihanOsis->id,
        //     'foto' => 'kandidat-foto/example1.webp',
        //     'nama' => 'Aulia Putri',
        //     'kelas' => 'XI RPL',
        //     'no_urut' => '01',
        //     'jargon' => 'Aksi Nyata, OSIS Hebat!',
        //     'visi' => 'Menjadikan OSIS aktif, kreatif, dan inovatif.',
        //     'misi' => [
        //         ['deskripsi' => 'Meningkatkan semangat organisasi siswa'],
        //         ['deskripsi' => 'Mengadakan kegiatan positif untuk pengembangan diri'],
        //     ],
        //     'pasangan' => null,
        // ]);

        // $osis2 = Kandidat::create([
        //     'pemilihan_id' => $pemilihanOsis->id,
        //     'foto' => 'kandidat-foto/example2.webp',
        //     'nama' => 'Rafi Pratama',
        //     'kelas' => 'XI RPL',
        //     'no_urut' => '02',
        //     'jargon' => 'Dekat dengan siswa, maju bersama!',
        //     'visi' => 'Mewujudkan OSIS yang dekat dengan siswa.',
        //     'misi' => [
        //         ['deskripsi' => 'Meningkatkan komunikasi antar siswa dan pengurus OSIS'],
        //         ['deskripsi' => 'Menyerap aspirasi siswa dengan terbuka'],
        //     ],
        //     'pasangan' => null,
        // ]);

        // $ipnu1 = Kandidat::create([
        //     'pemilihan_id' => $pemilihanIpnu->id,
        //     'foto' => 'kandidat-foto/example1.webp',
        //     'nama' => 'Ahmad Fadhil',
        //     'kelas' => 'XI RPL',
        //     'no_urut' => '01',
        //     'jargon' => 'Pelajar Religius, Berprestasi dan Bersahabat!',
        //     'visi' => 'Membangun pelajar religius dan berprestasi.',
        //     'misi' => [
        //         ['deskripsi' => 'Mengadakan kegiatan keislaman dan sosial secara rutin'],
        //         ['deskripsi' => 'Mendorong semangat belajar dan kepedulian sosial siswa'],
        //     ],
        //     'pasangan' => [
        //         [
        //             'nama' => 'Rudi Hartono',
        //             'kelas' => 'XI RPL',
        //             'foto' => 'kandidat-foto/example2.webp',
        //         ],
        //     ],
        // ]);

        // $ipnu2 = Kandidat::create([
        //     'pemilihan_id' => $pemilihanIpnu->id,
        //     'foto' => 'kandidat-foto/example2.webp',
        //     'nama' => 'Fikri Maulana',
        //     'kelas' => 'XI RPL',
        //     'no_urut' => '02',
        //     'jargon' => 'Solid, Kolaboratif, Inovatif!',
        //     'visi' => 'Menjadikan IPNU yang solid, kolaboratif, dan inovatif.',
        //     'misi' => [
        //         ['deskripsi' => 'Menumbuhkan jiwa kepemimpinan dalam organisasi'],
        //         ['deskripsi' => 'Meningkatkan kegiatan kolaboratif antar pelajar'],
        //         ['deskripsi' => 'Menumbuhkan semangat religius dan kebersamaan antar anggota'],
        //     ],
        //     'pasangan' => [
        //         [
        //             'nama' => 'Naufal Rizky',
        //             'kelas' => 'XI IPA 1',
        //             'foto' => 'kandidat-foto/example1.webp',
        //         ],
        //         [
        //             'nama' => 'Dimas Pratama',
        //             'kelas' => 'XI IPS 3',
        //             'foto' => 'kandidat-foto/example1.webp',
        //         ],
        //     ],
        // ]);

        // $siswaRegular = collect();
        // for ($i = 1; $i <= 10; $i++) {
        //     $siswaRegular->push(Siswa::create([
        //         'tipe' => 'regular',
        //         'password' => strtoupper(Str::random(6)),
        //     ]));
        // }

        // $siswaMandiri = collect();
        // for ($i = 1; $i <= 10; $i++) {
        //     $siswaMandiri->push(Siswa::create([
        //         'tipe' => 'mandiri',
        //         'nis' => 'MANDIRI2025' . str_pad($i, 3, '0', STR_PAD_LEFT),
        //     ]));
        // }

        // $allSiswa = $siswaRegular->merge($siswaMandiri);
        // $pemilihTerpilih = $allSiswa->random(ceil($allSiswa->count() * 0.6));

        // foreach ($pemilihTerpilih as $siswa) {
        //     $pemilihan = collect([$pemilihanOsis, $pemilihanIpnu])->random();
        //     $kandidat = Kandidat::where('pemilihan_id', $pemilihan->id)->inRandomOrder()->first();

        //     Vote::create([
        //         'siswa_id' => $siswa->id,
        //         'pemilihan_id' => $pemilihan->id,
        //         'kandidat_id' => $kandidat->id,
        //     ]);
        // }

        Pengaturan::create([
            'nama_aplikasi' => 'Pesta Demokrasi Manusa 2025',
            'nama_sekolah'  => 'SMK Maarif NU 1 Ajibarang',
            'alamat'        => 'Jl. Ajibarang KM 1',
            'email'         => 'smkmaarifnu1ajibarang@gmail.com',
        ]);
    }
}
