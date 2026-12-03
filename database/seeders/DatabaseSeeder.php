<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EquipmentMaintenanceSalonRecord;
use App\Models\EquipmentMaintenanceSalonParty;
use App\Models\EquipmentMaintenanceSalonCash;
use App\Models\EquipmentMaintenanceSalonCrew;
use App\Models\EquipmentMaintenanceSalonSupply;
use App\Models\EquipmentMaintenanceSalonDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Metroloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000719',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@equipment-maintenance-salon.test'],
            [
                'name' => 'Amara Adebayo Metroloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000007191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@equipment-maintenance-salon.test'],
            [
                'name' => 'Chika Abebe Metroloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000007192',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metroloft',
            'legal_name' => 'Metroloft Equipment Maintenance Salon',
            'tagline' => 'Equipment Maintenance Salon in Casablanca',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '819 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000719',
            'company_email' => 'hello@equipment-maintenance-salon.test',
            'whatsapp' => '21200000719',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'METR-0719',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EquipmentMaintenanceSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Equipment Maintenance Salon record 1 · Amara Adebayo Metroloft · Metroloft'],
            [
                'service_name' => 'Equipment Maintenance Salon record 1 · Amara Adebayo Metroloft · Metroloft',
                'stylist_name' => 'Amara Adebayo Metroloft',
                'service_price' => 4101.00,
                'product_used' => true,
                'due_on' => '2026-12-18',
                'location_name' => 'Amara Adebayo Metroloft'
            ]
        );
        EquipmentMaintenanceSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Equipment Maintenance Salon record 2 · Chika Abebe Metroloft · Metroloft'],
            [
                'service_name' => 'Equipment Maintenance Salon record 2 · Chika Abebe Metroloft · Metroloft',
                'stylist_name' => 'Chika Abebe Metroloft',
                'service_price' => 4125.00,
                'product_used' => false,
                'due_on' => '2026-12-19',
                'location_name' => 'Chika Abebe Metroloft'
            ]
        );
        EquipmentMaintenanceSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Equipment Maintenance Salon record 3 · Kwame Adebayo Metroloft · Metroloft'],
            [
                'service_name' => 'Equipment Maintenance Salon record 3 · Kwame Adebayo Metroloft · Metroloft',
                'stylist_name' => 'Kwame Adebayo Metroloft',
                'service_price' => 4149.00,
                'product_used' => true,
                'due_on' => '2026-12-20',
                'location_name' => 'Kwame Adebayo Metroloft'
            ]
        );
        EquipmentMaintenanceSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Equipment Maintenance Salon record 4 · Amina Abebe Metroloft · Metroloft'],
            [
                'service_name' => 'Equipment Maintenance Salon record 4 · Amina Abebe Metroloft · Metroloft',
                'stylist_name' => 'Amina Abebe Metroloft',
                'service_price' => 4173.00,
                'product_used' => false,
                'due_on' => '2026-12-21',
                'location_name' => 'Amina Abebe Metroloft'
            ]
        );
        EquipmentMaintenanceSalonParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Salon party 1 · Jelani Adebayo Metroloft · Metroloft'],
            [
                'account_name' => 'Equipment Maintenance Salon party 1 · Jelani Adebayo Metroloft · Metroloft',
                'contact_name' => 'Jelani Adebayo Metroloft',
                'opened_on' => '2026-12-18',
                'quantity_count' => 91,
                'approved_flag' => true,
                'renewal_on' => '2026-12-18'
            ]
        );
        EquipmentMaintenanceSalonParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Salon party 2 · Zuri Abebe Metroloft · Metroloft'],
            [
                'account_name' => 'Equipment Maintenance Salon party 2 · Zuri Abebe Metroloft · Metroloft',
                'contact_name' => 'Zuri Abebe Metroloft',
                'opened_on' => '2026-12-19',
                'quantity_count' => 6,
                'approved_flag' => false,
                'renewal_on' => '2026-12-19'
            ]
        );
        EquipmentMaintenanceSalonParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Salon party 3 · Kofi Adebayo Metroloft · Metroloft'],
            [
                'account_name' => 'Equipment Maintenance Salon party 3 · Kofi Adebayo Metroloft · Metroloft',
                'contact_name' => 'Kofi Adebayo Metroloft',
                'opened_on' => '2026-12-20',
                'quantity_count' => 11,
                'approved_flag' => true,
                'renewal_on' => '2026-12-20'
            ]
        );
        EquipmentMaintenanceSalonParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Salon party 4 · Ayo Abebe Metroloft · Metroloft'],
            [
                'account_name' => 'Equipment Maintenance Salon party 4 · Ayo Abebe Metroloft · Metroloft',
                'contact_name' => 'Ayo Abebe Metroloft',
                'opened_on' => '2026-12-21',
                'quantity_count' => 16,
                'approved_flag' => false,
                'renewal_on' => '2026-12-21'
            ]
        );
        EquipmentMaintenanceSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Equipment Maintenance Salon cash 1 · Imani Adebayo Metroloft · Metroloft'],
            [
                'payer_name' => 'Equipment Maintenance Salon cash 1 · Imani Adebayo Metroloft · Metroloft',
                'net_amount' => 4123.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-18',
                'late_fee' => 4123.00,
                'approved_flag' => true
            ]
        );
        EquipmentMaintenanceSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Equipment Maintenance Salon cash 2 · Thabo Abebe Metroloft · Metroloft'],
            [
                'payer_name' => 'Equipment Maintenance Salon cash 2 · Thabo Abebe Metroloft · Metroloft',
                'net_amount' => 4147.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-19',
                'late_fee' => 4147.00,
                'approved_flag' => false
            ]
        );
        EquipmentMaintenanceSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Equipment Maintenance Salon cash 3 · Nia Adebayo Metroloft · Metroloft'],
            [
                'payer_name' => 'Equipment Maintenance Salon cash 3 · Nia Adebayo Metroloft · Metroloft',
                'net_amount' => 4171.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-20',
                'late_fee' => 4171.00,
                'approved_flag' => true
            ]
        );
        EquipmentMaintenanceSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Equipment Maintenance Salon cash 4 · Sefu Abebe Metroloft · Metroloft'],
            [
                'payer_name' => 'Equipment Maintenance Salon cash 4 · Sefu Abebe Metroloft · Metroloft',
                'net_amount' => 4195.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-21',
                'late_fee' => 4195.00,
                'approved_flag' => false
            ]
        );
        EquipmentMaintenanceSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Equipment Maintenance Salon crew 1 · Amara Adebayo Metroloft · Metroloft'],
            [
                'role_title' => 'Equipment Maintenance Salon crew 1 · Amara Adebayo Metroloft · Metroloft',
                'hired_on' => '2026-12-18',
                'hours_week' => 91,
                'station_name' => 'Amara Adebayo Metroloft',
                'emergency_name' => 'Amara Adebayo Metroloft',
                'language_name' => 'Amara Adebayo Metroloft'
            ]
        );
        EquipmentMaintenanceSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Equipment Maintenance Salon crew 2 · Chika Abebe Metroloft · Metroloft'],
            [
                'role_title' => 'Equipment Maintenance Salon crew 2 · Chika Abebe Metroloft · Metroloft',
                'hired_on' => '2026-12-19',
                'hours_week' => 6,
                'station_name' => 'Chika Abebe Metroloft',
                'emergency_name' => 'Chika Abebe Metroloft',
                'language_name' => 'Chika Abebe Metroloft'
            ]
        );
        EquipmentMaintenanceSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Equipment Maintenance Salon crew 3 · Kwame Adebayo Metroloft · Metroloft'],
            [
                'role_title' => 'Equipment Maintenance Salon crew 3 · Kwame Adebayo Metroloft · Metroloft',
                'hired_on' => '2026-12-20',
                'hours_week' => 11,
                'station_name' => 'Kwame Adebayo Metroloft',
                'emergency_name' => 'Kwame Adebayo Metroloft',
                'language_name' => 'Kwame Adebayo Metroloft'
            ]
        );
        EquipmentMaintenanceSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Equipment Maintenance Salon crew 4 · Amina Abebe Metroloft · Metroloft'],
            [
                'role_title' => 'Equipment Maintenance Salon crew 4 · Amina Abebe Metroloft · Metroloft',
                'hired_on' => '2026-12-21',
                'hours_week' => 16,
                'station_name' => 'Amina Abebe Metroloft',
                'emergency_name' => 'Amina Abebe Metroloft',
                'language_name' => 'Amina Abebe Metroloft'
            ]
        );
        EquipmentMaintenanceSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Equipment Maintenance Salon supply 1 · Jelani Adebayo Metroloft · Metroloft'],
            [
                'item_name' => 'Equipment Maintenance Salon supply 1 · Jelani Adebayo Metroloft · Metroloft',
                'lead_days' => 91,
                'min_order' => 91,
                'contract_until' => '2026-12-18',
                'warehouse_name' => 'Jelani Adebayo Metroloft',
                'supply_note' => 'Equipment Maintenance Salon supply 1 · Jelani Adebayo Metroloft · Metroloft is a salon and wellness row for Metroloft in Casablanca, Morocco. The amount on this row is 4145.00 MAD. It belongs on the Suppliers · Equipment Maintenance Salon book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Equipment Maintenance Salon supply 2 · Zuri Abebe Metroloft · Metroloft'],
            [
                'item_name' => 'Equipment Maintenance Salon supply 2 · Zuri Abebe Metroloft · Metroloft',
                'lead_days' => 6,
                'min_order' => 6,
                'contract_until' => '2026-12-19',
                'warehouse_name' => 'Zuri Abebe Metroloft',
                'supply_note' => 'Equipment Maintenance Salon supply 2 · Zuri Abebe Metroloft · Metroloft is a salon and wellness row for Metroloft in Casablanca, Morocco. The amount on this row is 4169.00 MAD. It belongs on the Suppliers · Equipment Maintenance Salon book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Equipment Maintenance Salon supply 3 · Kofi Adebayo Metroloft · Metroloft'],
            [
                'item_name' => 'Equipment Maintenance Salon supply 3 · Kofi Adebayo Metroloft · Metroloft',
                'lead_days' => 11,
                'min_order' => 11,
                'contract_until' => '2026-12-20',
                'warehouse_name' => 'Kofi Adebayo Metroloft',
                'supply_note' => 'Equipment Maintenance Salon supply 3 · Kofi Adebayo Metroloft · Metroloft is a salon and wellness row for Metroloft in Casablanca, Morocco. The amount on this row is 4193.00 MAD. It belongs on the Suppliers · Equipment Maintenance Salon book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Equipment Maintenance Salon supply 4 · Ayo Abebe Metroloft · Metroloft'],
            [
                'item_name' => 'Equipment Maintenance Salon supply 4 · Ayo Abebe Metroloft · Metroloft',
                'lead_days' => 16,
                'min_order' => 16,
                'contract_until' => '2026-12-21',
                'warehouse_name' => 'Ayo Abebe Metroloft',
                'supply_note' => 'Equipment Maintenance Salon supply 4 · Ayo Abebe Metroloft · Metroloft is a salon and wellness row for Metroloft in Casablanca, Morocco. The amount on this row is 4217.00 MAD. It belongs on the Suppliers · Equipment Maintenance Salon book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Equipment Maintenance Salon diary 1 · Imani Adebayo Metroloft · Metroloft'],
            [
                'witness_name' => 'Equipment Maintenance Salon diary 1 · Imani Adebayo Metroloft · Metroloft',
                'attachment_ref' => 'Casablanca File reference 1',
                'next_step' => 'Casablanca Next step 1',
                'diary_note' => 'Equipment Maintenance Salon diary 1 · Imani Adebayo Metroloft · Metroloft is a salon and wellness row for Metroloft in Casablanca, Morocco. The amount on this row is 4156.00 MAD. It belongs on the Diary · Metroloft book and is not reused by another application.',
                'happened_on' => '2026-12-18',
                'closed_flag' => true
            ]
        );
        EquipmentMaintenanceSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Equipment Maintenance Salon diary 2 · Thabo Abebe Metroloft · Metroloft'],
            [
                'witness_name' => 'Equipment Maintenance Salon diary 2 · Thabo Abebe Metroloft · Metroloft',
                'attachment_ref' => 'Casablanca File reference 2',
                'next_step' => 'Casablanca Next step 2',
                'diary_note' => 'Equipment Maintenance Salon diary 2 · Thabo Abebe Metroloft · Metroloft is a salon and wellness row for Metroloft in Casablanca, Morocco. The amount on this row is 4180.00 MAD. It belongs on the Diary · Metroloft book and is not reused by another application.',
                'happened_on' => '2026-12-19',
                'closed_flag' => false
            ]
        );
        EquipmentMaintenanceSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Equipment Maintenance Salon diary 3 · Nia Adebayo Metroloft · Metroloft'],
            [
                'witness_name' => 'Equipment Maintenance Salon diary 3 · Nia Adebayo Metroloft · Metroloft',
                'attachment_ref' => 'Casablanca File reference 3',
                'next_step' => 'Casablanca Next step 3',
                'diary_note' => 'Equipment Maintenance Salon diary 3 · Nia Adebayo Metroloft · Metroloft is a salon and wellness row for Metroloft in Casablanca, Morocco. The amount on this row is 4204.00 MAD. It belongs on the Diary · Metroloft book and is not reused by another application.',
                'happened_on' => '2026-12-20',
                'closed_flag' => true
            ]
        );
        EquipmentMaintenanceSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Equipment Maintenance Salon diary 4 · Sefu Abebe Metroloft · Metroloft'],
            [
                'witness_name' => 'Equipment Maintenance Salon diary 4 · Sefu Abebe Metroloft · Metroloft',
                'attachment_ref' => 'Casablanca File reference 4',
                'next_step' => 'Casablanca Next step 4',
                'diary_note' => 'Equipment Maintenance Salon diary 4 · Sefu Abebe Metroloft · Metroloft is a salon and wellness row for Metroloft in Casablanca, Morocco. The amount on this row is 4228.00 MAD. It belongs on the Diary · Metroloft book and is not reused by another application.',
                'happened_on' => '2026-12-21',
                'closed_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'equipment-maintenance-salon-open'],
            [
                'title' => 'How Metroloft opens Equipment Maintenance Salon',
                'excerpt' => 'Metroloft\'s Equipment Maintenance Salon is the salon and wellness record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Metroloft in Casablanca runs Equipment Maintenance Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'equipment-maintenance-salon-monday'],
            [
                'title' => 'Equipment Maintenance Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Equipment Maintenance Salon, then Money · Metroloft, then Diary · Metroloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
