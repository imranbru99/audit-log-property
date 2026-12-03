<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AuditLogPropertyRecord;
use App\Models\AuditLogPropertyParty;
use App\Models\AuditLogPropertyCash;
use App\Models\AuditLogPropertyCrew;
use App\Models\AuditLogPropertySupply;
use App\Models\AuditLogPropertyDiary;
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
                'name' => 'Lanterntable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000438',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@audit-log-property.test'],
            [
                'name' => 'Omar Khan Lanterntable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000004381',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@audit-log-property.test'],
            [
                'name' => 'Layla Nasser Lanterntable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000004382',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanterntable',
            'legal_name' => 'Lanterntable Audit Log Property',
            'tagline' => 'Audit Log Property in Istanbul',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '538 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000438',
            'company_email' => 'hello@audit-log-property.test',
            'whatsapp' => '9000000438',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'LANT-0438',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AuditLogPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Audit Log Property record 1 · Omar Khan Lanterntable · Lanterntable'],
            [
                'property_code' => 'Audit Log Property record 1 · Omar Khan Lanterntable · Lanterntable',
                'address_line' => 'Istanbul Address 1',
                'available_on' => '2026-12-07',
                'keys_ready' => true,
                'due_on' => '2026-12-07',
                'approved_flag' => true
            ]
        );
        AuditLogPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Audit Log Property record 2 · Layla Nasser Lanterntable · Lanterntable'],
            [
                'property_code' => 'Audit Log Property record 2 · Layla Nasser Lanterntable · Lanterntable',
                'address_line' => 'Istanbul Address 2',
                'available_on' => '2026-12-08',
                'keys_ready' => false,
                'due_on' => '2026-12-08',
                'approved_flag' => false
            ]
        );
        AuditLogPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Audit Log Property record 3 · Hassan Khan Lanterntable · Lanterntable'],
            [
                'property_code' => 'Audit Log Property record 3 · Hassan Khan Lanterntable · Lanterntable',
                'address_line' => 'Istanbul Address 3',
                'available_on' => '2026-12-09',
                'keys_ready' => true,
                'due_on' => '2026-12-09',
                'approved_flag' => true
            ]
        );
        AuditLogPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Audit Log Property record 4 · Yara Nasser Lanterntable · Lanterntable'],
            [
                'property_code' => 'Audit Log Property record 4 · Yara Nasser Lanterntable · Lanterntable',
                'address_line' => 'Istanbul Address 4',
                'available_on' => '2026-12-10',
                'keys_ready' => false,
                'due_on' => '2026-12-10',
                'approved_flag' => false
            ]
        );
        AuditLogPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Property party 1 · Karim Khan Lanterntable · Lanterntable'],
            [
                'account_name' => 'Audit Log Property party 1 · Karim Khan Lanterntable · Lanterntable',
                'contact_name' => 'Karim Khan Lanterntable',
                'since_on' => '2026-12-07',
                'window_end' => '2026-12-07 08:15:00',
                'balance_due' => 3573.00,
                'condition_note' => 'Audit Log Property party 1 · Karim Khan Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3573.00 TRY. It belongs on the Accounts · Audit Log Property book and is not reused by another application.'
            ]
        );
        AuditLogPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Property party 2 · Hiba Nasser Lanterntable · Lanterntable'],
            [
                'account_name' => 'Audit Log Property party 2 · Hiba Nasser Lanterntable · Lanterntable',
                'contact_name' => 'Hiba Nasser Lanterntable',
                'since_on' => '2026-12-08',
                'window_end' => '2026-12-08 09:15:00',
                'balance_due' => 3597.00,
                'condition_note' => 'Audit Log Property party 2 · Hiba Nasser Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3597.00 TRY. It belongs on the Accounts · Audit Log Property book and is not reused by another application.'
            ]
        );
        AuditLogPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Property party 3 · Samir Khan Lanterntable · Lanterntable'],
            [
                'account_name' => 'Audit Log Property party 3 · Samir Khan Lanterntable · Lanterntable',
                'contact_name' => 'Samir Khan Lanterntable',
                'since_on' => '2026-12-09',
                'window_end' => '2026-12-09 10:15:00',
                'balance_due' => 3621.00,
                'condition_note' => 'Audit Log Property party 3 · Samir Khan Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3621.00 TRY. It belongs on the Accounts · Audit Log Property book and is not reused by another application.'
            ]
        );
        AuditLogPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Audit Log Property party 4 · Dina Nasser Lanterntable · Lanterntable'],
            [
                'account_name' => 'Audit Log Property party 4 · Dina Nasser Lanterntable · Lanterntable',
                'contact_name' => 'Dina Nasser Lanterntable',
                'since_on' => '2026-12-10',
                'window_end' => '2026-12-10 11:15:00',
                'balance_due' => 3645.00,
                'condition_note' => 'Audit Log Property party 4 · Dina Nasser Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3645.00 TRY. It belongs on the Accounts · Audit Log Property book and is not reused by another application.'
            ]
        );
        AuditLogPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Audit Log Property cash 1 · Rashid Khan Lanterntable · Lanterntable'],
            [
                'currency_code' => 'Audit Log Property cash 1 · Rashid Khan Lanterntable · Lanterntable',
                'late_fee' => 3584.00,
                'tax_amount' => 3584.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-07'
            ]
        );
        AuditLogPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Audit Log Property cash 2 · Salma Nasser Lanterntable · Lanterntable'],
            [
                'currency_code' => 'Audit Log Property cash 2 · Salma Nasser Lanterntable · Lanterntable',
                'late_fee' => 3608.00,
                'tax_amount' => 3608.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-08'
            ]
        );
        AuditLogPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Audit Log Property cash 3 · Farid Khan Lanterntable · Lanterntable'],
            [
                'currency_code' => 'Audit Log Property cash 3 · Farid Khan Lanterntable · Lanterntable',
                'late_fee' => 3632.00,
                'tax_amount' => 3632.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-09'
            ]
        );
        AuditLogPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Audit Log Property cash 4 · Amira Nasser Lanterntable · Lanterntable'],
            [
                'currency_code' => 'Audit Log Property cash 4 · Amira Nasser Lanterntable · Lanterntable',
                'late_fee' => 3656.00,
                'tax_amount' => 3656.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-10'
            ]
        );
        AuditLogPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Audit Log Property crew 1 · Omar Khan Lanterntable · Lanterntable'],
            [
                'station_name' => 'Audit Log Property crew 1 · Omar Khan Lanterntable · Lanterntable',
                'review_on' => '2026-12-07',
                'emergency_name' => 'Omar Khan Lanterntable',
                'language_name' => 'Omar Khan Lanterntable',
                'hours_week' => 80,
                'active_crew' => true
            ]
        );
        AuditLogPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Audit Log Property crew 2 · Layla Nasser Lanterntable · Lanterntable'],
            [
                'station_name' => 'Audit Log Property crew 2 · Layla Nasser Lanterntable · Lanterntable',
                'review_on' => '2026-12-08',
                'emergency_name' => 'Layla Nasser Lanterntable',
                'language_name' => 'Layla Nasser Lanterntable',
                'hours_week' => 85,
                'active_crew' => false
            ]
        );
        AuditLogPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Audit Log Property crew 3 · Hassan Khan Lanterntable · Lanterntable'],
            [
                'station_name' => 'Audit Log Property crew 3 · Hassan Khan Lanterntable · Lanterntable',
                'review_on' => '2026-12-09',
                'emergency_name' => 'Hassan Khan Lanterntable',
                'language_name' => 'Hassan Khan Lanterntable',
                'hours_week' => 90,
                'active_crew' => true
            ]
        );
        AuditLogPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Audit Log Property crew 4 · Yara Nasser Lanterntable · Lanterntable'],
            [
                'station_name' => 'Audit Log Property crew 4 · Yara Nasser Lanterntable · Lanterntable',
                'review_on' => '2026-12-10',
                'emergency_name' => 'Yara Nasser Lanterntable',
                'language_name' => 'Yara Nasser Lanterntable',
                'hours_week' => 5,
                'active_crew' => false
            ]
        );
        AuditLogPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Audit Log Property supply 1 · Karim Khan Lanterntable · Lanterntable'],
            [
                'contact_name' => 'Audit Log Property supply 1 · Karim Khan Lanterntable · Lanterntable',
                'contract_until' => '2026-12-07',
                'supply_note' => 'Audit Log Property supply 1 · Karim Khan Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3606.00 TRY. It belongs on the Suppliers · Audit Log Property book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 1',
                'currency_code' => 'Istanbul Currency 1',
                'preferred' => true
            ]
        );
        AuditLogPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Audit Log Property supply 2 · Hiba Nasser Lanterntable · Lanterntable'],
            [
                'contact_name' => 'Audit Log Property supply 2 · Hiba Nasser Lanterntable · Lanterntable',
                'contract_until' => '2026-12-08',
                'supply_note' => 'Audit Log Property supply 2 · Hiba Nasser Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3630.00 TRY. It belongs on the Suppliers · Audit Log Property book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 2',
                'currency_code' => 'Istanbul Currency 2',
                'preferred' => false
            ]
        );
        AuditLogPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Audit Log Property supply 3 · Samir Khan Lanterntable · Lanterntable'],
            [
                'contact_name' => 'Audit Log Property supply 3 · Samir Khan Lanterntable · Lanterntable',
                'contract_until' => '2026-12-09',
                'supply_note' => 'Audit Log Property supply 3 · Samir Khan Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3654.00 TRY. It belongs on the Suppliers · Audit Log Property book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 3',
                'currency_code' => 'Istanbul Currency 3',
                'preferred' => true
            ]
        );
        AuditLogPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Audit Log Property supply 4 · Dina Nasser Lanterntable · Lanterntable'],
            [
                'contact_name' => 'Audit Log Property supply 4 · Dina Nasser Lanterntable · Lanterntable',
                'contract_until' => '2026-12-10',
                'supply_note' => 'Audit Log Property supply 4 · Dina Nasser Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3678.00 TRY. It belongs on the Suppliers · Audit Log Property book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 4',
                'currency_code' => 'Istanbul Currency 4',
                'preferred' => false
            ]
        );
        AuditLogPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Property diary 1 · Rashid Khan Lanterntable · Lanterntable'],
            [
                'entry_title' => 'Audit Log Property diary 1 · Rashid Khan Lanterntable · Lanterntable',
                'happened_on' => '2026-12-07',
                'happened_at' => '2026-12-07 08:15:00',
                'location_name' => 'Rashid Khan Lanterntable',
                'closed_flag' => true,
                'entry_body' => 'Audit Log Property diary 1 · Rashid Khan Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3617.00 TRY. It belongs on the Diary · Lanterntable book and is not reused by another application.'
            ]
        );
        AuditLogPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Property diary 2 · Salma Nasser Lanterntable · Lanterntable'],
            [
                'entry_title' => 'Audit Log Property diary 2 · Salma Nasser Lanterntable · Lanterntable',
                'happened_on' => '2026-12-08',
                'happened_at' => '2026-12-08 09:15:00',
                'location_name' => 'Salma Nasser Lanterntable',
                'closed_flag' => false,
                'entry_body' => 'Audit Log Property diary 2 · Salma Nasser Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3641.00 TRY. It belongs on the Diary · Lanterntable book and is not reused by another application.'
            ]
        );
        AuditLogPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Property diary 3 · Farid Khan Lanterntable · Lanterntable'],
            [
                'entry_title' => 'Audit Log Property diary 3 · Farid Khan Lanterntable · Lanterntable',
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 10:15:00',
                'location_name' => 'Farid Khan Lanterntable',
                'closed_flag' => true,
                'entry_body' => 'Audit Log Property diary 3 · Farid Khan Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3665.00 TRY. It belongs on the Diary · Lanterntable book and is not reused by another application.'
            ]
        );
        AuditLogPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Property diary 4 · Amira Nasser Lanterntable · Lanterntable'],
            [
                'entry_title' => 'Audit Log Property diary 4 · Amira Nasser Lanterntable · Lanterntable',
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 11:15:00',
                'location_name' => 'Amira Nasser Lanterntable',
                'closed_flag' => false,
                'entry_body' => 'Audit Log Property diary 4 · Amira Nasser Lanterntable · Lanterntable is a real estate row for Lanterntable in Istanbul, Turkey. The amount on this row is 3689.00 TRY. It belongs on the Diary · Lanterntable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'audit-log-property-open'],
            [
                'title' => 'How Lanterntable opens Audit Log Property',
                'excerpt' => 'Istanbul is where Lanterntable put Audit Log Property. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Lanterntable in Istanbul runs Audit Log Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'audit-log-property-monday'],
            [
                'title' => 'Audit Log Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Audit Log Property, then Money · Lanterntable, then Diary · Lanterntable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
