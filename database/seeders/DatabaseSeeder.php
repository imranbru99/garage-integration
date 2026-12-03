<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageIntegrationRecord;
use App\Models\GarageIntegrationParty;
use App\Models\GarageIntegrationCash;
use App\Models\GarageIntegrationCrew;
use App\Models\GarageIntegrationSupply;
use App\Models\GarageIntegrationDiary;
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
                'name' => 'Velvetbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2000000764',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-integration.test'],
            [
                'name' => 'Omar Hassan Velvetbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+20000007641',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-integration.test'],
            [
                'name' => 'Layla Aziz Velvetbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+20000007642',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetbarn',
            'legal_name' => 'Velvetbarn Garage Integration',
            'tagline' => 'Garage Integration in Cairo',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Egypt',
            'city' => 'Cairo',
            'currency' => 'EGP',
            'address' => '864 Talaat Harb, Cairo, Egypt',
            'timezone' => 'Africa/Cairo',
            'locale' => 'ar_EG',
            'company_phone' => '+2000000764',
            'company_email' => 'hello@garage-integration.test',
            'whatsapp' => '2000000764',
            'service_area' => 'Cairo, Egypt',
            'tax_name' => 'VAT',
            'tax_rate' => '14',
            'invoice_prefix' => 'VELV-0764',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageIntegrationRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Integration record 1 · Omar Hassan Velvetbarn · Velvetbarn'],
            [
                'job_card' => 'Garage Integration record 1 · Omar Hassan Velvetbarn · Velvetbarn',
                'plate_no' => 'Cairo Plate 1',
                'due_on' => '2026-12-09',
                'handler_name' => 'Omar Hassan Velvetbarn',
                'window_start' => '2026-12-09 08:15:00',
                'renewal_on' => '2026-12-09'
            ]
        );
        GarageIntegrationRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Integration record 2 · Layla Aziz Velvetbarn · Velvetbarn'],
            [
                'job_card' => 'Garage Integration record 2 · Layla Aziz Velvetbarn · Velvetbarn',
                'plate_no' => 'Cairo Plate 2',
                'due_on' => '2026-12-10',
                'handler_name' => 'Layla Aziz Velvetbarn',
                'window_start' => '2026-12-10 09:15:00',
                'renewal_on' => '2026-12-10'
            ]
        );
        GarageIntegrationRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Integration record 3 · Hassan Hassan Velvetbarn · Velvetbarn'],
            [
                'job_card' => 'Garage Integration record 3 · Hassan Hassan Velvetbarn · Velvetbarn',
                'plate_no' => 'Cairo Plate 3',
                'due_on' => '2026-12-11',
                'handler_name' => 'Hassan Hassan Velvetbarn',
                'window_start' => '2026-12-11 10:15:00',
                'renewal_on' => '2026-12-11'
            ]
        );
        GarageIntegrationRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Integration record 4 · Yara Aziz Velvetbarn · Velvetbarn'],
            [
                'job_card' => 'Garage Integration record 4 · Yara Aziz Velvetbarn · Velvetbarn',
                'plate_no' => 'Cairo Plate 4',
                'due_on' => '2026-12-12',
                'handler_name' => 'Yara Aziz Velvetbarn',
                'window_start' => '2026-12-12 11:15:00',
                'renewal_on' => '2026-12-12'
            ]
        );
        GarageIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Garage Integration party 1 · Karim Hassan Velvetbarn · Velvetbarn'],
            [
                'account_name' => 'Garage Integration party 1 · Karim Hassan Velvetbarn · Velvetbarn',
                'contact_name' => 'Karim Hassan Velvetbarn',
                'due_on' => '2026-12-09',
                'balance_due' => 167.00,
                'external_ref' => 'Cairo External reference 1',
                'source_name' => 'Karim Hassan Velvetbarn'
            ]
        );
        GarageIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Garage Integration party 2 · Hiba Aziz Velvetbarn · Velvetbarn'],
            [
                'account_name' => 'Garage Integration party 2 · Hiba Aziz Velvetbarn · Velvetbarn',
                'contact_name' => 'Hiba Aziz Velvetbarn',
                'due_on' => '2026-12-10',
                'balance_due' => 191.00,
                'external_ref' => 'Cairo External reference 2',
                'source_name' => 'Hiba Aziz Velvetbarn'
            ]
        );
        GarageIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Garage Integration party 3 · Samir Hassan Velvetbarn · Velvetbarn'],
            [
                'account_name' => 'Garage Integration party 3 · Samir Hassan Velvetbarn · Velvetbarn',
                'contact_name' => 'Samir Hassan Velvetbarn',
                'due_on' => '2026-12-11',
                'balance_due' => 215.00,
                'external_ref' => 'Cairo External reference 3',
                'source_name' => 'Samir Hassan Velvetbarn'
            ]
        );
        GarageIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Garage Integration party 4 · Dina Aziz Velvetbarn · Velvetbarn'],
            [
                'account_name' => 'Garage Integration party 4 · Dina Aziz Velvetbarn · Velvetbarn',
                'contact_name' => 'Dina Aziz Velvetbarn',
                'due_on' => '2026-12-12',
                'balance_due' => 239.00,
                'external_ref' => 'Cairo External reference 4',
                'source_name' => 'Dina Aziz Velvetbarn'
            ]
        );
        GarageIntegrationCash::query()->updateOrCreate(
            ['reference_code' => 'Garage Integration cash 1 · Rashid Hassan Velvetbarn · Velvetbarn'],
            [
                'reference_code' => 'Garage Integration cash 1 · Rashid Hassan Velvetbarn · Velvetbarn',
                'money_note' => 'Garage Integration cash 1 · Rashid Hassan Velvetbarn · Velvetbarn is a automotive row for Velvetbarn in Cairo, Egypt. The amount on this row is 178.00 EGP. It belongs on the Money · Velvetbarn book and is not reused by another application.',
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'tax_amount' => 178.00,
                'money_state' => 'draft'
            ]
        );
        GarageIntegrationCash::query()->updateOrCreate(
            ['reference_code' => 'Garage Integration cash 2 · Salma Aziz Velvetbarn · Velvetbarn'],
            [
                'reference_code' => 'Garage Integration cash 2 · Salma Aziz Velvetbarn · Velvetbarn',
                'money_note' => 'Garage Integration cash 2 · Salma Aziz Velvetbarn · Velvetbarn is a automotive row for Velvetbarn in Cairo, Egypt. The amount on this row is 202.00 EGP. It belongs on the Money · Velvetbarn book and is not reused by another application.',
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'tax_amount' => 202.00,
                'money_state' => 'sent'
            ]
        );
        GarageIntegrationCash::query()->updateOrCreate(
            ['reference_code' => 'Garage Integration cash 3 · Farid Hassan Velvetbarn · Velvetbarn'],
            [
                'reference_code' => 'Garage Integration cash 3 · Farid Hassan Velvetbarn · Velvetbarn',
                'money_note' => 'Garage Integration cash 3 · Farid Hassan Velvetbarn · Velvetbarn is a automotive row for Velvetbarn in Cairo, Egypt. The amount on this row is 226.00 EGP. It belongs on the Money · Velvetbarn book and is not reused by another application.',
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'tax_amount' => 226.00,
                'money_state' => 'partial'
            ]
        );
        GarageIntegrationCash::query()->updateOrCreate(
            ['reference_code' => 'Garage Integration cash 4 · Amira Aziz Velvetbarn · Velvetbarn'],
            [
                'reference_code' => 'Garage Integration cash 4 · Amira Aziz Velvetbarn · Velvetbarn',
                'money_note' => 'Garage Integration cash 4 · Amira Aziz Velvetbarn · Velvetbarn is a automotive row for Velvetbarn in Cairo, Egypt. The amount on this row is 250.00 EGP. It belongs on the Money · Velvetbarn book and is not reused by another application.',
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'tax_amount' => 250.00,
                'money_state' => 'paid'
            ]
        );
        GarageIntegrationCrew::query()->updateOrCreate(
            ['emergency_name' => 'Garage Integration crew 1 · Omar Hassan Velvetbarn · Velvetbarn'],
            [
                'emergency_name' => 'Garage Integration crew 1 · Omar Hassan Velvetbarn · Velvetbarn',
                'shift_name' => 'open',
                'hourly_rate' => 189.00,
                'hours_week' => 46,
                'review_on' => '2026-12-09',
                'overtime_ok' => true
            ]
        );
        GarageIntegrationCrew::query()->updateOrCreate(
            ['emergency_name' => 'Garage Integration crew 2 · Layla Aziz Velvetbarn · Velvetbarn'],
            [
                'emergency_name' => 'Garage Integration crew 2 · Layla Aziz Velvetbarn · Velvetbarn',
                'shift_name' => 'mid',
                'hourly_rate' => 213.00,
                'hours_week' => 51,
                'review_on' => '2026-12-10',
                'overtime_ok' => false
            ]
        );
        GarageIntegrationCrew::query()->updateOrCreate(
            ['emergency_name' => 'Garage Integration crew 3 · Hassan Hassan Velvetbarn · Velvetbarn'],
            [
                'emergency_name' => 'Garage Integration crew 3 · Hassan Hassan Velvetbarn · Velvetbarn',
                'shift_name' => 'close',
                'hourly_rate' => 237.00,
                'hours_week' => 56,
                'review_on' => '2026-12-11',
                'overtime_ok' => true
            ]
        );
        GarageIntegrationCrew::query()->updateOrCreate(
            ['emergency_name' => 'Garage Integration crew 4 · Yara Aziz Velvetbarn · Velvetbarn'],
            [
                'emergency_name' => 'Garage Integration crew 4 · Yara Aziz Velvetbarn · Velvetbarn',
                'shift_name' => 'night',
                'hourly_rate' => 261.00,
                'hours_week' => 61,
                'review_on' => '2026-12-12',
                'overtime_ok' => false
            ]
        );
        GarageIntegrationSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Integration supply 1 · Karim Hassan Velvetbarn · Velvetbarn'],
            [
                'sku_code' => 'Garage Integration supply 1 · Karim Hassan Velvetbarn · Velvetbarn',
                'pack_qty' => 46,
                'contract_until' => '2026-12-09',
                'quality_ok' => true,
                'warehouse_name' => 'Karim Hassan Velvetbarn',
                'currency_code' => 'Cairo Currency 1'
            ]
        );
        GarageIntegrationSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Integration supply 2 · Hiba Aziz Velvetbarn · Velvetbarn'],
            [
                'sku_code' => 'Garage Integration supply 2 · Hiba Aziz Velvetbarn · Velvetbarn',
                'pack_qty' => 51,
                'contract_until' => '2026-12-10',
                'quality_ok' => false,
                'warehouse_name' => 'Hiba Aziz Velvetbarn',
                'currency_code' => 'Cairo Currency 2'
            ]
        );
        GarageIntegrationSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Integration supply 3 · Samir Hassan Velvetbarn · Velvetbarn'],
            [
                'sku_code' => 'Garage Integration supply 3 · Samir Hassan Velvetbarn · Velvetbarn',
                'pack_qty' => 56,
                'contract_until' => '2026-12-11',
                'quality_ok' => true,
                'warehouse_name' => 'Samir Hassan Velvetbarn',
                'currency_code' => 'Cairo Currency 3'
            ]
        );
        GarageIntegrationSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Integration supply 4 · Dina Aziz Velvetbarn · Velvetbarn'],
            [
                'sku_code' => 'Garage Integration supply 4 · Dina Aziz Velvetbarn · Velvetbarn',
                'pack_qty' => 61,
                'contract_until' => '2026-12-12',
                'quality_ok' => false,
                'warehouse_name' => 'Dina Aziz Velvetbarn',
                'currency_code' => 'Cairo Currency 4'
            ]
        );
        GarageIntegrationDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Integration diary 1 · Rashid Hassan Velvetbarn · Velvetbarn'],
            [
                'location_name' => 'Garage Integration diary 1 · Rashid Hassan Velvetbarn · Velvetbarn',
                'follow_up_on' => '2026-12-09',
                'cost_impact' => 211.00,
                'next_step' => 'Cairo Next step 1',
                'diary_note' => 'Garage Integration diary 1 · Rashid Hassan Velvetbarn · Velvetbarn is a automotive row for Velvetbarn in Cairo, Egypt. The amount on this row is 211.00 EGP. It belongs on the Diary · Velvetbarn book and is not reused by another application.',
                'happened_at' => '2026-12-09 08:15:00'
            ]
        );
        GarageIntegrationDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Integration diary 2 · Salma Aziz Velvetbarn · Velvetbarn'],
            [
                'location_name' => 'Garage Integration diary 2 · Salma Aziz Velvetbarn · Velvetbarn',
                'follow_up_on' => '2026-12-10',
                'cost_impact' => 235.00,
                'next_step' => 'Cairo Next step 2',
                'diary_note' => 'Garage Integration diary 2 · Salma Aziz Velvetbarn · Velvetbarn is a automotive row for Velvetbarn in Cairo, Egypt. The amount on this row is 235.00 EGP. It belongs on the Diary · Velvetbarn book and is not reused by another application.',
                'happened_at' => '2026-12-10 09:15:00'
            ]
        );
        GarageIntegrationDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Integration diary 3 · Farid Hassan Velvetbarn · Velvetbarn'],
            [
                'location_name' => 'Garage Integration diary 3 · Farid Hassan Velvetbarn · Velvetbarn',
                'follow_up_on' => '2026-12-11',
                'cost_impact' => 259.00,
                'next_step' => 'Cairo Next step 3',
                'diary_note' => 'Garage Integration diary 3 · Farid Hassan Velvetbarn · Velvetbarn is a automotive row for Velvetbarn in Cairo, Egypt. The amount on this row is 259.00 EGP. It belongs on the Diary · Velvetbarn book and is not reused by another application.',
                'happened_at' => '2026-12-11 10:15:00'
            ]
        );
        GarageIntegrationDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Integration diary 4 · Amira Aziz Velvetbarn · Velvetbarn'],
            [
                'location_name' => 'Garage Integration diary 4 · Amira Aziz Velvetbarn · Velvetbarn',
                'follow_up_on' => '2026-12-12',
                'cost_impact' => 283.00,
                'next_step' => 'Cairo Next step 4',
                'diary_note' => 'Garage Integration diary 4 · Amira Aziz Velvetbarn · Velvetbarn is a automotive row for Velvetbarn in Cairo, Egypt. The amount on this row is 283.00 EGP. It belongs on the Diary · Velvetbarn book and is not reused by another application.',
                'happened_at' => '2026-12-12 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-integration-open'],
            [
                'title' => 'How Velvetbarn opens Garage Integration',
                'excerpt' => 'Garage Integration at Velvetbarn is how a Cairo garage opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Velvetbarn in Cairo runs Garage Integration from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-integration-monday'],
            [
                'title' => 'Garage Integration Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage Integration, then Money · Velvetbarn, then Diary · Velvetbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
