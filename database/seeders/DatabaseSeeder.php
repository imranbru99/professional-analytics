<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalAnalyticsRecord;
use App\Models\ProfessionalAnalyticsParty;
use App\Models\ProfessionalAnalyticsCash;
use App\Models\ProfessionalAnalyticsCrew;
use App\Models\ProfessionalAnalyticsSupply;
use App\Models\ProfessionalAnalyticsDiary;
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
                'name' => 'Primegate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3900000617',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-analytics.test'],
            [
                'name' => 'Elena Vogel Primegate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+39000006171',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-analytics.test'],
            [
                'name' => 'Jonas Novak Primegate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+39000006172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primegate',
            'legal_name' => 'Primegate Professional Analytics',
            'tagline' => 'Professional Analytics in Rome',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Italy',
            'city' => 'Rome',
            'currency' => 'EUR',
            'address' => '717 Via del Corso, Rome, Italy',
            'timezone' => 'Europe/Rome',
            'locale' => 'it_IT',
            'company_phone' => '+3900000617',
            'company_email' => 'hello@professional-analytics.test',
            'whatsapp' => '3900000617',
            'service_area' => 'Rome, Italy',
            'tax_name' => 'IVA',
            'tax_rate' => '22',
            'invoice_prefix' => 'PRIM-0617',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalAnalyticsRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Analytics record 1 · Elena Vogel Primegate · Primegate'],
            [
                'matter_code' => 'Professional Analytics record 1 · Elena Vogel Primegate · Primegate',
                'client_name' => 'Elena Vogel Primegate',
                'window_start' => '2026-12-24 08:15:00',
                'balance_due' => 2163.00,
                'external_ref' => 'Rome External reference 1',
                'source_name' => 'Elena Vogel Primegate'
            ]
        );
        ProfessionalAnalyticsRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Analytics record 2 · Jonas Novak Primegate · Primegate'],
            [
                'matter_code' => 'Professional Analytics record 2 · Jonas Novak Primegate · Primegate',
                'client_name' => 'Jonas Novak Primegate',
                'window_start' => '2026-12-25 09:15:00',
                'balance_due' => 2187.00,
                'external_ref' => 'Rome External reference 2',
                'source_name' => 'Jonas Novak Primegate'
            ]
        );
        ProfessionalAnalyticsRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Analytics record 3 · Ines Vogel Primegate · Primegate'],
            [
                'matter_code' => 'Professional Analytics record 3 · Ines Vogel Primegate · Primegate',
                'client_name' => 'Ines Vogel Primegate',
                'window_start' => '2026-12-26 10:15:00',
                'balance_due' => 2211.00,
                'external_ref' => 'Rome External reference 3',
                'source_name' => 'Ines Vogel Primegate'
            ]
        );
        ProfessionalAnalyticsRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Analytics record 4 · Hugo Novak Primegate · Primegate'],
            [
                'matter_code' => 'Professional Analytics record 4 · Hugo Novak Primegate · Primegate',
                'client_name' => 'Hugo Novak Primegate',
                'window_start' => '2026-12-27 11:15:00',
                'balance_due' => 2235.00,
                'external_ref' => 'Rome External reference 4',
                'source_name' => 'Hugo Novak Primegate'
            ]
        );
        ProfessionalAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Professional Analytics party 1 · Greta Vogel Primegate · Primegate'],
            [
                'account_name' => 'Professional Analytics party 1 · Greta Vogel Primegate · Primegate',
                'contact_name' => 'Greta Vogel Primegate',
                'reference_code' => 'Rome Reference 1',
                'priority_band' => 'low',
                'balance_due' => 2174.00,
                'sequence_no' => 79
            ]
        );
        ProfessionalAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Professional Analytics party 2 · Luca Novak Primegate · Primegate'],
            [
                'account_name' => 'Professional Analytics party 2 · Luca Novak Primegate · Primegate',
                'contact_name' => 'Luca Novak Primegate',
                'reference_code' => 'Rome Reference 2',
                'priority_band' => 'normal',
                'balance_due' => 2198.00,
                'sequence_no' => 84
            ]
        );
        ProfessionalAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Professional Analytics party 3 · Freya Vogel Primegate · Primegate'],
            [
                'account_name' => 'Professional Analytics party 3 · Freya Vogel Primegate · Primegate',
                'contact_name' => 'Freya Vogel Primegate',
                'reference_code' => 'Rome Reference 3',
                'priority_band' => 'high',
                'balance_due' => 2222.00,
                'sequence_no' => 89
            ]
        );
        ProfessionalAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Professional Analytics party 4 · Mateo Novak Primegate · Primegate'],
            [
                'account_name' => 'Professional Analytics party 4 · Mateo Novak Primegate · Primegate',
                'contact_name' => 'Mateo Novak Primegate',
                'reference_code' => 'Rome Reference 4',
                'priority_band' => 'urgent',
                'balance_due' => 2246.00,
                'sequence_no' => 4
            ]
        );
        ProfessionalAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Professional Analytics cash 1 · Clara Vogel Primegate · Primegate'],
            [
                'money_title' => 'Professional Analytics cash 1 · Clara Vogel Primegate · Primegate',
                'tax_amount' => 2185.00,
                'reference_code' => 'Rome Reference 1',
                'receipt_sent' => true,
                'currency_code' => 'Rome Currency 1',
                'late_fee' => 2185.00
            ]
        );
        ProfessionalAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Professional Analytics cash 2 · Soren Novak Primegate · Primegate'],
            [
                'money_title' => 'Professional Analytics cash 2 · Soren Novak Primegate · Primegate',
                'tax_amount' => 2209.00,
                'reference_code' => 'Rome Reference 2',
                'receipt_sent' => false,
                'currency_code' => 'Rome Currency 2',
                'late_fee' => 2209.00
            ]
        );
        ProfessionalAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Professional Analytics cash 3 · Petra Vogel Primegate · Primegate'],
            [
                'money_title' => 'Professional Analytics cash 3 · Petra Vogel Primegate · Primegate',
                'tax_amount' => 2233.00,
                'reference_code' => 'Rome Reference 3',
                'receipt_sent' => true,
                'currency_code' => 'Rome Currency 3',
                'late_fee' => 2233.00
            ]
        );
        ProfessionalAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Professional Analytics cash 4 · Nolan Novak Primegate · Primegate'],
            [
                'money_title' => 'Professional Analytics cash 4 · Nolan Novak Primegate · Primegate',
                'tax_amount' => 2257.00,
                'reference_code' => 'Rome Reference 4',
                'receipt_sent' => false,
                'currency_code' => 'Rome Currency 4',
                'late_fee' => 2257.00
            ]
        );
        ProfessionalAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Analytics crew 1 · Elena Vogel Primegate · Primegate'],
            [
                'crew_name' => 'Professional Analytics crew 1 · Elena Vogel Primegate · Primegate',
                'hours_week' => 79,
                'skill_name' => 'Elena Vogel Primegate',
                'overtime_ok' => true,
                'emergency_name' => 'Elena Vogel Primegate',
                'language_name' => 'Elena Vogel Primegate'
            ]
        );
        ProfessionalAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Analytics crew 2 · Jonas Novak Primegate · Primegate'],
            [
                'crew_name' => 'Professional Analytics crew 2 · Jonas Novak Primegate · Primegate',
                'hours_week' => 84,
                'skill_name' => 'Jonas Novak Primegate',
                'overtime_ok' => false,
                'emergency_name' => 'Jonas Novak Primegate',
                'language_name' => 'Jonas Novak Primegate'
            ]
        );
        ProfessionalAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Analytics crew 3 · Ines Vogel Primegate · Primegate'],
            [
                'crew_name' => 'Professional Analytics crew 3 · Ines Vogel Primegate · Primegate',
                'hours_week' => 89,
                'skill_name' => 'Ines Vogel Primegate',
                'overtime_ok' => true,
                'emergency_name' => 'Ines Vogel Primegate',
                'language_name' => 'Ines Vogel Primegate'
            ]
        );
        ProfessionalAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Analytics crew 4 · Hugo Novak Primegate · Primegate'],
            [
                'crew_name' => 'Professional Analytics crew 4 · Hugo Novak Primegate · Primegate',
                'hours_week' => 4,
                'skill_name' => 'Hugo Novak Primegate',
                'overtime_ok' => false,
                'emergency_name' => 'Hugo Novak Primegate',
                'language_name' => 'Hugo Novak Primegate'
            ]
        );
        ProfessionalAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Analytics supply 1 · Greta Vogel Primegate · Primegate'],
            [
                'supplier_name' => 'Professional Analytics supply 1 · Greta Vogel Primegate · Primegate',
                'min_order' => 79,
                'contract_until' => '2026-12-24',
                'warehouse_name' => 'Greta Vogel Primegate',
                'supply_note' => 'Professional Analytics supply 1 · Greta Vogel Primegate · Primegate is a professional services row for Primegate in Rome, Italy. The amount on this row is 2207.00 EUR. It belongs on the Suppliers · Professional Analytics book and is not reused by another application.',
                'tax_number' => 'Rome Tax number 1'
            ]
        );
        ProfessionalAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Analytics supply 2 · Luca Novak Primegate · Primegate'],
            [
                'supplier_name' => 'Professional Analytics supply 2 · Luca Novak Primegate · Primegate',
                'min_order' => 84,
                'contract_until' => '2026-12-25',
                'warehouse_name' => 'Luca Novak Primegate',
                'supply_note' => 'Professional Analytics supply 2 · Luca Novak Primegate · Primegate is a professional services row for Primegate in Rome, Italy. The amount on this row is 2231.00 EUR. It belongs on the Suppliers · Professional Analytics book and is not reused by another application.',
                'tax_number' => 'Rome Tax number 2'
            ]
        );
        ProfessionalAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Analytics supply 3 · Freya Vogel Primegate · Primegate'],
            [
                'supplier_name' => 'Professional Analytics supply 3 · Freya Vogel Primegate · Primegate',
                'min_order' => 89,
                'contract_until' => '2026-12-26',
                'warehouse_name' => 'Freya Vogel Primegate',
                'supply_note' => 'Professional Analytics supply 3 · Freya Vogel Primegate · Primegate is a professional services row for Primegate in Rome, Italy. The amount on this row is 2255.00 EUR. It belongs on the Suppliers · Professional Analytics book and is not reused by another application.',
                'tax_number' => 'Rome Tax number 3'
            ]
        );
        ProfessionalAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Analytics supply 4 · Mateo Novak Primegate · Primegate'],
            [
                'supplier_name' => 'Professional Analytics supply 4 · Mateo Novak Primegate · Primegate',
                'min_order' => 4,
                'contract_until' => '2026-12-27',
                'warehouse_name' => 'Mateo Novak Primegate',
                'supply_note' => 'Professional Analytics supply 4 · Mateo Novak Primegate · Primegate is a professional services row for Primegate in Rome, Italy. The amount on this row is 2279.00 EUR. It belongs on the Suppliers · Professional Analytics book and is not reused by another application.',
                'tax_number' => 'Rome Tax number 4'
            ]
        );
        ProfessionalAnalyticsDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Analytics diary 1 · Clara Vogel Primegate · Primegate'],
            [
                'owner_name' => 'Professional Analytics diary 1 · Clara Vogel Primegate · Primegate',
                'closed_flag' => true,
                'witness_name' => 'Clara Vogel Primegate',
                'minutes_spent' => 79,
                'happened_on' => '2026-12-24',
                'happened_at' => '2026-12-24 08:15:00'
            ]
        );
        ProfessionalAnalyticsDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Analytics diary 2 · Soren Novak Primegate · Primegate'],
            [
                'owner_name' => 'Professional Analytics diary 2 · Soren Novak Primegate · Primegate',
                'closed_flag' => false,
                'witness_name' => 'Soren Novak Primegate',
                'minutes_spent' => 84,
                'happened_on' => '2026-12-25',
                'happened_at' => '2026-12-25 09:15:00'
            ]
        );
        ProfessionalAnalyticsDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Analytics diary 3 · Petra Vogel Primegate · Primegate'],
            [
                'owner_name' => 'Professional Analytics diary 3 · Petra Vogel Primegate · Primegate',
                'closed_flag' => true,
                'witness_name' => 'Petra Vogel Primegate',
                'minutes_spent' => 89,
                'happened_on' => '2026-12-26',
                'happened_at' => '2026-12-26 10:15:00'
            ]
        );
        ProfessionalAnalyticsDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Analytics diary 4 · Nolan Novak Primegate · Primegate'],
            [
                'owner_name' => 'Professional Analytics diary 4 · Nolan Novak Primegate · Primegate',
                'closed_flag' => false,
                'witness_name' => 'Nolan Novak Primegate',
                'minutes_spent' => 4,
                'happened_on' => '2026-12-27',
                'happened_at' => '2026-12-27 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-analytics-open'],
            [
                'title' => 'How Primegate opens Professional Analytics',
                'excerpt' => 'Professional Analytics is the operating desk Primegate uses in Rome for professional services work: customers, stock, money, and the people on the office.',
                'body' => 'Primegate in Rome runs Professional Analytics from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-analytics-monday'],
            [
                'title' => 'Professional Analytics Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Analytics, then Money · Primegate, then Diary · Primegate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
