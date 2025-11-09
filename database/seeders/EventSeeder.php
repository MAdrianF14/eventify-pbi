<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Workshop Web Development 2024',
                'description' => 'Belajar membuat website modern dengan Laravel dan React. Workshop ini akan membahas fundamental web development, best practices, dan hands-on coding.',
                'event_date' => Carbon::now()->addDays(7)->format('Y-m-d'),
                'event_time' => '09:00:00',
                'location' => 'Jakarta Convention Center, Jakarta Pusat',
                'max_participants' => 100,
                'current_participants' => 25,
                'price' => 150000,
                'category' => 'Teknologi',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Seminar Bisnis Digital',
                'description' => 'Strategi membangun bisnis online yang profitable di era digital. Pelajari dari praktisi sukses tentang e-commerce, digital marketing, dan scaling business.',
                'event_date' => Carbon::now()->addDays(14)->format('Y-m-d'),
                'event_time' => '13:00:00',
                'location' => 'Grand Ballroom Hotel Mulia, Jakarta Selatan',
                'max_participants' => 200,
                'current_participants' => 50,
                'price' => 0,
                'category' => 'Bisnis',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Konser Musik Indie Jakarta',
                'description' => 'Malam penuh musik dari band indie lokal terbaik. Featuring: Efek Rumah Kaca, Payung Teduh, dan banyak lagi!',
                'event_date' => Carbon::now()->addDays(21)->format('Y-m-d'),
                'event_time' => '19:00:00',
                'location' => 'Lapangan Parkir Senayan, Jakarta',
                'max_participants' => 500,
                'current_participants' => 320,
                'price' => 75000,
                'category' => 'Hiburan',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Festival Kuliner Nusantara 2024',
                'description' => 'Nikmati berbagai makanan khas dari seluruh Indonesia. Lebih dari 100 booth makanan tradisional, kompetisi memasak, dan workshop kuliner.',
                'event_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
                'event_time' => '10:00:00',
                'location' => 'Taman Mini Indonesia Indah, Jakarta Timur',
                'max_participants' => 1000,
                'current_participants' => 150,
                'price' => 0,
                'category' => 'Seni & Budaya',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Jakarta Marathon 2024',
                'description' => 'Lomba lari tahunan terbesar di Jakarta. Kategori: 5K, 10K, Half Marathon, dan Full Marathon. Hadiah total ratusan juta rupiah!',
                'event_date' => Carbon::now()->addDays(45)->format('Y-m-d'),
                'event_time' => '05:00:00',
                'location' => 'Start: Bundaran HI, Finish: Monas, Jakarta Pusat',
                'max_participants' => 3000,
                'current_participants' => 2800,
                'price' => 100000,
                'category' => 'Olahraga',
                'status' => 'upcoming',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        $this->command->info('Events seeded successfully!');
    }
}