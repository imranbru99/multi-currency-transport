<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiCurrencyTransportRecord;
use App\Models\MultiCurrencyTransportParty;
use App\Models\MultiCurrencyTransportCash;
use App\Models\MultiCurrencyTransportCrew;
use App\Models\MultiCurrencyTransportSupply;
use App\Models\MultiCurrencyTransportDiary;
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
                'name' => 'Sableline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000495',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-currency-transport.test'],
            [
                'name' => 'Hana Tan Sableline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000004951',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-currency-transport.test'],
            [
                'name' => 'Kenji Pham Sableline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000004952',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sableline',
            'legal_name' => 'Sableline Multi Currency Transport',
            'tagline' => 'Multi Currency Transport in Osaka',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '595 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000495',
            'company_email' => 'hello@multi-currency-transport.test',
            'whatsapp' => '8100000495',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'SABL-0495',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiCurrencyTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Multi Currency Transport record 1 · Hana Tan Sableline · Sableline'],
            [
                'unit_code' => 'Multi Currency Transport record 1 · Hana Tan Sableline · Sableline',
                'plate_no' => 'Osaka Plate 1',
                'delivered' => true,
                'due_on' => '2026-12-10',
                'external_ref' => 'Osaka External reference 1',
                'sequence_no' => 47
            ]
        );
        MultiCurrencyTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Multi Currency Transport record 2 · Kenji Pham Sableline · Sableline'],
            [
                'unit_code' => 'Multi Currency Transport record 2 · Kenji Pham Sableline · Sableline',
                'plate_no' => 'Osaka Plate 2',
                'delivered' => false,
                'due_on' => '2026-12-11',
                'external_ref' => 'Osaka External reference 2',
                'sequence_no' => 52
            ]
        );
        MultiCurrencyTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Multi Currency Transport record 3 · Mei Tan Sableline · Sableline'],
            [
                'unit_code' => 'Multi Currency Transport record 3 · Mei Tan Sableline · Sableline',
                'plate_no' => 'Osaka Plate 3',
                'delivered' => true,
                'due_on' => '2026-12-12',
                'external_ref' => 'Osaka External reference 3',
                'sequence_no' => 57
            ]
        );
        MultiCurrencyTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Multi Currency Transport record 4 · Sora Pham Sableline · Sableline'],
            [
                'unit_code' => 'Multi Currency Transport record 4 · Sora Pham Sableline · Sableline',
                'plate_no' => 'Osaka Plate 4',
                'delivered' => false,
                'due_on' => '2026-12-13',
                'external_ref' => 'Osaka External reference 4',
                'sequence_no' => 62
            ]
        );
        MultiCurrencyTransportParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Transport party 1 · Minh Tan Sableline · Sableline'],
            [
                'account_name' => 'Multi Currency Transport party 1 · Minh Tan Sableline · Sableline',
                'contact_name' => 'Minh Tan Sableline',
                'credit_ok' => true,
                'channel_name' => 'Minh Tan Sableline',
                'quantity_count' => 47,
                'approved_flag' => true
            ]
        );
        MultiCurrencyTransportParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Transport party 2 · Aya Pham Sableline · Sableline'],
            [
                'account_name' => 'Multi Currency Transport party 2 · Aya Pham Sableline · Sableline',
                'contact_name' => 'Aya Pham Sableline',
                'credit_ok' => false,
                'channel_name' => 'Aya Pham Sableline',
                'quantity_count' => 52,
                'approved_flag' => false
            ]
        );
        MultiCurrencyTransportParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Transport party 3 · Wei Tan Sableline · Sableline'],
            [
                'account_name' => 'Multi Currency Transport party 3 · Wei Tan Sableline · Sableline',
                'contact_name' => 'Wei Tan Sableline',
                'credit_ok' => true,
                'channel_name' => 'Wei Tan Sableline',
                'quantity_count' => 57,
                'approved_flag' => true
            ]
        );
        MultiCurrencyTransportParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Transport party 4 · Haruto Pham Sableline · Sableline'],
            [
                'account_name' => 'Multi Currency Transport party 4 · Haruto Pham Sableline · Sableline',
                'contact_name' => 'Haruto Pham Sableline',
                'credit_ok' => false,
                'channel_name' => 'Haruto Pham Sableline',
                'quantity_count' => 62,
                'approved_flag' => false
            ]
        );
        MultiCurrencyTransportCash::query()->updateOrCreate(
            ['money_title' => 'Multi Currency Transport cash 1 · Linh Tan Sableline · Sableline'],
            [
                'money_title' => 'Multi Currency Transport cash 1 · Linh Tan Sableline · Sableline',
                'payer_name' => 'Linh Tan Sableline',
                'net_amount' => 4667.00,
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'late_fee' => 4667.00
            ]
        );
        MultiCurrencyTransportCash::query()->updateOrCreate(
            ['money_title' => 'Multi Currency Transport cash 2 · Jiwoo Pham Sableline · Sableline'],
            [
                'money_title' => 'Multi Currency Transport cash 2 · Jiwoo Pham Sableline · Sableline',
                'payer_name' => 'Jiwoo Pham Sableline',
                'net_amount' => 4691.00,
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'late_fee' => 4691.00
            ]
        );
        MultiCurrencyTransportCash::query()->updateOrCreate(
            ['money_title' => 'Multi Currency Transport cash 3 · An Tan Sableline · Sableline'],
            [
                'money_title' => 'Multi Currency Transport cash 3 · An Tan Sableline · Sableline',
                'payer_name' => 'An Tan Sableline',
                'net_amount' => 4715.00,
                'chase_on' => '2026-12-12',
                'receipt_sent' => true,
                'late_fee' => 4715.00
            ]
        );
        MultiCurrencyTransportCash::query()->updateOrCreate(
            ['money_title' => 'Multi Currency Transport cash 4 · Riku Pham Sableline · Sableline'],
            [
                'money_title' => 'Multi Currency Transport cash 4 · Riku Pham Sableline · Sableline',
                'payer_name' => 'Riku Pham Sableline',
                'net_amount' => 4739.00,
                'chase_on' => '2026-12-13',
                'receipt_sent' => false,
                'late_fee' => 4739.00
            ]
        );
        MultiCurrencyTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Currency Transport crew 1 · Hana Tan Sableline · Sableline'],
            [
                'crew_name' => 'Multi Currency Transport crew 1 · Hana Tan Sableline · Sableline',
                'role_title' => 'Osaka Role title 1',
                'hired_on' => '2026-12-10',
                'overtime_ok' => true,
                'badge_code' => 'Osaka Badge 1',
                'language_name' => 'Hana Tan Sableline'
            ]
        );
        MultiCurrencyTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Currency Transport crew 2 · Kenji Pham Sableline · Sableline'],
            [
                'crew_name' => 'Multi Currency Transport crew 2 · Kenji Pham Sableline · Sableline',
                'role_title' => 'Osaka Role title 2',
                'hired_on' => '2026-12-11',
                'overtime_ok' => false,
                'badge_code' => 'Osaka Badge 2',
                'language_name' => 'Kenji Pham Sableline'
            ]
        );
        MultiCurrencyTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Currency Transport crew 3 · Mei Tan Sableline · Sableline'],
            [
                'crew_name' => 'Multi Currency Transport crew 3 · Mei Tan Sableline · Sableline',
                'role_title' => 'Osaka Role title 3',
                'hired_on' => '2026-12-12',
                'overtime_ok' => true,
                'badge_code' => 'Osaka Badge 3',
                'language_name' => 'Mei Tan Sableline'
            ]
        );
        MultiCurrencyTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Currency Transport crew 4 · Sora Pham Sableline · Sableline'],
            [
                'crew_name' => 'Multi Currency Transport crew 4 · Sora Pham Sableline · Sableline',
                'role_title' => 'Osaka Role title 4',
                'hired_on' => '2026-12-13',
                'overtime_ok' => false,
                'badge_code' => 'Osaka Badge 4',
                'language_name' => 'Sora Pham Sableline'
            ]
        );
        MultiCurrencyTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Transport supply 1 · Minh Tan Sableline · Sableline'],
            [
                'supplier_name' => 'Multi Currency Transport supply 1 · Minh Tan Sableline · Sableline',
                'item_name' => 'Minh Tan Sableline',
                'preferred' => true,
                'contract_until' => '2026-12-10',
                'quality_ok' => true,
                'currency_code' => 'Osaka Currency 1'
            ]
        );
        MultiCurrencyTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Transport supply 2 · Aya Pham Sableline · Sableline'],
            [
                'supplier_name' => 'Multi Currency Transport supply 2 · Aya Pham Sableline · Sableline',
                'item_name' => 'Aya Pham Sableline',
                'preferred' => false,
                'contract_until' => '2026-12-11',
                'quality_ok' => false,
                'currency_code' => 'Osaka Currency 2'
            ]
        );
        MultiCurrencyTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Transport supply 3 · Wei Tan Sableline · Sableline'],
            [
                'supplier_name' => 'Multi Currency Transport supply 3 · Wei Tan Sableline · Sableline',
                'item_name' => 'Wei Tan Sableline',
                'preferred' => true,
                'contract_until' => '2026-12-12',
                'quality_ok' => true,
                'currency_code' => 'Osaka Currency 3'
            ]
        );
        MultiCurrencyTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Transport supply 4 · Haruto Pham Sableline · Sableline'],
            [
                'supplier_name' => 'Multi Currency Transport supply 4 · Haruto Pham Sableline · Sableline',
                'item_name' => 'Haruto Pham Sableline',
                'preferred' => false,
                'contract_until' => '2026-12-13',
                'quality_ok' => false,
                'currency_code' => 'Osaka Currency 4'
            ]
        );
        MultiCurrencyTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Transport diary 1 · Linh Tan Sableline · Sableline'],
            [
                'entry_title' => 'Multi Currency Transport diary 1 · Linh Tan Sableline · Sableline',
                'happened_at' => '2026-12-10 08:15:00',
                'owner_name' => 'Linh Tan Sableline',
                'location_name' => 'Linh Tan Sableline',
                'attachment_ref' => 'Osaka File reference 1',
                'diary_note' => 'Multi Currency Transport diary 1 · Linh Tan Sableline · Sableline is a transport row for Sableline in Osaka, Japan. The amount on this row is 4700.00 JPY. It belongs on the Diary · Sableline book and is not reused by another application.'
            ]
        );
        MultiCurrencyTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Transport diary 2 · Jiwoo Pham Sableline · Sableline'],
            [
                'entry_title' => 'Multi Currency Transport diary 2 · Jiwoo Pham Sableline · Sableline',
                'happened_at' => '2026-12-11 09:15:00',
                'owner_name' => 'Jiwoo Pham Sableline',
                'location_name' => 'Jiwoo Pham Sableline',
                'attachment_ref' => 'Osaka File reference 2',
                'diary_note' => 'Multi Currency Transport diary 2 · Jiwoo Pham Sableline · Sableline is a transport row for Sableline in Osaka, Japan. The amount on this row is 4724.00 JPY. It belongs on the Diary · Sableline book and is not reused by another application.'
            ]
        );
        MultiCurrencyTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Transport diary 3 · An Tan Sableline · Sableline'],
            [
                'entry_title' => 'Multi Currency Transport diary 3 · An Tan Sableline · Sableline',
                'happened_at' => '2026-12-12 10:15:00',
                'owner_name' => 'An Tan Sableline',
                'location_name' => 'An Tan Sableline',
                'attachment_ref' => 'Osaka File reference 3',
                'diary_note' => 'Multi Currency Transport diary 3 · An Tan Sableline · Sableline is a transport row for Sableline in Osaka, Japan. The amount on this row is 4748.00 JPY. It belongs on the Diary · Sableline book and is not reused by another application.'
            ]
        );
        MultiCurrencyTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Transport diary 4 · Riku Pham Sableline · Sableline'],
            [
                'entry_title' => 'Multi Currency Transport diary 4 · Riku Pham Sableline · Sableline',
                'happened_at' => '2026-12-13 11:15:00',
                'owner_name' => 'Riku Pham Sableline',
                'location_name' => 'Riku Pham Sableline',
                'attachment_ref' => 'Osaka File reference 4',
                'diary_note' => 'Multi Currency Transport diary 4 · Riku Pham Sableline · Sableline is a transport row for Sableline in Osaka, Japan. The amount on this row is 4772.00 JPY. It belongs on the Diary · Sableline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-currency-transport-open'],
            [
                'title' => 'How Sableline opens Multi Currency Transport',
                'excerpt' => 'Sableline\'s Multi Currency Transport is the transport record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Sableline in Osaka runs Multi Currency Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-currency-transport-monday'],
            [
                'title' => 'Multi Currency Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Multi Currency Transport, then Money · Sableline, then Diary · Sableline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
