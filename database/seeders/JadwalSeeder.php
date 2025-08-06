<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jadwal; // Pastikan Model ini ada
use Carbon\Carbon;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'tanggal' => '2025-07-13',
                'waktu' => '17:00:00',
                'tempat' => 'GKE Eppata',
                'tema' => 'Hidup dalam Terang Kristus',
                'pelayan_firman' => 'Pdt. Yohanes Silaban',
                'pengantar_pujian' => 'Maria Simamora',
            ],
            [
                'tanggal' => '2025-07-20',
                'waktu' => '17:00:00',
                'tempat' => 'GKE Eppata',
                'tema' => 'Kasih yang Menggerakkan',
                'pelayan_firman' => 'Ev. Elia Sitorus',
                'pengantar_pujian' => 'Andreas Situmorang',
            ],
            [
                'tanggal' => '2025-07-27',
                'waktu' => '17:00:00',
                'tempat' => 'GKE Eppata',
                'tema' => 'Bertumbuh dalam Iman',
                'pelayan_firman' => 'Pdt. Debora Sihombing',
                'pengantar_pujian' => 'Monika Tobing',
            ],
        ];

        foreach ($data as $item) {
            Jadwal::firstOrCreate($item);
        }
    }
}
