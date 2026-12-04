<?php

namespace Database\Seeders;

use App\Models\ProfilDosen;
use App\Models\ProfilMahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserProfilSeeder extends Seeder
{
    public function run(): void
    {
        $minatUmum = [
            'Data Science',
            'Machine Learning',
            'Web Development',
            'UI/UX Design',
            'Data Engineering',
            'Business Analyst',
            'Internet of Things',
            'Natural Language Processing',
        ];

        $daftarMahasiswa = [
            // 5 akun anggota tim (dikecualikan di KelompokSeeder agar bebas untuk uji coba)
            ['nim' => '2510514014', 'name' => 'Ivan Fransiscus', 'prodi' => 'S1 Sains Data', 'minat_bidang' => 'Data Engineer'],
            ['nim' => '2510514006', 'name' => 'Nindira Adiarty', 'prodi' => 'S1 Sains Data', 'minat_bidang' => 'Project Management'],
            ['nim' => '2510514008', 'name' => 'Bramantyo Danadyaksa Wibawanto', 'prodi' => 'S1 Sains Data', 'minat_bidang' => 'Web Engineer'],
            ['nim' => '2510514015', 'name' => 'Christinna Bata', 'prodi' => 'S1 Sains Data', 'minat_bidang' => 'Data Analyst'],
            ['nim' => '2510514017', 'name' => 'Muhammad Arkan Ryanto', 'prodi' => 'S1 Sains Data', 'minat_bidang' => 'AI Engineer'],

            // Mahasiswa S1 Sains Data (2510514xxx)
            ['nim' => '2510514001', 'name' => 'Muhammad Attar Rahman', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514002', 'name' => 'Nazla Aliza Pasya', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514003', 'name' => 'Nayshila Nesvy Syahbana', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514004', 'name' => 'Aina Wanda Rahmaliya', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514005', 'name' => 'Fitri Aulia', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514007', 'name' => 'Benaya Alexander Manuel', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514009', 'name' => 'Misya Adina', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514010', 'name' => 'Jelli Wanti Eriska Pardosi', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514011', 'name' => 'Raissa Ariya Antya', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514012', 'name' => 'Ziohamdan Putra Yudhana', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514013', 'name' => 'Annidya Nazwa Chiloschista', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514016', 'name' => 'Sadewo Ahza Hasiqghani', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514018', 'name' => 'Khayla Oksyasuni Al Asis', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514019', 'name' => 'Khairista Akemi Suryana', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514020', 'name' => 'Nabilah Nur Aisyah Nugroho', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514021', 'name' => 'Satrio Radithya Prayata', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514022', 'name' => 'Narendra Putra Bhaskoro', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514023', 'name' => 'Anjaanie Mafaaza Sahilah', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514024', 'name' => 'Joannes De Britto Luther', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514025', 'name' => 'Muhammad Farand Danendra', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514026', 'name' => 'Arkaan Syukur', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514027', 'name' => 'Fairuz Assegaf', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514028', 'name' => 'Ananda Darryl Putra Ardianti', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514029', 'name' => 'Aulia Adzkia Rahmah', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514030', 'name' => 'Daffa Nadhif Javier', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514031', 'name' => 'Muhammad Diyar Razaqa Aditya', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514032', 'name' => 'Abimanyu Daffa Saputra', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514033', 'name' => 'Daffa Adriansyah', 'prodi' => 'S1 Sains Data'],
            ['nim' => '2510514034', 'name' => 'Irsyad Fadhil', 'prodi' => 'S1 Sains Data'],

            // Mahasiswa S1 Informatika (2510511xxx)
            ['nim' => '2510511107', 'name' => 'Rehanaya Syahfitri', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511108', 'name' => 'Daffa Naufal Zuhdi', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511109', 'name' => 'Ahmad Daffa Mayasya', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511110', 'name' => 'Rayhan Awal Athaillah', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511111', 'name' => 'Theodore Roosevelt', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511112', 'name' => 'Hafizh Maulana Al Ghifary', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511113', 'name' => 'Muhammad Firmansyah', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511114', 'name' => 'Muhammad Azzam Al Hannan', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511115', 'name' => 'Adiva Chaerena', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511116', 'name' => 'Muthia Aghnia Kurdi', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511117', 'name' => 'Al Sayyid Ahmad Syaamil Sahat Ta', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511118', 'name' => 'Bagas Satria Hutama', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511119', 'name' => 'Arsy Maulana Sidiq', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511120', 'name' => 'Muhammad Rifhi', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511121', 'name' => 'Izhar Hilko', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511122', 'name' => 'Nadia Alya Pratiwi', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511123', 'name' => 'Ziaul Haq Basel Tolstoy', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511124', 'name' => 'Muhammad Hanif Ataulhaqq', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511125', 'name' => 'Ahmad Kafka Lutfian', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511126', 'name' => 'Paulus Parlindungan Sihotang', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511128', 'name' => 'Farrel Gerardo Purba', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511129', 'name' => 'Fatah Adnan Prasetianto', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511130', 'name' => 'Bryan Poda Panjaitan', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511131', 'name' => 'Haza Kumara Al Abrar', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511132', 'name' => 'Fairuz Mumtaziyah Gornea', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511133', 'name' => 'Thoriq Abdullah Shiddiq', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511134', 'name' => 'Yosua Stevanio Mangasi Raja Sida', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511135', 'name' => 'Bramandito Prakoso Tunggullarang', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511136', 'name' => 'Muhammad Haryo Bimantoro Raharjo', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511137', 'name' => 'Ilham Khalik', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511138', 'name' => 'Muhammad Farizqy', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511139', 'name' => 'Rafi Musyafa Daha', 'prodi' => 'S1 Informatika'],
            ['nim' => '2510511140', 'name' => 'Bayu Aji Prakoso', 'prodi' => 'S1 Informatika'],
        ];

        foreach ($daftarMahasiswa as $index => $mhs) {
            $user = User::firstOrCreate(
                ['email' => $mhs['nim'] . '@mahasiswa.upnvj.ac.id'],
                [
                    'name' => $mhs['name'],
                    'password' => 'password123',
                    'role' => 'mahasiswa',
                ]
            );

            ProfilMahasiswa::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nim' => $mhs['nim'],
                    'prodi' => $mhs['prodi'],
                    'angkatan' => 2025,
                    'minat_bidang' => $mhs['minat_bidang'] ?? $minatUmum[$index % count($minatUmum)],
                    'no_hp' => '08120000' . substr($mhs['nim'], -4),
                ]
            );
        }

        $daftarDosen = [
            [
                'nidn' => '0031089303',
                'email' => 'muhammad.panji.muslim@upnvj.ac.id',
                'name' => 'Muhammad Panji Muslim, S.Pd., M.Kom.',
                'bidang' => 'Text Mining; Data Mining; Natural Language Processing; Service Oriented; Web',
                'kuota' => 5,
            ],
            [
                'nidn' => '0003119209',
                'email' => 'novi.trisman@upnvj.ac.id',
                'name' => 'Novi Trisman Hadi, S.Pd., M.Kom.',
                'bidang' => 'Networking; Routing; Wireless Sensor Network; Internet of Things',
                'kuota' => 5,
            ],
            [
                'nidn' => '0505089601',
                'email' => 'musthofa.galih.pradana@upnvj.ac.id',
                'name' => 'Musthofa Galih Pradana, M.Kom.',
                'bidang' => 'Computational Linguistic; Natural Language Processing; Data Mining; Image Processing',
                'kuota' => 6,
            ],
            [
                'nidn' => '0004049403',
                'email' => 'muhammad.adrezo@upnvj.ac.id',
                'name' => 'Muhammad Adrezo, S.Kom., M.Sc.',
                'bidang' => 'Machine Learning; Deep Learning; Data Mining; Image Processing',
                'kuota' => 5,
            ],
            [
                'nidn' => '0017069210',
                'email' => 'nindy.irzavika@upnvj.ac.id',
                'name' => 'Nindy Irzavika, S.SI., M.T.',
                'bidang' => 'Database; Data Analyst; Business Intelligence; Data Management; Information Retrieval; Machine Learning; Visualisasi Data; Big Data; Data Warehouse; Data Mining',
                'kuota' => 7,
            ],
            [
                'nidn' => '002058804',
                'email' => 'ridwan.raafiudin@upnvj.ac.id',
                'name' => 'Dr. Ridwan Raafi’udin, S.Kom., M.Kom.',
                'bidang' => 'Machine Learning; Deep Learning; Internet of Things',
                'kuota' => 8,
            ],
            [
                'nidn' => '0303128702',
                'email' => 'desta.sandya.prasvita@upnvj.ac.id',
                'name' => 'Dr. Desta Sandya Prasvita, S.Komp., M.Kom.',
                'bidang' => 'Image Processing; Machine Learning; Intelligence System; Expert System; Classification',
                'kuota' => 6,
            ],
            [
                'nidn' => '0007109404',
                'email' => 'i.wayan.rangga.pinastawa@upnvj.ac.id',
                'name' => 'I Wayan Rangga Pinastawa, M.Kom.',
                'bidang' => 'Data Mining; Artificial Intelligence; Data Sains',
                'kuota' => 5,
            ],
            [
                'nidn' => '1352771672130403',
                'email' => 'wildan.alrasyid@upnvj.ac.id',
                'name' => 'Wildan Alrasyid, M.Si.',
                'bidang' => 'Pemodelan Matematis; Internet of Things; Quantum Computing',
                'kuota' => 4,
            ],
            [
                'nidn' => '0215128702',
                'email' => 'susanto@upnvj.ac.id',
                'name' => 'Dr. Susanto, M.Kom.',
                'bidang' => 'Security; Machine Learning',
                'kuota' => 6,
            ],
            [
                'nidn' => '0015039301',
                'email' => 'ika.nurlaili@upnvj.ac.id',
                'name' => 'Ika Nurlaili, S.Kom., M.Sc.',
                'bidang' => 'UI/UX; Human Computer Interaction; Multimedia AR/VR; Game Development',
                'kuota' => 5,
            ],
            [
                'nidn' => '0009019007',
                'email' => 'rifka.dwi.amalia@upnvj.ac.id',
                'name' => 'Rifka Dwi Amalia, S.Pd., M.Kom.',
                'bidang' => 'Database; Data Analyst; Business Intelligence; Data Science; Data Management; Information Retrieval',
                'kuota' => 6,
            ],
            [
                'nidn' => '0028088408',
                'email' => 'andhika.octa.indarso@upnvj.ac.id',
                'name' => 'Andhika Octa Indarso, M.MSI.',
                'bidang' => 'Mobile Programming; Web Programming; Java Programming; Software Development; Object Oriented Programming; Functional Programming',
                'kuota' => 7,
            ],
            [
                'nidn' => '0120069001',
                'email' => 'hengki.tamando.sihotang@upnvj.ac.id',
                'name' => 'Dr. Hengki Tamando Sihotang, S.Kom., M.Kom.',
                'bidang' => 'Maths Modelling; Artificial Intelligence Optimization; Optimization',
                'kuota' => 4,
            ],
        ];

        foreach ($daftarDosen as $dsn) {
            $user = User::firstOrCreate(
                ['email' => $dsn['email']],
                [
                    'name' => $dsn['name'],
                    'password' => 'dosen123',
                    'role' => 'dosen',
                ]
            );

            ProfilDosen::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nidn' => $dsn['nidn'],
                    'bidang_keahlian' => $dsn['bidang'],
                    'kuota_bimbingan' => $dsn['kuota'],
                ]
            );
        }
    }
}
