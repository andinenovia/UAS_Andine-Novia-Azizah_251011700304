<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PertandinganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['EVT001', 'Futsal.png', 'Turnamen Futsal Antar Kampus', '2027-01-15', 'GOR Tangerang', 'Andi Pratama'],
            ['EVT002', 'Basket.png', 'Kompetisi Basket Mahasiswa', '2027-01-20', 'GOR Jakarta', 'Budi Santoso'],
            ['EVT003', 'Badminton.png', 'Turnamen Badminton', '2027-02-05', 'GOR Serpong', 'Citra Amelia'],
            ['EVT004', 'Sepak_Bola.png', 'Kompetisi Sepak Bola', '2027-02-12', 'Stadion Mini Tangerang', 'Dimas Putra'],
            ['EVT005', 'Voli.png', 'Turnamen Voli', '2027-02-20', 'GOR Pamulang', 'Eka Saputra'],

            ['EVT006', 'Futsal.png', 'Liga Futsal Pelajar 2027', '2027-03-01', 'GOR Ciputat', 'Fajar Ramadhan'],
            ['EVT007', 'Basket.png', 'Basket Championship Tangerang', '2027-03-05', 'GOR Dimyati', 'Gilang Pratama'],
            ['EVT008', 'Badminton.png', 'Badminton Open Tournament', '2027-03-10', 'GOR BSD', 'Hana Putri'],
            ['EVT009', 'Sepak_Bola.png', 'Piala Sepak Bola Mahasiswa', '2027-03-15', 'Stadion Benteng', 'Indra Saputra'],
            ['EVT010', 'Voli.png', 'Voli Antar Fakultas', '2027-03-20', 'GOR Pamulang', 'Joko Susanto'],

            ['EVT011', 'Futsal.png', 'Futsal Cup Generasi Muda', '2027-04-02', 'GOR Tangerang', 'Kevin Maulana'],
            ['EVT012', 'Basket.png', 'Basket 3x3 Competition', '2027-04-07', 'GOR Jakarta', 'Lina Amelia'],
            ['EVT013', 'Badminton.png', 'Badminton Double Championship', '2027-04-12', 'GOR Serpong', 'Maya Sari'],
            ['EVT014', 'Sepak_Bola.png', 'Sepak Bola Antar Kampus', '2027-04-17', 'Stadion Mini Tangerang', 'Nanda Putra'],
            ['EVT015', 'Voli.png', 'Voli Putra Championship', '2027-04-22', 'GOR Ciputat', 'Oki Pratama'],

            ['EVT016', 'Futsal.png', 'Futsal Friendly Match', '2027-05-03', 'GOR BSD', 'Putri Anggraini'],
            ['EVT017', 'Basket.png', 'Basket Antar Universitas', '2027-05-08', 'GOR Dimyati', 'Rizky Firmansyah'],
            ['EVT018', 'Badminton.png', 'Badminton Student Cup', '2027-05-13', 'GOR Pamulang', 'Salsa Nabila'],
            ['EVT019', 'Sepak_Bola.png', 'Football Youth League', '2027-05-18', 'Stadion Benteng', 'Taufik Hidayat'],
            ['EVT020', 'Voli.png', 'Voli Putri Championship', '2027-05-23', 'GOR Tangerang', 'Umi Kulsum'],

            ['EVT021', 'Futsal.png', 'Futsal Champions League', '2027-06-01', 'GOR Jakarta', 'Vino Aditya'],
            ['EVT022', 'Basket.png', 'Basketball Student League', '2027-06-06', 'GOR Serpong', 'Wahyu Setiawan'],
            ['EVT023', 'Badminton.png', 'Badminton Mixed Double Cup', '2027-06-11', 'GOR BSD', 'Xavier Putra'],
            ['EVT024', 'Sepak_Bola.png', 'Sepak Bola Mini Tournament', '2027-06-16', 'Stadion Mini Tangerang', 'Yoga Pratama'],
            ['EVT025', 'Voli.png', 'Voli Antar Komunitas', '2027-06-21', 'GOR Ciputat', 'Zahra Aulia'],

            ['EVT026', 'Futsal.png', 'Futsal Summer Cup 2027', '2027-07-02', 'GOR Pamulang', 'Aditya Nugraha'],
            ['EVT027', 'Basket.png', 'Basketball Rising Stars', '2027-07-07', 'GOR Tangerang', 'Bella Safitri'],
            ['EVT028', 'Badminton.png', 'Badminton Open Championship', '2027-07-12', 'GOR Jakarta', 'Candra Wijaya'],
            ['EVT029', 'Sepak_Bola.png', 'Football Friendship Cup', '2027-07-17', 'Stadion Benteng', 'Doni Kurniawan'],
            ['EVT030', 'Voli.png', 'Voli Championship 2027', '2027-07-22', 'GOR Serpong', 'Elsa Maharani'],
        ];

        foreach ($data as $item) {
            DB::table('pertandingans')->updateOrInsert(
                ['id_event' => $item[0]],
                [
                    'gambar' => 'gambar/' . $item[1],
                    'nama_event' => $item[2],
                    'tanggal' => $item[3],
                    'tempat' => $item[4],
                    'penanggung_jawab' => $item[5],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
