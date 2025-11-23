<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'title' => 'Membuat Maket Dengan Tema Rumah Pintar Berbasis IOT',
            'description' => 'Membuat maket sebuah rumah pintar yang dimana menggunakan IOT sebagai sarana otomatisasi dalam rumah tersebut.',
            'link' => '#' // Nanti bisa diisi link Google Drive (PDF Laporan)
        ]);
    }
}
