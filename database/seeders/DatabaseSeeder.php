<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessIntegrationRecord;
use App\Models\BusinessIntegrationParty;
use App\Models\BusinessIntegrationCash;
use App\Models\BusinessIntegrationCrew;
use App\Models\BusinessIntegrationSupply;
use App\Models\BusinessIntegrationDiary;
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
                'name' => 'Orchardpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4600000941',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-integration.test'],
            [
                'name' => 'Elena Berg Orchardpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+46000009411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-integration.test'],
            [
                'name' => 'Jonas Rossi Orchardpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+46000009412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardpoint',
            'legal_name' => 'Orchardpoint Business Integration',
            'tagline' => 'Business Integration in Stockholm',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sweden',
            'city' => 'Stockholm',
            'currency' => 'SEK',
            'address' => '1041 Drottninggatan, Stockholm, Sweden',
            'timezone' => 'Europe/Stockholm',
            'locale' => 'sv_SE',
            'company_phone' => '+4600000941',
            'company_email' => 'hello@business-integration.test',
            'whatsapp' => '4600000941',
            'service_area' => 'Stockholm, Sweden',
            'tax_name' => 'Moms',
            'tax_rate' => '25',
            'invoice_prefix' => 'ORCH-0941',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessIntegrationRecord::query()->updateOrCreate(
            ['job_title' => 'Business Integration record 1 · Elena Berg Orchardpoint · Orchardpoint'],
            [
                'job_title' => 'Business Integration record 1 · Elena Berg Orchardpoint · Orchardpoint',
                'booked_for' => '2026-12-24 08:15:00',
                'due_on' => '2026-12-24',
                'finished' => true,
                'reference_code' => 'Stockholm Reference 1',
                'owner_name' => 'Elena Berg Orchardpoint'
            ]
        );
        BusinessIntegrationRecord::query()->updateOrCreate(
            ['job_title' => 'Business Integration record 2 · Jonas Rossi Orchardpoint · Orchardpoint'],
            [
                'job_title' => 'Business Integration record 2 · Jonas Rossi Orchardpoint · Orchardpoint',
                'booked_for' => '2026-12-25 09:15:00',
                'due_on' => '2026-12-25',
                'finished' => false,
                'reference_code' => 'Stockholm Reference 2',
                'owner_name' => 'Jonas Rossi Orchardpoint'
            ]
        );
        BusinessIntegrationRecord::query()->updateOrCreate(
            ['job_title' => 'Business Integration record 3 · Ines Berg Orchardpoint · Orchardpoint'],
            [
                'job_title' => 'Business Integration record 3 · Ines Berg Orchardpoint · Orchardpoint',
                'booked_for' => '2026-12-26 10:15:00',
                'due_on' => '2026-12-26',
                'finished' => true,
                'reference_code' => 'Stockholm Reference 3',
                'owner_name' => 'Ines Berg Orchardpoint'
            ]
        );
        BusinessIntegrationRecord::query()->updateOrCreate(
            ['job_title' => 'Business Integration record 4 · Hugo Rossi Orchardpoint · Orchardpoint'],
            [
                'job_title' => 'Business Integration record 4 · Hugo Rossi Orchardpoint · Orchardpoint',
                'booked_for' => '2026-12-27 11:15:00',
                'due_on' => '2026-12-27',
                'finished' => false,
                'reference_code' => 'Stockholm Reference 4',
                'owner_name' => 'Hugo Rossi Orchardpoint'
            ]
        );
        BusinessIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Business Integration party 1 · Greta Berg Orchardpoint · Orchardpoint'],
            [
                'account_name' => 'Business Integration party 1 · Greta Berg Orchardpoint · Orchardpoint',
                'phone_no' => 'Stockholm Phone 1',
                'city_name' => 'Greta Berg Orchardpoint',
                'owner_name' => 'Greta Berg Orchardpoint',
                'handler_name' => 'Greta Berg Orchardpoint',
                'source_name' => 'Greta Berg Orchardpoint'
            ]
        );
        BusinessIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Business Integration party 2 · Luca Rossi Orchardpoint · Orchardpoint'],
            [
                'account_name' => 'Business Integration party 2 · Luca Rossi Orchardpoint · Orchardpoint',
                'phone_no' => 'Stockholm Phone 2',
                'city_name' => 'Luca Rossi Orchardpoint',
                'owner_name' => 'Luca Rossi Orchardpoint',
                'handler_name' => 'Luca Rossi Orchardpoint',
                'source_name' => 'Luca Rossi Orchardpoint'
            ]
        );
        BusinessIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Business Integration party 3 · Freya Berg Orchardpoint · Orchardpoint'],
            [
                'account_name' => 'Business Integration party 3 · Freya Berg Orchardpoint · Orchardpoint',
                'phone_no' => 'Stockholm Phone 3',
                'city_name' => 'Freya Berg Orchardpoint',
                'owner_name' => 'Freya Berg Orchardpoint',
                'handler_name' => 'Freya Berg Orchardpoint',
                'source_name' => 'Freya Berg Orchardpoint'
            ]
        );
        BusinessIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Business Integration party 4 · Mateo Rossi Orchardpoint · Orchardpoint'],
            [
                'account_name' => 'Business Integration party 4 · Mateo Rossi Orchardpoint · Orchardpoint',
                'phone_no' => 'Stockholm Phone 4',
                'city_name' => 'Mateo Rossi Orchardpoint',
                'owner_name' => 'Mateo Rossi Orchardpoint',
                'handler_name' => 'Mateo Rossi Orchardpoint',
                'source_name' => 'Mateo Rossi Orchardpoint'
            ]
        );
        BusinessIntegrationCash::query()->updateOrCreate(
            ['money_title' => 'Business Integration cash 1 · Clara Berg Orchardpoint · Orchardpoint'],
            [
                'money_title' => 'Business Integration cash 1 · Clara Berg Orchardpoint · Orchardpoint',
                'payer_name' => 'Clara Berg Orchardpoint',
                'issued_on' => '2026-12-24',
                'method_name' => 'cash',
                'currency_code' => 'Stockholm Currency 1',
                'money_note' => 'Business Integration cash 1 · Clara Berg Orchardpoint · Orchardpoint is a local business row for Orchardpoint in Stockholm, Sweden. The amount on this row is 3541.00 SEK. It belongs on the Money · Orchardpoint book and is not reused by another application.'
            ]
        );
        BusinessIntegrationCash::query()->updateOrCreate(
            ['money_title' => 'Business Integration cash 2 · Soren Rossi Orchardpoint · Orchardpoint'],
            [
                'money_title' => 'Business Integration cash 2 · Soren Rossi Orchardpoint · Orchardpoint',
                'payer_name' => 'Soren Rossi Orchardpoint',
                'issued_on' => '2026-12-25',
                'method_name' => 'card',
                'currency_code' => 'Stockholm Currency 2',
                'money_note' => 'Business Integration cash 2 · Soren Rossi Orchardpoint · Orchardpoint is a local business row for Orchardpoint in Stockholm, Sweden. The amount on this row is 3565.00 SEK. It belongs on the Money · Orchardpoint book and is not reused by another application.'
            ]
        );
        BusinessIntegrationCash::query()->updateOrCreate(
            ['money_title' => 'Business Integration cash 3 · Petra Berg Orchardpoint · Orchardpoint'],
            [
                'money_title' => 'Business Integration cash 3 · Petra Berg Orchardpoint · Orchardpoint',
                'payer_name' => 'Petra Berg Orchardpoint',
                'issued_on' => '2026-12-26',
                'method_name' => 'transfer',
                'currency_code' => 'Stockholm Currency 3',
                'money_note' => 'Business Integration cash 3 · Petra Berg Orchardpoint · Orchardpoint is a local business row for Orchardpoint in Stockholm, Sweden. The amount on this row is 3589.00 SEK. It belongs on the Money · Orchardpoint book and is not reused by another application.'
            ]
        );
        BusinessIntegrationCash::query()->updateOrCreate(
            ['money_title' => 'Business Integration cash 4 · Nolan Rossi Orchardpoint · Orchardpoint'],
            [
                'money_title' => 'Business Integration cash 4 · Nolan Rossi Orchardpoint · Orchardpoint',
                'payer_name' => 'Nolan Rossi Orchardpoint',
                'issued_on' => '2026-12-27',
                'method_name' => 'credit',
                'currency_code' => 'Stockholm Currency 4',
                'money_note' => 'Business Integration cash 4 · Nolan Rossi Orchardpoint · Orchardpoint is a local business row for Orchardpoint in Stockholm, Sweden. The amount on this row is 3613.00 SEK. It belongs on the Money · Orchardpoint book and is not reused by another application.'
            ]
        );
        BusinessIntegrationCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Integration crew 1 · Elena Berg Orchardpoint · Orchardpoint'],
            [
                'crew_name' => 'Business Integration crew 1 · Elena Berg Orchardpoint · Orchardpoint',
                'role_title' => 'Stockholm Role title 1',
                'hourly_rate' => 3552.00,
                'hired_on' => '2026-12-24',
                'active_crew' => true,
                'language_name' => 'Elena Berg Orchardpoint'
            ]
        );
        BusinessIntegrationCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Integration crew 2 · Jonas Rossi Orchardpoint · Orchardpoint'],
            [
                'crew_name' => 'Business Integration crew 2 · Jonas Rossi Orchardpoint · Orchardpoint',
                'role_title' => 'Stockholm Role title 2',
                'hourly_rate' => 3576.00,
                'hired_on' => '2026-12-25',
                'active_crew' => false,
                'language_name' => 'Jonas Rossi Orchardpoint'
            ]
        );
        BusinessIntegrationCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Integration crew 3 · Ines Berg Orchardpoint · Orchardpoint'],
            [
                'crew_name' => 'Business Integration crew 3 · Ines Berg Orchardpoint · Orchardpoint',
                'role_title' => 'Stockholm Role title 3',
                'hourly_rate' => 3600.00,
                'hired_on' => '2026-12-26',
                'active_crew' => true,
                'language_name' => 'Ines Berg Orchardpoint'
            ]
        );
        BusinessIntegrationCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Integration crew 4 · Hugo Rossi Orchardpoint · Orchardpoint'],
            [
                'crew_name' => 'Business Integration crew 4 · Hugo Rossi Orchardpoint · Orchardpoint',
                'role_title' => 'Stockholm Role title 4',
                'hourly_rate' => 3624.00,
                'hired_on' => '2026-12-27',
                'active_crew' => false,
                'language_name' => 'Hugo Rossi Orchardpoint'
            ]
        );
        BusinessIntegrationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Integration supply 1 · Greta Berg Orchardpoint · Orchardpoint'],
            [
                'supplier_name' => 'Business Integration supply 1 · Greta Berg Orchardpoint · Orchardpoint',
                'item_name' => 'Greta Berg Orchardpoint',
                'pack_qty' => 43,
                'contract_until' => '2026-12-24',
                'quality_ok' => true,
                'tax_number' => 'Stockholm Tax number 1'
            ]
        );
        BusinessIntegrationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Integration supply 2 · Luca Rossi Orchardpoint · Orchardpoint'],
            [
                'supplier_name' => 'Business Integration supply 2 · Luca Rossi Orchardpoint · Orchardpoint',
                'item_name' => 'Luca Rossi Orchardpoint',
                'pack_qty' => 48,
                'contract_until' => '2026-12-25',
                'quality_ok' => false,
                'tax_number' => 'Stockholm Tax number 2'
            ]
        );
        BusinessIntegrationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Integration supply 3 · Freya Berg Orchardpoint · Orchardpoint'],
            [
                'supplier_name' => 'Business Integration supply 3 · Freya Berg Orchardpoint · Orchardpoint',
                'item_name' => 'Freya Berg Orchardpoint',
                'pack_qty' => 53,
                'contract_until' => '2026-12-26',
                'quality_ok' => true,
                'tax_number' => 'Stockholm Tax number 3'
            ]
        );
        BusinessIntegrationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Integration supply 4 · Mateo Rossi Orchardpoint · Orchardpoint'],
            [
                'supplier_name' => 'Business Integration supply 4 · Mateo Rossi Orchardpoint · Orchardpoint',
                'item_name' => 'Mateo Rossi Orchardpoint',
                'pack_qty' => 58,
                'contract_until' => '2026-12-27',
                'quality_ok' => false,
                'tax_number' => 'Stockholm Tax number 4'
            ]
        );
        BusinessIntegrationDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Integration diary 1 · Clara Berg Orchardpoint · Orchardpoint'],
            [
                'entry_title' => 'Business Integration diary 1 · Clara Berg Orchardpoint · Orchardpoint',
                'happened_on' => '2026-12-24',
                'location_name' => 'Clara Berg Orchardpoint',
                'severity' => 'info',
                'witness_name' => 'Clara Berg Orchardpoint',
                'next_step' => 'Stockholm Next step 1'
            ]
        );
        BusinessIntegrationDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Integration diary 2 · Soren Rossi Orchardpoint · Orchardpoint'],
            [
                'entry_title' => 'Business Integration diary 2 · Soren Rossi Orchardpoint · Orchardpoint',
                'happened_on' => '2026-12-25',
                'location_name' => 'Soren Rossi Orchardpoint',
                'severity' => 'watch',
                'witness_name' => 'Soren Rossi Orchardpoint',
                'next_step' => 'Stockholm Next step 2'
            ]
        );
        BusinessIntegrationDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Integration diary 3 · Petra Berg Orchardpoint · Orchardpoint'],
            [
                'entry_title' => 'Business Integration diary 3 · Petra Berg Orchardpoint · Orchardpoint',
                'happened_on' => '2026-12-26',
                'location_name' => 'Petra Berg Orchardpoint',
                'severity' => 'act',
                'witness_name' => 'Petra Berg Orchardpoint',
                'next_step' => 'Stockholm Next step 3'
            ]
        );
        BusinessIntegrationDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Integration diary 4 · Nolan Rossi Orchardpoint · Orchardpoint'],
            [
                'entry_title' => 'Business Integration diary 4 · Nolan Rossi Orchardpoint · Orchardpoint',
                'happened_on' => '2026-12-27',
                'location_name' => 'Nolan Rossi Orchardpoint',
                'severity' => 'stop',
                'witness_name' => 'Nolan Rossi Orchardpoint',
                'next_step' => 'Stockholm Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-integration-open'],
            [
                'title' => 'How Orchardpoint opens Business Integration',
                'excerpt' => 'Open Orchardpoint when the desk in Stockholm needs Business Integration handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Orchardpoint in Stockholm runs Business Integration from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-integration-monday'],
            [
                'title' => 'Business Integration Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Integration, then Money · Orchardpoint, then Diary · Orchardpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
