<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            [
                'slug' => 'labuan-bajo',
                'nama' => 'Ekspedisi Phinisi Labuan Bajo',
                'lokasi' => 'Labuan Bajo, Nusa Tenggara Timur',
                'kategori' => 'Bahari & Kapal Pesiar',
                'durasi' => '4 Hari 3 Malam',
                'harga' => 6850000,
                'rating' => 4.9,
                'kuota' => 8,
                'gambar' => 'https://images.unsplash.com/photo-1657788405193-c2039edaad6b?q=80&w=1632&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'galeri' => [
                    'https://images.unsplash.com/photo-1657788405193-c2039edaad6b?q=80&w=1632&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                    'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=1400&q=85',
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=85',
                ],
                'deskripsi' => 'Berlayar melintasi Taman Nasional Komodo menggunakan kapal Phinisi kabin privat. Nikmati matahari terbit dari puncak Pulau Padar, bersantai di Pink Beach, dan menyelam bersama pari manta di Manta Point.',
                'fasilitas' => [
                    'Kabin Privat Kapal Phinisi Ber-AC',
                    'Antar Jemput Bandara Komodo',
                    'Koki Pribadi & Sajian Kuliner Lengkap',
                    'Peralatan Snorkeling & Dokumentasi Drone',
                    'Tiket Masuk Taman Nasional Komodo',
                ],
                'itinerary' => [
                    [
                        'hari' => 'Hari 01',
                        'judul' => 'Pulau Kelor & Sunset Pulau Kalong',
                        'kegiatan' => 'Penjemputan di Bandara Komodo menuju pelabuhan, dilanjutkan berlayar ke Pulau Kelor dan menikmati senja di Pulau Kalong.',
                    ],
                    [
                        'hari' => 'Hari 02',
                        'judul' => 'Pulau Padar, Pink Beach & Pulau Komodo',
                        'kegiatan' => 'Pendakian pagi di Pulau Padar, bersantai di Pink Beach, serta melihat komodo secara langsung bersama ranger resmi.',
                    ],
                    [
                        'hari' => 'Hari 03',
                        'judul' => 'Manta Point & Taka Makassar',
                        'kegiatan' => 'Berenang bersama pari manta di perairan jernih dan bersantai di hamparan pasir timbul Taka Makassar.',
                    ],
                    [
                        'hari' => 'Hari 04',
                        'judul' => 'Pulau Kanawa & Kepulangan',
                        'kegiatan' => 'Sarapan di atas dek kapal sambil menikmati pemandangan Pulau Kanawa sebelum kembali ke pelabuhan Labuan Bajo.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'labuan-bajo-pulau-privat',
                'nama' => 'Escape Resor & Speedboat Labuan Bajo',
                'lokasi' => 'Labuan Bajo, Nusa Tenggara Timur',
                'kategori' => 'Eksplorasi Pulau',
                'durasi' => '3 Hari 2 Malam',
                'harga' => 5400000,
                'rating' => 4.8,
                'kuota' => 6,
                'gambar' => 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=1400&q=85',
                'galeri' => [
                    'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=1400&q=85',
                    'https://images.unsplash.com/photo-1577717903315-1691ae25ab3f?auto=format&fit=crop&w=1400&q=85',
                    'https://images.unsplash.com/photo-1657788405193-c2039edaad6b?q=80&w=1632&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                ],
                'deskripsi' => 'Pilihan perjalanan singkat namun eksklusif dengan menginap di resor tepi pantai Labuan Bajo dan menjelajahi gugusan pulau utama Komodo menggunakan speedboat privat.',
                'fasilitas' => [
                    'Resor Tepi Pantai Bintang 5 Selama 2 Malam',
                    'Speedboat Privat Full-Day Komodo Tour',
                    'Antar Jemput Bandara Komodo',
                    'Makan Siang Piknik di Pantai & Dokumentasi',
                    'Tiket Masuk Kawasan Taman Nasional',
                ],
                'itinerary' => [
                    [
                        'hari' => 'Hari 01',
                        'judul' => 'Bukit Sylvia & Gua Rangko',
                        'kegiatan' => 'Tiba di Labuan Bajo, eksplorasi kolam air asin alami di Gua Rangko dan menikmati matahari terbenam dari Bukit Sylvia.',
                    ],
                    [
                        'hari' => 'Hari 02',
                        'judul' => 'Pulau Padar, Pink Beach & Pulau Kanawa',
                        'kegiatan' => 'Tur seharian penuh dengan speedboat privat menyambangi tiga spot utama Taman Nasional Komodo.',
                    ],
                    [
                        'hari' => 'Hari 03',
                        'judul' => 'Waktu Santai Resor & Kepulangan',
                        'kegiatan' => 'Sarapan menghadap laut lepas dan relaksasi di resor sebelum diantar kembali ke Bandara Komodo.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'raja-ampat',
                'nama' => 'Surga Tersembunyi Raja Ampat',
                'lokasi' => 'Raja Ampat, Papua Barat Daya',
                'kategori' => 'Eksplorasi Pulau',
                'durasi' => '5 Hari 4 Malam',
                'harga' => 11500000,
                'rating' => 5.0,
                'kuota' => 6,
                'gambar' => 'https://images.unsplash.com/photo-1650509570418-5a9ca4aa01a3?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'galeri' => [
                    'https://images.unsplash.com/photo-1650509570418-5a9ca4aa01a3?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                    'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1400&q=85',
                    'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=1400&q=85',
                ],
                'deskripsi' => 'Menjelajahi gugusan pulau karst Piaynemo dan Wayag yang ikonik. Menginap di resor atas air eksklusif dengan akses langsung ke terumbu karang terkaya di dunia.',
                'fasilitas' => [
                    'Resor Atas Air Eksklusif 4 Malam',
                    'Speedboat Privat Selama Perjalanan',
                    'Pemandu Lokal & Instruktur Selam',
                    'Izin Masuk Kawasan Konservasi Raja Ampat',
                    'Hidangan Laut Segar Setiap Hari',
                ],
                'itinerary' => [
                    [
                        'hari' => 'Hari 01',
                        'judul' => 'Pelabuhan Sorong & Waisai',
                        'kegiatan' => 'Penjemputan di Bandara Domine Eduard Osok Sorong, menyeberang menggunakan kapal cepat menuju resor di Raja Ampat.',
                    ],
                    [
                        'hari' => 'Hari 02',
                        'judul' => 'Piaynemo, Telaga Bintang & Yenbuba',
                        'kegiatan' => 'Menjelajahi panorama gugusan pulau Piaynemo dan Telaga Bintang, dilanjutkan menyelam di Yenbuba.',
                    ],
                    [
                        'hari' => 'Hari 03',
                        'judul' => 'Desa Arborek & Pasir Timbul Mansuar',
                        'kegiatan' => 'Mengunjungi desa budaya Arborek dan bersantai di hamparan Pasir Timbul Mansuar saat air surut.',
                    ],
                    [
                        'hari' => 'Hari 04',
                        'judul' => 'Kalibiru Warsambin',
                        'kegiatan' => 'Menyusuri hutan menuju sungai Kalibiru dengan air sebening kristal di pedalaman Teluk Mayalibit.',
                    ],
                    [
                        'hari' => 'Hari 05',
                        'judul' => 'Pantai Resor & Kepulangan',
                        'kegiatan' => 'Menikmati pagi tenang di beranda resor sebelum kembali menuju Bandara Sorong.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'ubud-bali',
                'nama' => 'Retret Budaya & Lembah Hijau Ubud',
                'lokasi' => 'Ubud, Bali',
                'kategori' => 'Budaya & Relaksasi',
                'durasi' => '3 Hari 2 Malam',
                'harga' => 4200000,
                'rating' => 4.8,
                'kuota' => 12,
                'gambar' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1400&q=85',
                'galeri' => [
                    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1400&q=85',
                    'https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?auto=format&fit=crop&w=1400&q=85',
                    'https://images.unsplash.com/photo-1573790387438-4da905039392?auto=format&fit=crop&w=1400&q=85',
                ],
                'deskripsi' => 'Menemukan ketenangan di vila tepi jurang lembah Sungai Ayung. Paket ini mencakup sesi spa tradisional Bali, jamuan makan malam romantis, dan eksplorasi terasering sawah Tegalalang.',
                'fasilitas' => [
                    'Vila Privat dengan Infinity Pool',
                    'Mobil Premium & Sopir Pribadi',
                    'Sesi Spa Tradisional Bali 120 Menit',
                    'Jamuan Makan Malam Fine Dining Lembah Ubud',
                    'Tiket Masuk Destinasi Budaya',
                ],
                'itinerary' => [
                    [
                        'hari' => 'Hari 01',
                        'judul' => 'Lembah Sungai Ayung & Vila Privat',
                        'kegiatan' => 'Penjemputan privat dari Bandara Ngurah Rai menuju vila di Ubud dilanjutkan sesi teh sore menghadap hutan tropis.',
                    ],
                    [
                        'hari' => 'Hari 02',
                        'judul' => 'Terasering Tegalalang & Pura Tirta Empul',
                        'kegiatan' => 'Berjalan pagi di persawahan Tegalalang, kunjungan budaya ke Pura Tirta Empul, dan ditutup sesi spa relaksasi.',
                    ],
                    [
                        'hari' => 'Hari 03',
                        'judul' => 'Pasar Seni Ubud & Kepulangan',
                        'kegiatan' => 'Sarapan terapung di kolam vila dan berbelanja kerajinan tangan kurasi sebelum diantar kembali ke bandara.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'pesisir-selatan-bali',
                'nama' => 'Pesona Pura & Tebing Pesisir Bali',
                'lokasi' => 'Uluwatu & Nusa Penida, Bali',
                'kategori' => 'Eksplorasi Pulau',
                'durasi' => '4 Hari 3 Malam',
                'harga' => 4950000,
                'rating' => 4.9,
                'kuota' => 10,
                'gambar' => 'https://images.unsplash.com/photo-1501179691627-eeaa65ea017c?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'galeri' => [
                    'https://images.unsplash.com/photo-1501179691627-eeaa65ea017c?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                    'https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?auto=format&fit=crop&w=1400&q=85',
                    'https://images.unsplash.com/photo-1573790387438-4da905039392?auto=format&fit=crop&w=1400&q=85',
                ],
                'deskripsi' => 'Menikmati sisi pesisir selatan Bali yang dramatis, mulai dari senja di Pura Luhur Uluwatu hingga eksplorasi tebing Kelingking dan pantai tersembunyi di Nusa Penida.',
                'fasilitas' => [
                    'Resor Tebing Uluwatu 3 Malam',
                    'Fast Boat Privat Menuju Nusa Penida',
                    'Armada Premium & Pemandu Fotografi',
                    'Tiket Pertunjukan Tari Kecak Uluwatu',
                    'Makan Malam Seafood Tepi Pantai Jimbaran',
                ],
                'itinerary' => [
                    [
                        'hari' => 'Hari 01',
                        'judul' => 'Pura Uluwatu & Pantai Jimbaran',
                        'kegiatan' => 'Tiba di Bali, menikmati senja dan Tari Kecak di tebing Pura Luhur Uluwatu dilanjutkan makan malam di Jimbaran.',
                    ],
                    [
                        'hari' => 'Hari 02',
                        'judul' => 'Pantai Kelingking, Broken Beach & Angel Billabong',
                        'kegiatan' => 'Menyeberang ke Nusa Penida untuk mengeksplorasi tebing dan laguna alami sisi barat pulau.',
                    ],
                    [
                        'hari' => 'Hari 03',
                        'judul' => 'Diamond Beach & Pantai Melasti',
                        'kegiatan' => 'Menikmati panorama timur Nusa Penida sebelum kembali ke Bali selatan untuk bersantai di Pantai Melasti.',
                    ],
                    [
                        'hari' => 'Hari 04',
                        'judul' => 'Seminyak & Kepulangan',
                        'kegiatan' => 'Waktu santai di kawasan Seminyak sebelum pengantaran privat ke Bandara Ngurah Rai.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'warisan-budaya-yogyakarta',
                'nama' => 'Jejak Warisan & Candi Yogyakarta',
                'lokasi' => 'Yogyakarta, DI Yogyakarta',
                'kategori' => 'Budaya & Relaksasi',
                'durasi' => '3 Hari 2 Malam',
                'harga' => 2950000,
                'rating' => 4.9,
                'kuota' => 10,
                'gambar' => 'https://plus.unsplash.com/premium_photo-1700954878958-30363bc9ec5c?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'galeri' => [
                    'https://plus.unsplash.com/premium_photo-1700954878958-30363bc9ec5c?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                    'https://cdn.phototourl.com/anon/2026-12-01-e140394e-6703-4508-b61e-d184be07f988.jpg',
                ],
                'deskripsi' => 'Menyelami keagungan sejarah Jawa di Yogyakarta secara tenang dan personal. Mulai dari kemegahan Candi Prambanan dan Borobudur, susur Keraton, hingga malam hangat menyusuri Malioboro dengan andong privat.',
                'fasilitas' => [
                    'Hotel Butik Heritage Bintang 5 Selama 2 Malam',
                    'Mobil Privat & Pemandu Sejarah Lokal',
                    'Akses Prioritas Candi Prambanan & Borobudur',
                    'Tur Andong Privat Kawasan Keraton & Malioboro',
                    'Jamuan Makan Malam Kuliner Klasik Jawa',
                ],
                'itinerary' => [
                    [
                        'hari' => 'Hari 01',
                        'judul' => 'Keraton Yogyakarta, Taman Sari & Malioboro',
                        'kegiatan' => 'Penjemputan di Bandara YIA atau Stasiun Tugu, wisata sejarah Keraton dan Istana Air Taman Sari, lalu susur senja Malioboro dengan andong.',
                    ],
                    [
                        'hari' => 'Hari 02',
                        'judul' => 'Candi Prambanan, Ratu Boko & Sendratari Ramayana',
                        'kegiatan' => 'Eksplorasi kompleks Candi Prambanan, menikmati matahari terbenam di Bukit Ratu Boko, dan menyaksikan pementasan Ramayana.',
                    ],
                    [
                        'hari' => 'Hari 03',
                        'judul' => 'Kotagede & Kepulangan',
                        'kegiatan' => 'Menyusuri kawasan pengrajin perak klasik Kotagede dan mencicipi kopi tradisional sebelum diantar pulang.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'slug' => 'kaldera-bromo',
                'nama' => 'Fajar Mistis Kaldera Bromo',
                'lokasi' => 'Bromo, Jawa Timur',
                'kategori' => 'Petualangan Gunung',
                'durasi' => '3 Hari 2 Malam',
                'harga' => 3450000,
                'rating' => 4.9,
                'kuota' => 10,
                'gambar' => 'https://images.unsplash.com/photo-1602154663343-89fe0bf541ab?q=80&w=1631&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'galeri' => [
                    'https://images.unsplash.com/photo-1602154663343-89fe0bf541ab?q=80&w=1631&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                    'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1400&q=85',
                    'https://images.unsplash.com/photo-1604999333679-b86d54738315?auto=format&fit=crop&w=1400&q=85',
                ],
                'deskripsi' => 'Menyaksikan kemegahan matahari terbit di atas kaldera Gunung Bromo dan Semeru. Dilengkapi pengalaman piknik sarapan hangat di tengah lautan pasir berbisik menggunakan armada Land Cruiser 4x4 privat.',
                'fasilitas' => [
                    'Hotel Bintang 4 Lereng Bromo',
                    'Armada Toyota Land Cruiser 4x4 Privat',
                    'Piknik Sarapan Eksklusif di Lautan Pasir',
                    'Fotografer Profesional Selama Tur',
                    'Tiket Masuk Taman Nasional Bromo Tengger Semeru',
                ],
                'itinerary' => [
                    [
                        'hari' => 'Hari 01',
                        'judul' => 'Malang & Dataran Tinggi Tosari',
                        'kegiatan' => 'Penjemputan di Stasiun atau Bandara Malang menuju penginapan dataran tinggi dengan pemandangan lembah.',
                    ],
                    [
                        'hari' => 'Hari 02',
                        'judul' => 'Bukit Kingkong, Kawah Bromo & Bukit Teletubbies',
                        'kegiatan' => 'Perjalanan dini hari dengan Jeep 4x4 menuju titik matahari terbit, dilanjutkan piknik di Bukit Teletubbies dan pendakian kawah.',
                    ],
                    [
                        'hari' => 'Hari 03',
                        'judul' => 'Air Terjun Madakaripura & Kepulangan',
                        'kegiatan' => 'Mengunjungi air terjun tersembunyi Madakaripura sebelum pengantaran kembali ke kota Malang atau Surabaya.',
                    ],
                ],
                'is_active' => true,
            ],
        ];

        foreach ($destinations as $item) {
            Destination::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}