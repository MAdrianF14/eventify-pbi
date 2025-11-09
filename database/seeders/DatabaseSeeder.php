<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Penyelenggara Users
        $penyelenggara1 = User::create([
            'name' => 'Admin Seminar',
            'email' => 'penyelenggara@eventify.com',
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
        ]);

        $penyelenggara2 = User::create([
            'name' => 'Himpunan TI',
            'email' => 'himti@eventify.com',
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
        ]);

        // Create Peserta Users
        User::create([
            'name' => 'John Doe',
            'email' => 'peserta@eventify.com',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@eventify.com',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
        ]);

        // Create Sample Events
        Event::create([
            'user_id' => $penyelenggara1->id,
            'title' => 'Workshop Laravel 10: From Zero to Hero',
            'description' => "Workshop intensif Laravel 10 untuk pemula hingga advanced. Dalam workshop ini, Anda akan belajar:\n\n- Setup Laravel dari awal\n- Routing dan Controllers\n- Database Migration dan Eloquent ORM\n- Authentication & Authorization\n- REST API Development\n- Deployment ke Production\n\nPeserta akan mendapatkan:\n✓ Sertifikat\n✓ Materi lengkap\n✓ Source code project\n✓ Konsultasi gratis 1 bulan",
            'type' => 'workshop',
            'event_mode' => 'online',
            'event_date' => now()->addDays(7)->setTime(14, 0),
            'location' => null,
            'registration_link' => 'https://forms.google.com/workshop-laravel',
            'organizer' => 'Himpunan Mahasiswa TI',
            'views' => 245,
        ]);

        Event::create([
            'user_id' => $penyelenggara1->id,
            'title' => 'Seminar Nasional: Artificial Intelligence in Modern Era',
            'description' => "Seminar nasional tentang perkembangan AI di era modern. Pembicara:\n\n1. Dr. Ahmad Santoso - AI Researcher, Google Indonesia\n2. Prof. Sarah Wijaya - Machine Learning Expert, MIT\n3. Budi Prakoso, M.Kom - Data Scientist, Gojek\n\nTopik yang dibahas:\n- Machine Learning Fundamentals\n- Deep Learning Applications\n- Natural Language Processing\n- Computer Vision\n- AI Ethics and Future\n\nGratis untuk 500 peserta pertama!",
            'type' => 'seminar',
            'event_mode' => 'offline',
            'event_date' => now()->addDays(14)->setTime(9, 0),
            'location' => 'Auditorium Universitas Indonesia, Jakarta',
            'registration_link' => null,
            'organizer' => 'IEEE Computer Society Indonesia',
            'views' => 892,
        ]);

        Event::create([
            'user_id' => $penyelenggara2->id,
            'title' => 'Pelatihan: Mobile App Development dengan Flutter',
            'description' => "Program pelatihan 4 minggu untuk menjadi Flutter Developer. Materi:\n\nMinggu 1-2: Dart Programming & Flutter Basics\n- Dart syntax dan OOP\n- Flutter widgets\n- State management\n- Navigation\n\nMinggu 3-4: Advanced Topics\n- REST API Integration\n- Firebase\n- Local storage\n- Publishing ke Play Store & App Store\n\nFasilitas:\n✓ Mentoring langsung\n✓ Project-based learning\n✓ Job connection\n✓ Sertifikat resmi",
            'type' => 'pelatihan',
            'event_mode' => 'online',
            'event_date' => now()->addDays(21)->setTime(19, 0),
            'location' => null,
            'registration_link' => 'https://forms.google.com/pelatihan-flutter',
            'organizer' => 'Dicoding Indonesia',
            'views' => 567,
        ]);

        Event::create([
            'user_id' => $penyelenggara2->id,
            'title' => 'Workshop: UI/UX Design for Developers',
            'description' => "Workshop desain UI/UX khusus untuk developer yang ingin meningkatkan skill design. Materi:\n\n- Prinsip dasar desain\n- Color theory dan typography\n- Figma untuk developer\n- Design system\n- Prototyping\n- User testing\n\nTools yang digunakan:\n- Figma\n- Adobe XD\n- Miro\n\nPersyaratan:\n- Laptop\n- Basic HTML/CSS knowledge",
            'type' => 'workshop',
            'event_mode' => 'offline',
            'event_date' => now()->addDays(10)->setTime(13, 0),
            'location' => 'Gedung Kreativitas, Bandung',
            'registration_link' => null,
            'organizer' => 'Tech Community Bandung',
            'views' => 423,
        ]);

        Event::create([
            'user_id' => $penyelenggara1->id,
            'title' => 'Seminar: Cyber Security Best Practices 2025',
            'description' => "Seminar tentang praktik terbaik keamanan siber di tahun 2025. Topik pembahasan:\n\n- Threat landscape 2025\n- Web application security\n- Network security\n- Cloud security\n- Incident response\n- Compliance dan regulasi\n\nTarget peserta:\n- IT professionals\n- System administrators\n- Developers\n- IT students\n\nSeminar ini GRATIS dan mendapat sertifikat!",
            'type' => 'seminar',
            'event_mode' => 'online',
            'event_date' => now()->addDays(5)->setTime(15, 0),
            'location' => null,
            'registration_link' => 'https://zoom.us/j/123456789',
            'organizer' => 'Indonesia Cyber Security Forum',
            'views' => 1203,
        ]);

        Event::create([
            'user_id' => $penyelenggara2->id,
            'title' => 'Pelatihan: Full Stack JavaScript Developer',
            'description' => "Program intensif 8 minggu menjadi Full Stack JavaScript Developer. Kurikulum:\n\nFrontend (4 minggu):\n- HTML, CSS, JavaScript\n- React.js\n- State management (Redux)\n- TypeScript\n\nBackend (4 minggu):\n- Node.js & Express\n- MongoDB\n- RESTful API\n- Authentication & Authorization\n- Deployment\n\nBonus:\n✓ Portfolio project\n✓ Interview preparation\n✓ Career coaching\n✓ Guaranteed job interview",
            'type' => 'pelatihan',
            'event_mode' => 'online',
            'event_date' => now()->addDays(30)->setTime(18, 30),
            'location' => null,
            'registration_link' => 'https://bootcamp.example.com/fullstack-js',
            'organizer' => 'Hacktiv8 Indonesia',
            'views' => 789,
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Penyelenggara: penyelenggara@eventify.com / password123');
        $this->command->info('Peserta: peserta@eventify.com / password123');
    }
}