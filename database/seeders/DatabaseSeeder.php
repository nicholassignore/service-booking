<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'role' => 'staff',
        ]);

        User::factory()->create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'role' => 'customer',
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        User::factory(5)->create();

        $customers = User::where('role', 'customer')->get();
        $names = ['Cleaning', 'Moving', 'Furniture Assembly', 'Delivery', 'Gardening'];

        $services = [];
        foreach ($names as $name) {
            $services[] = Service::factory()->create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }

        Booking::factory(20)
            ->recycle($customers)
            ->recycle($services)
            ->create();

    }
}
