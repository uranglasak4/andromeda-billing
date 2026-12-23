<?php

namespace Database\Seeders;

use App\Models\PoolTable;
use App\Models\PricingRule;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- BERSIHKAN DATA LAMA AGAR TIDAK BENTROK/DUPLIKAT ---
        Schema::disableForeignKeyConstraints();
        User::truncate();
        PoolTable::truncate();
        PricingRule::truncate();
        Package::truncate();
        Schema::enableForeignKeyConstraints();

        // --- 1. SEED USERS ---
        // Buat user untuk login admin dan owner
        User::updateOrCreate([
            'name' => 'Jid',
            'username' => 'jid',
            'password' => Hash::make('jid'),
            'role' => 'master',
            'is_active' => true
        ]);
        User::updateOrCreate([
            'name' => 'Wik',
            'username' => 'wik',
            'password' => Hash::make('wik'),
            'role' => 'master',
            'is_active' => true
        ]);
        User::updateOrCreate([
            'name' => 'Gib',
            'username' => 'gib',
            'password' => Hash::make('gib'),
            'role' => 'master',
            'is_active' => true
        ]);
        User::updateOrCreate([
            'name' => 'Wok',
            'username' => 'wok',
            'password' => Hash::make('wok'),
            'role' => 'admin',
            'is_active' => true
        ]);
        User::updateOrCreate([
            'name' => 'Ted',
            'username' => 'ted',
            'password' => Hash::make('ted'),
            'role' => 'admin',
            'is_active' => true
        ]);

        // --- 2. SEED POOL TABLES (16 Meja Sekaligus) ---
        // Ini bagian yang akan menampilkan 16 meja di dashboard admin kamu
        for ($i = 1; $i <= 14; $i++) {
            PoolTable::updateOrCreate([
                'table_number' => $i,
                'relay_channel' => $i, // Untuk keperluan IoT/Relay nanti
                'status' => 'available', // Status default: Abu-abu (Available)
                'is_active' => true,
            ]);
        }

        // --- 3. SEED PRICING RULES (Harga Reguler) ---
        $rules = [
            [
                'name' => 'Day Weekday',
                'day' => 'weekday',
                'start' => '09:00:00',
                'end' => '17:59:59',
                'price' => 27000,
                'active_days' => '1,2,3,4'
            ],
            [
                'name' => 'Night Weekday',
                'day' => 'weekday',
                'start' => '18:00:00',
                'end' => '08:59:59',
                'price' => 38000,
                'active_days' => '1,2,3,4'
            ],
            [
                'name' => 'Day Weekend',
                'day' => 'weekend',
                'start' => '09:00:00',
                'end' => '17:59:59',
                'price' => 29000,
                'active_days' => '5,6,7'
            ],
            [
                'name' => 'Night Weekend',
                'day' => 'weekend',
                'start' => '18:00:00',
                'end' => '08:59:59',
                'price' => 43000,
                'active_days' => '5,6,7'
            ],
        ];

        foreach ($rules as $rule) {
            PricingRule::updateOrCreate([
                'name' => $rule['name'],
                'day_type' => $rule['day'],
                'start_time' => $rule['start'],
                'end_time' => $rule['end'],
                'price_per_hour' => $rule['price'],
                'active_days' => $rule['active_days'], // Tambahkan baris ini
                'min_charge' => 10000 // Nilai default minimum charge
            ]);
        }


        $this->call([
            FnbSeeder::class,
            PackageSeeder::class,
            ReportDummySeeder::class,
        ]);

        \App\Models\Setting::updateOrCreate(
            ['key' => 'verification_time'],
            ['value' => 15] // Default 15 menit
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'max_online_queue'],
            ['value' => 10] // Default 10 customer
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'nearly_warning_minutes'],
            ['value' => 10] // Default 10 menit
        );
        \App\Models\Setting::updateOrCreate(
            ['key' => 'regist_wl_website'],
            ['value' => 1] // 1 = ON, 0 = OFF
        );
    }
}
