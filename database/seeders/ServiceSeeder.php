<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel sebelum mengisi
        Service::query()->delete();

        $services = [
            ['id' => 1, 'kode' => 'KTP', 'nama' => 'Kartu Tanda Penduduk', 'deskripsi' => 'Pelayanan pembuatan KTP baru', 'sla_hari' => 3],
            ['id' => 2, 'kode' => 'KK', 'nama' => 'Kartu Keluarga', 'deskripsi' => 'Pelayanan pembuatan Kartu Keluarga', 'sla_hari' => 5],
            ['id' => 3, 'kode' => 'SKTM', 'nama' => 'Surat Keterangan Tidak Mampu', 'deskripsi' => 'Pelayanan pembuatan SKTM', 'sla_hari' => 2],
            ['id' => 4, 'kode' => 'SKUD', 'nama' => 'Surat Keterangan Usaha Dagang', 'deskripsi' => 'Pelayanan pembuatan SKUD', 'sla_hari' => 7],
            ['id' => 5, 'kode' => 'SKCK', 'nama' => 'Surat Keterangan Catatan Kepolisian', 'deskripsi' => 'Pelayanan pembuatan SKCK', 'sla_hari' => 14],
        ];

        // Masukkan data ke database
        foreach ($services as $service) {
            Service::create($service);
        }
    }
}