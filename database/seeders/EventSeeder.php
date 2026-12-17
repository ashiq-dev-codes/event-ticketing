<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Demo events across every status. All prices are in paise (₹1 = 100).
     */
    public function run(): void
    {
        // Published: visible and bookable.
        $arijit = Event::factory()->create([
            'title' => 'Arijit Singh Live',
            'description' => 'An evening of Bollywood hits performed live with a full band.',
            'venue' => 'NSCI Dome, Mumbai',
            'starts_at' => now()->addDays(10)->setTime(19, 0),
        ]);

        $arijit->ticketTypes()->createMany([
            ['name' => 'General', 'price' => 150000, 'total_quantity' => 200, 'max_per_order' => 10],
            ['name' => 'Gold', 'price' => 300000, 'total_quantity' => 80, 'max_per_order' => 6],
            ['name' => 'VIP', 'price' => 500000, 'total_quantity' => 20, 'max_per_order' => 4],
        ]);

        // Published: "Early Bird" has only 2 seats, for the overselling demo.
        $sunburn = Event::factory()->create([
            'title' => 'Sunburn Festival',
            'description' => 'Three stages of electronic music on the beach.',
            'venue' => 'Vagator Beach, Goa',
            'starts_at' => now()->addDays(25)->setTime(16, 0),
        ]);

        $sunburn->ticketTypes()->createMany([
            ['name' => 'Early Bird', 'price' => 200000, 'total_quantity' => 2, 'max_per_order' => 2],
            ['name' => 'Regular', 'price' => 350000, 'total_quantity' => 500, 'max_per_order' => 8],
        ]);

        // Draft: only admins should see it.
        $comedy = Event::factory()->draft()->create([
            'title' => 'Stand-up Comedy Night',
            'description' => 'Five comics, one mic, no filter.',
            'venue' => 'Phoenix Marketcity, Bengaluru',
            'starts_at' => now()->addDays(40)->setTime(20, 0),
        ]);

        $comedy->ticketTypes()->createMany([
            ['name' => 'General', 'price' => 80000, 'total_quantity' => 150, 'max_per_order' => 6],
            ['name' => 'Front Row', 'price' => 150000, 'total_quantity' => 20, 'max_per_order' => 2],
        ]);

        // Cancelled: must not be bookable or listed publicly.
        $techConf = Event::factory()->cancelled()->create([
            'title' => 'Chennai Tech Summit',
            'description' => 'Talks and workshops on cloud, AI and developer tooling.',
            'venue' => 'Chennai Trade Centre, Chennai',
            'starts_at' => now()->addDays(30)->setTime(9, 30),
        ]);

        $techConf->ticketTypes()->createMany([
            ['name' => 'Delegate', 'price' => 250000, 'total_quantity' => 300, 'max_per_order' => 5],
            ['name' => 'Student', 'price' => 50000, 'total_quantity' => 100, 'max_per_order' => 1],
        ]);
    }
}
