<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ChargerType;
use App\Models\LaptopModel;
use App\Models\LaptopUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Users and Assign Roles
        $admin = User::create([
            'name' => 'Super Admin IT',
            'email' => 'admin@osce.test',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('Super Admin');

        $staff = User::create([
            'name' => 'Staff IT Admin',
            'email' => 'staff@osce.test',
            'password' => Hash::make('password'),
        ]);
        $staff->assignRole('Staff IT');

        $tendik = User::create([
            'name' => 'Budi Tendik',
            'email' => 'tendik@osce.test',
            'password' => Hash::make('password'),
        ]);
        $tendik->assignRole('Tendik');

        // Create secondary test users
        $tendik2 = User::create([
            'name' => 'Siti Tendik',
            'email' => 'siti@osce.test',
            'password' => Hash::make('password'),
        ]);
        $tendik2->assignRole('Tendik');

        // 2. Create Charger Types
        $c1 = ChargerType::create([
            'connector_name' => 'Jack DC Pin 4.5mm',
            'wattage' => 45,
            'notes' => 'Tipe port charger standar Acer TravelMate 2019',
        ]);

        $c2 = ChargerType::create([
            'connector_name' => 'USB Type-C 65W',
            'wattage' => 65,
            'notes' => 'Tipe port charger modern Asus 2025 & Acer Silver 2021',
        ]);

        $c3 = ChargerType::create([
            'connector_name' => 'Jack Tebal 5.5mm',
            'wattage' => 90,
            'notes' => 'Tipe port charger laptop lama Acer Tebal 2013',
        ]);

        // 3. Create Laptop Models
        $m1 = LaptopModel::create([
            'brand' => 'Acer',
            'model_name' => 'TravelMate P214',
            'year' => 2019,
            'default_specs' => 'Core i3 8th Gen, 4GB RAM, 256GB SSD',
        ]);

        $m2 = LaptopModel::create([
            'brand' => 'Asus',
            'model_name' => 'VivoBook 14',
            'year' => 2025,
            'default_specs' => 'Core i5 12th Gen, 8GB RAM, 512GB SSD',
        ]);

        $m3 = LaptopModel::create([
            'brand' => 'Acer',
            'model_name' => 'Aspire Swift 3 Silver',
            'year' => 2021,
            'default_specs' => 'Ryzen 5 4500U, 8GB RAM, 512GB SSD',
        ]);

        $m4 = LaptopModel::create([
            'brand' => 'Acer',
            'model_name' => 'Aspire Tebal 4739',
            'year' => 2013,
            'default_specs' => 'Core i3 3rd Gen, 2GB RAM, 500GB HDD',
        ]);

        // 4. Create Laptop Units
        // Acer TravelMate 2019 (13 unit)
        for ($i = 1; $i <= 13; $i++) {
            $tagSuffix = str_pad($i, 3, '0', STR_PAD_LEFT);
            // Mix status a bit for rich display
            $status = 'Standby';
            if ($i == 3) $status = 'In Maintenance';
            if ($i == 7) $status = 'Incomplete'; // Missing charger e.g.

            LaptopUnit::create([
                'laptop_model_id' => $m1->id,
                'charger_type_id' => $c1->id,
                'asset_tag' => "LTP-2019-{$tagSuffix}",
                'serial_number' => "SN-TRV-901{$i}",
                'status' => $status,
                'condition_notes' => $i == 3 ? 'LCD bergaris tipis' : ($i == 7 ? 'Charger hilang saat OSCE Juni' : 'Kondisi mulus'),
            ]);
        }

        // Asus 2025 (5 unit)
        for ($i = 1; $i <= 5; $i++) {
            $tagSuffix = str_pad($i, 3, '0', STR_PAD_LEFT);
            LaptopUnit::create([
                'laptop_model_id' => $m2->id,
                'charger_type_id' => $c2->id,
                'asset_tag' => "LTP-2025-{$tagSuffix}",
                'serial_number' => "SN-ASU-502{$i}",
                'status' => 'Standby',
                'condition_notes' => 'Kondisi baru, baterai awet',
            ]);
        }

        // Acer Silver 2021 (3 unit)
        for ($i = 1; $i <= 3; $i++) {
            $tagSuffix = str_pad($i, 3, '0', STR_PAD_LEFT);
            LaptopUnit::create([
                'laptop_model_id' => $m3->id,
                'charger_type_id' => $c2->id,
                'asset_tag' => "LTP-2021-{$tagSuffix}",
                'serial_number' => "SN-SLV-103{$i}",
                'status' => 'Standby',
                'condition_notes' => 'Kondisi mulus',
            ]);
        }

        // Acer Tebal 2013 (3 unit)
        for ($i = 1; $i <= 3; $i++) {
            $tagSuffix = str_pad($i, 3, '0', STR_PAD_LEFT);
            $status = 'Standby';
            if ($i == 2) $status = 'Afkir / Rusak';
            LaptopUnit::create([
                'laptop_model_id' => $m4->id,
                'charger_type_id' => $c3->id,
                'asset_tag' => "LTP-2013-{$tagSuffix}",
                'serial_number' => "SN-TBL-304{$i}",
                'status' => $status,
                'condition_notes' => $i == 2 ? 'Mati total' : 'Kondisi lambat, keyboard agak keras',
            ]);
        }
    }
}
