<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Veterinarian;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['owner', 'petshop', 'admin'] as $roleName) {
            Role::query()->firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $test = User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'subscription_tier' => 'free',
                'email_verified_at' => now(),
            ]
        );
        $test->syncRoles(['owner']);

        $demo = User::query()->updateOrCreate(
            ['email' => 'demo@petai.local'],
            [
                'name' => 'Demo Kullanıcı',
                'password' => Hash::make('Demo1234!'),
                'subscription_tier' => 'free',
                'email_verified_at' => now(),
            ]
        );
        $demo->syncRoles(['owner']);

        $this->seedDemoVeterinarians();

        $this->call(BreedReferenceSeeder::class);
    }

    private function seedDemoVeterinarians(): void
    {
        $rows = [
            ['name' => 'Örnek Veteriner Polikliniği Kadıköy', 'address' => 'Kadıköy, İstanbul', 'latitude' => 40.9902, 'longitude' => 29.0270, 'phone' => '+90 216 000 00 01', 'google_place_id' => null, 'rating' => 4.6],
            ['name' => 'Pet Sağlık Merkezi Beşiktaş', 'address' => 'Beşiktaş, İstanbul', 'latitude' => 41.0422, 'longitude' => 29.0087, 'phone' => '+90 212 000 00 02', 'google_place_id' => null, 'rating' => 4.4],
            ['name' => 'Acil Veteriner Şişli', 'address' => 'Şişli, İstanbul', 'latitude' => 41.0602, 'longitude' => 28.9874, 'phone' => '+90 212 000 00 03', 'google_place_id' => null, 'rating' => 4.7],
        ];

        foreach ($rows as $row) {
            Veterinarian::query()->create($row);
        }
    }
}
