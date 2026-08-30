<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LaptopType;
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

        $tendik2 = User::create([
            'name' => 'Siti Tendik',
            'email' => 'siti@osce.test',
            'password' => Hash::make('password'),
        ]);
        $tendik2->assignRole('Tendik');

        // 2. Create Laptop Types
        $travelMate = LaptopType::create([
            'brand' => 'Acer',
            'model_name' => 'TravelMate P214',
            'year' => 2019,
            'default_specs' => 'Core i3 8th Gen, 4GB RAM, 256GB SSD',
            'charger_connector' => 'Jack DC Pin 4.5mm',
            'charger_wattage' => 45,
        ]);

        $vivoBook = LaptopType::create([
            'brand' => 'Asus',
            'model_name' => 'VivoBook 14',
            'year' => 2025,
            'default_specs' => 'Core i5 12th Gen, 8GB RAM, 512GB SSD',
            'charger_connector' => 'USB Type-C 65W',
            'charger_wattage' => 65,
        ]);

        $aspireSwift = LaptopType::create([
            'brand' => 'Acer',
            'model_name' => 'Aspire Swift 3 Silver',
            'year' => 2021,
            'default_specs' => 'Ryzen 5 4500U, 8GB RAM, 512GB SSD',
            'charger_connector' => 'USB Type-C 65W',
            'charger_wattage' => 65,
        ]);

        $aspireLama = LaptopType::create([
            'brand' => 'Acer',
            'model_name' => 'Aspire Tebal 4739',
            'year' => 2013,
            'default_specs' => 'Core i3 3rd Gen, 2GB RAM, 500GB HDD',
            'charger_connector' => 'Jack Tebal 5.5mm',
            'charger_wattage' => 90,
        ]);

        // 3. Create Laptop Units
        $labelCounter = 1;

        // TravelMate P214 (13 unit) - WS 01 to WS 13
        for ($i = 1; $i <= 13; $i++) {
            $tagSuffix = str_pad($i, 3, '0', STR_PAD_LEFT);
            $wsLabel = 'WS ' . str_pad($labelCounter++, 2, '0', STR_PAD_LEFT);
            $status = 'Standby';
            if ($i == 3) $status = 'In Maintenance';
            if ($i == 7) $status = 'Incomplete';

            LaptopUnit::create([
                'laptop_type_id' => $travelMate->id,
                'label_name' => $wsLabel,
                'asset_tag' => "LTP-2019-{$tagSuffix}",
                'serial_number' => "SN-TRV-901{$i}",
                'has_charger' => $i != 7,
                'status' => $status,
                'condition_notes' => $i == 3 ? 'LCD bergaris tipis' : ($i == 7 ? 'Charger hilang saat OSCE Juni' : 'Kondisi mulus'),
            ]);
        }

        // VivoBook 14 (5 unit) - WS 14 to WS 18
        for ($i = 1; $i <= 5; $i++) {
            $tagSuffix = str_pad($i, 3, '0', STR_PAD_LEFT);
            $wsLabel = 'WS ' . str_pad($labelCounter++, 2, '0', STR_PAD_LEFT);
            LaptopUnit::create([
                'laptop_type_id' => $vivoBook->id,
                'label_name' => $wsLabel,
                'asset_tag' => "LTP-2025-{$tagSuffix}",
                'serial_number' => "SN-ASU-502{$i}",
                'has_charger' => true,
                'status' => 'Standby',
                'condition_notes' => 'Kondisi baru, baterai awet',
            ]);
        }

        // Aspire Swift 3 Silver (3 unit) - WS 19 to WS 21
        for ($i = 1; $i <= 3; $i++) {
            $tagSuffix = str_pad($i, 3, '0', STR_PAD_LEFT);
            $wsLabel = 'WS ' . str_pad($labelCounter++, 2, '0', STR_PAD_LEFT);
            LaptopUnit::create([
                'laptop_type_id' => $aspireSwift->id,
                'label_name' => $wsLabel,
                'asset_tag' => "LTP-2021-{$tagSuffix}",
                'serial_number' => "SN-SLV-103{$i}",
                'has_charger' => true,
                'status' => 'Standby',
                'condition_notes' => 'Kondisi mulus',
            ]);
        }

        // Aspire Tebal 4739 (3 unit) - WS 22 to WS 24
        for ($i = 1; $i <= 3; $i++) {
            $tagSuffix = str_pad($i, 3, '0', STR_PAD_LEFT);
            $wsLabel = 'WS ' . str_pad($labelCounter++, 2, '0', STR_PAD_LEFT);
            $status = $i == 2 ? 'Afkir / Rusak' : 'Standby';
            LaptopUnit::create([
                'laptop_type_id' => $aspireLama->id,
                'label_name' => $wsLabel,
                'asset_tag' => "LTP-2013-{$tagSuffix}",
                'serial_number' => "SN-TBL-304{$i}",
                'has_charger' => true,
                'status' => $status,
                'condition_notes' => $i == 2 ? 'Mati total' : 'Kondisi lambat, keyboard agak keras',
            ]);
        }

        // 4. Create Sample Loan for Borrowed Unit
        $borrowedUnit = LaptopUnit::where('status', 'like', 'Dipinjam%')->first();
        if ($borrowedUnit) {
            $loan = \App\Models\Loan::create([
                'borrower_id' => $tendik->id,
                'borrower_name' => $tendik->name,
                'department' => 'Tendik / Pengajaran',
                'activity_type' => 'Kegiatan Operasional Tendik',
                'event_name' => 'Persiapan Ujian & Materi Pembelajaran',
                'start_date' => now()->subDays(2),
                'expected_return_date' => now()->addDays(5),
                'status' => 'Active',
            ]);

            \App\Models\LoanItem::create([
                'loan_id' => $loan->id,
                'laptop_unit_id' => $borrowedUnit->id,
                'has_charger_checkout' => true,
                'has_bag_checkout' => true,
                'checkout_notes' => 'Peminjaman unit untuk persiapan ujian',
            ]);
        }
    }
}
