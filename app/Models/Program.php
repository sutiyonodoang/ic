<?php

namespace App\Models;

class Program
{
    public static function getFeatured($limit = 3)
    {
        $all = self::getAll();
        return array_slice($all, 0, $limit);
    }
    
    public static function getAll()
    {
        // In real application, this would come from database
        return [
            [
                'id' => 1,
                'title' => 'Teringat Hak Ruhama (THR)',
                'description' => 'Menyantuni jompo dan orang-orang yang layak dikasihi (Ruhama) berupa pemberian paket sembako dan santunan hidup bulanan.',
                'image' => '/assets/images/ruhama.jpg',
                'category' => 'Sosial',
                'beneficiaries' => 500,
                'status' => 'aktif'
            ],
            [
                'id' => 2,
                'title' => 'Berbagi Sahur Berbuka',
                'description' => 'Membersamai kaum muslimin dalam syahdunya sahur dan gembiranya berbuka di bulan Ramadhan dengan berbagi makanan.',
                'image' => '/assets/images/sahur-berbuka.jpg',
                'category' => 'Dakwah',
                'beneficiaries' => 1000,
                'status' => 'aktif'
            ],
            [
                'id' => 3,
                'title' => 'Muliakan Guru Ngaji',
                'description' => 'Mendukung para guru ngaji dengan sembako dan bantuan kebutuhan agar tetap semangat mengajar Al-Quran.',
                'image' => '/assets/images/guru-ngaji.jpg',
                'category' => 'Pendidikan',
                'beneficiaries' => 250,
                'status' => 'aktif'
            ],
            [
                'id' => 4,
                'title' => 'Beasiswa & Tebus Ijazah',
                'description' => 'Membantu generasi bangsa melanjutkan pendidikan dengan beasiswa untuk masa depan yang lebih baik.',
                'image' => '/assets/images/beasiswa.jpg',
                'category' => 'Pendidikan',
                'beneficiaries' => 300,
                'status' => 'aktif'
            ],
            [
                'id' => 5,
                'title' => 'Dompet Siaga Bencana',
                'description' => 'Bantuan cepat tanggap bencana dengan perlengkapan darurat, dapur umum, dan pemulihan psikis korban.',
                'image' => '/assets/images/bencana.jpg',
                'category' => 'Darurat',
                'beneficiaries' => 2000,
                'status' => 'aktif'
            ],
            [
                'id' => 6,
                'title' => 'Wakaf Tabung Oksigen',
                'description' => 'Menyediakan tabung oksigen untuk membantu pasien COVID-19 dan yang membutuhkan bantuan pernapasan.',
                'image' => '/assets/images/oksigen.jpg',
                'category' => 'Kesehatan',
                'beneficiaries' => 150,
                'status' => 'aktif'
            ],
            [
                'id' => 7,
                'title' => 'Berseri (Bersedekah Setiap Hari)',
                'description' => 'Program sedekah rutin harian yang mengajarkan konsistensi dalam beramal dengan nominal yang terjangkau.',
                'image' => '/assets/images/berseri.jpg',
                'category' => 'Dakwah',
                'beneficiaries' => 5000,
                'status' => 'aktif'
            ],
            [
                'id' => 8,
                'title' => 'Bela Palestina & Dunia Islam',
                'description' => 'Dukungan untuk saudara-saudara di Palestina dan dunia Islam yang berjuang mempertahankan tanah suci.',
                'image' => '/assets/images/palestina.jpg',
                'category' => 'Kemanusiaan',
                'beneficiaries' => 1000,
                'status' => 'aktif'
            ],
            [
                'id' => 9,
                'title' => 'Jumat Berbagi',
                'description' => 'Program rutin mingguan membagikan makanan dan barang layak pakai bagi kaum dhuafa setiap hari Jumat.',
                'image' => '/assets/images/jumat-berbagi.jpg',
                'category' => 'Sosial',
                'beneficiaries' => 400,
                'status' => 'aktif'
            ],
            [
                'id' => 10,
                'title' => 'Wakaf Pusat Dakwah Umat (PADU)',
                'description' => 'Pembangunan pusat dakwah lengkap dengan masjid, klinik, ruang training, dan fasilitas pendukung dakwah.',
                'image' => '/assets/images/padu.jpg',
                'category' => 'Infrastruktur',
                'beneficiaries' => 10000,
                'status' => 'aktif'
            ]
        ];
    }
    
    public static function getById($id)
    {
        $programs = self::getAll();
        foreach ($programs as $program) {
            if ($program['id'] == $id) {
                return $program;
            }
        }
        return null;
    }
}