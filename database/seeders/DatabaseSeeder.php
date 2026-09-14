<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Gi;
use App\Models\PenanggungJawab;
use App\Models\Petugas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin contoh (ganti nama & nip sesuai user asli)
        Admin::create([
            'nama'     => 'Admin UIT JBM',
            'nip'      => '000000',
            'password' => Hash::make('password'),
        ]);

        // Daftar GI ASLI se-UPT Madiun (data resmi dari user)
        $gis = [
            'GI 150KV NEWPONOROGO',
            'GI 70KV PONOROGO',
            'GI 30KV NGEBEL',
            'GI 70KV CARUBAN',
            'GI 70KV NGANJUK',
            'GI 70KV MRANGGEN',
            'GI 70KV MAGETAN',
            'GI 70KV DOLOPO',
            'GI 150KV NEWNGANJUK',
            'GI 30KV DOLOPO',
            'GI 150KV NEWPACITAN',
            'GI 70KV MANISREJO',
            'GIS 150KV PLTU PACITAN',
            'GI 150KV MANISREJO',
            'GI 150KV NGAWI',
            'GI 30KV GOLANG',
            'GI 30KV GIRINGAN',
            'GI 70KV BANARAN',
            'GI 70KV KERTOSONO',
            'GI 70KV GUDANGGARAM',
            'GI 70KV PLTA TULUNGAGUNG',
            'GI 150KV BANARAN',
            'GI 70KV TRENGGALEK',
            'GI 70KV BLITAR BARU',
            'GI 150KV JOMBANG',
            'GI 150KV JAYAKERTAS',
            'GI 150KV KEDIRI',
            'GI 70KV PARE',
            'GI 150KV NEWTULUNGAGUNG',
            'TRS 150kV MOJOAGUNG-BANARAN',
            'GI 150KV KERTOSONO',
            'GI 150KV SURYAZIGZAG',
            'GI 70KV TULUNGAGUNG',
            'GITET 500KV KEDIRI',
            'TRS 500kV INC UNGRN-NGBNG',
            'GI 150KV LAMONGAN',
            'GI 150KV NGIMBANG',
            'GI 150KV TANJUNG AWAR-AWAR',
            'GI 150KV BABAT',
            'GI 150KV KEREK',
            'GI 150KV MLIWANG',
            'GITET 500KV NGIMBANG',
            'TRS 500kV UNGARAN-KRIAN',
            'TRS 150kV TUBAN-KEREK',
            'GI 150KV JATIGEDONG',
            'GI 150KV BOJONEGORO',
            'GI 150KV TUBAN',
            'GI 150KV PACIRAN',
            'GI 150KV SEMEN TUBAN',
        ];
        foreach ($gis as $nama) {
            Gi::create(['nama' => $nama, 'upt' => 'UPT Madiun']);
        }

        // Master pilihan WHO (penanggung jawab), sesuai contoh formulir asli
        $who = ['JARGI', 'K3KAM', 'K3LINGK', 'KANTOR INDUK', 'KONS', 'KU', 'LAKSDA', 'PDKB', 'RENEV', 'ULTG', 'UPT'];
        foreach ($who as $kode) {
            PenanggungJawab::create(['kode' => $kode]);
        }

        // Contoh 1 petugas untuk testing (nanti tambahkan sisanya lewat menu Kelola Petugas)
        Petugas::create([
            'nama'    => 'Eko Prasetyo',
            'jabatan' => 'Petugas K3',
            'gi_id'   => Gi::where('nama', 'GI 70KV CARUBAN')->first()->id,
            'aktif'   => true,
        ]);
    }
}
