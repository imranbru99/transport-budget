<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TransportBudgetRecord;
use App\Models\TransportBudgetParty;
use App\Models\TransportBudgetCash;
use App\Models\TransportBudgetCrew;
use App\Models\TransportBudgetSupply;
use App\Models\TransportBudgetDiary;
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
                'name' => 'Amberline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000463',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@transport-budget.test'],
            [
                'name' => 'Amina Chowdhury Amberline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000004631',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@transport-budget.test'],
            [
                'name' => 'Yusuf Ahmed Amberline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000004632',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberline',
            'legal_name' => 'Amberline Transport Budget',
            'tagline' => 'Transport Budget in Karachi',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '563 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000463',
            'company_email' => 'hello@transport-budget.test',
            'whatsapp' => '9200000463',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'AMBE-0463',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TransportBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Transport Budget record 1 · Amina Chowdhury Amberline · Amberline'],
            [
                'budget_name' => 'Transport Budget record 1 · Amina Chowdhury Amberline · Amberline',
                'period_label' => 'Karachi Period 1',
                'actual_amt' => 4037.00,
                'trip_cost' => 4037.00,
                'money_amount' => 4037.00,
                'approved_flag' => true
            ]
        );
        TransportBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Transport Budget record 2 · Yusuf Ahmed Amberline · Amberline'],
            [
                'budget_name' => 'Transport Budget record 2 · Yusuf Ahmed Amberline · Amberline',
                'period_label' => 'Karachi Period 2',
                'actual_amt' => 4061.00,
                'trip_cost' => 4061.00,
                'money_amount' => 4061.00,
                'approved_flag' => false
            ]
        );
        TransportBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Transport Budget record 3 · Noor Chowdhury Amberline · Amberline'],
            [
                'budget_name' => 'Transport Budget record 3 · Noor Chowdhury Amberline · Amberline',
                'period_label' => 'Karachi Period 3',
                'actual_amt' => 4085.00,
                'trip_cost' => 4085.00,
                'money_amount' => 4085.00,
                'approved_flag' => true
            ]
        );
        TransportBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Transport Budget record 4 · Farid Ahmed Amberline · Amberline'],
            [
                'budget_name' => 'Transport Budget record 4 · Farid Ahmed Amberline · Amberline',
                'period_label' => 'Karachi Period 4',
                'actual_amt' => 4109.00,
                'trip_cost' => 4109.00,
                'money_amount' => 4109.00,
                'approved_flag' => false
            ]
        );
        TransportBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Transport Budget party 1 · Hana Chowdhury Amberline · Amberline'],
            [
                'account_name' => 'Transport Budget party 1 · Hana Chowdhury Amberline · Amberline',
                'contact_name' => 'Hana Chowdhury Amberline',
                'credit_ok' => true,
                'reference_code' => 'Karachi Reference 1',
                'approved_flag' => true,
                'sequence_no' => 15
            ]
        );
        TransportBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Transport Budget party 2 · Imran Ahmed Amberline · Amberline'],
            [
                'account_name' => 'Transport Budget party 2 · Imran Ahmed Amberline · Amberline',
                'contact_name' => 'Imran Ahmed Amberline',
                'credit_ok' => false,
                'reference_code' => 'Karachi Reference 2',
                'approved_flag' => false,
                'sequence_no' => 20
            ]
        );
        TransportBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Transport Budget party 3 · Sadia Chowdhury Amberline · Amberline'],
            [
                'account_name' => 'Transport Budget party 3 · Sadia Chowdhury Amberline · Amberline',
                'contact_name' => 'Sadia Chowdhury Amberline',
                'credit_ok' => true,
                'reference_code' => 'Karachi Reference 3',
                'approved_flag' => true,
                'sequence_no' => 25
            ]
        );
        TransportBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Transport Budget party 4 · Rahim Ahmed Amberline · Amberline'],
            [
                'account_name' => 'Transport Budget party 4 · Rahim Ahmed Amberline · Amberline',
                'contact_name' => 'Rahim Ahmed Amberline',
                'credit_ok' => false,
                'reference_code' => 'Karachi Reference 4',
                'approved_flag' => false,
                'sequence_no' => 30
            ]
        );
        TransportBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Transport Budget cash 1 · Lamia Chowdhury Amberline · Amberline'],
            [
                'money_title' => 'Transport Budget cash 1 · Lamia Chowdhury Amberline · Amberline',
                'payer_name' => 'Lamia Chowdhury Amberline',
                'issued_on' => '2026-12-05',
                'net_amount' => 4059.00,
                'chase_on' => '2026-12-05',
                'late_fee' => 4059.00
            ]
        );
        TransportBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Transport Budget cash 2 · Kabir Ahmed Amberline · Amberline'],
            [
                'money_title' => 'Transport Budget cash 2 · Kabir Ahmed Amberline · Amberline',
                'payer_name' => 'Kabir Ahmed Amberline',
                'issued_on' => '2026-12-06',
                'net_amount' => 4083.00,
                'chase_on' => '2026-12-06',
                'late_fee' => 4083.00
            ]
        );
        TransportBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Transport Budget cash 3 · Nusrat Chowdhury Amberline · Amberline'],
            [
                'money_title' => 'Transport Budget cash 3 · Nusrat Chowdhury Amberline · Amberline',
                'payer_name' => 'Nusrat Chowdhury Amberline',
                'issued_on' => '2026-12-07',
                'net_amount' => 4107.00,
                'chase_on' => '2026-12-07',
                'late_fee' => 4107.00
            ]
        );
        TransportBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Transport Budget cash 4 · Tariq Ahmed Amberline · Amberline'],
            [
                'money_title' => 'Transport Budget cash 4 · Tariq Ahmed Amberline · Amberline',
                'payer_name' => 'Tariq Ahmed Amberline',
                'issued_on' => '2026-12-08',
                'net_amount' => 4131.00,
                'chase_on' => '2026-12-08',
                'late_fee' => 4131.00
            ]
        );
        TransportBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Budget crew 1 · Amina Chowdhury Amberline · Amberline'],
            [
                'crew_name' => 'Transport Budget crew 1 · Amina Chowdhury Amberline · Amberline',
                'role_title' => 'Karachi Role title 1',
                'shift_name' => 'open',
                'station_name' => 'Amina Chowdhury Amberline',
                'review_on' => '2026-12-05',
                'emergency_name' => 'Amina Chowdhury Amberline'
            ]
        );
        TransportBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Budget crew 2 · Yusuf Ahmed Amberline · Amberline'],
            [
                'crew_name' => 'Transport Budget crew 2 · Yusuf Ahmed Amberline · Amberline',
                'role_title' => 'Karachi Role title 2',
                'shift_name' => 'mid',
                'station_name' => 'Yusuf Ahmed Amberline',
                'review_on' => '2026-12-06',
                'emergency_name' => 'Yusuf Ahmed Amberline'
            ]
        );
        TransportBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Budget crew 3 · Noor Chowdhury Amberline · Amberline'],
            [
                'crew_name' => 'Transport Budget crew 3 · Noor Chowdhury Amberline · Amberline',
                'role_title' => 'Karachi Role title 3',
                'shift_name' => 'close',
                'station_name' => 'Noor Chowdhury Amberline',
                'review_on' => '2026-12-07',
                'emergency_name' => 'Noor Chowdhury Amberline'
            ]
        );
        TransportBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Budget crew 4 · Farid Ahmed Amberline · Amberline'],
            [
                'crew_name' => 'Transport Budget crew 4 · Farid Ahmed Amberline · Amberline',
                'role_title' => 'Karachi Role title 4',
                'shift_name' => 'night',
                'station_name' => 'Farid Ahmed Amberline',
                'review_on' => '2026-12-08',
                'emergency_name' => 'Farid Ahmed Amberline'
            ]
        );
        TransportBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Budget supply 1 · Hana Chowdhury Amberline · Amberline'],
            [
                'supplier_name' => 'Transport Budget supply 1 · Hana Chowdhury Amberline · Amberline',
                'item_name' => 'Hana Chowdhury Amberline',
                'pack_qty' => 15,
                'lead_days' => 15,
                'min_order' => 15,
                'currency_code' => 'Karachi Currency 1'
            ]
        );
        TransportBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Budget supply 2 · Imran Ahmed Amberline · Amberline'],
            [
                'supplier_name' => 'Transport Budget supply 2 · Imran Ahmed Amberline · Amberline',
                'item_name' => 'Imran Ahmed Amberline',
                'pack_qty' => 20,
                'lead_days' => 20,
                'min_order' => 20,
                'currency_code' => 'Karachi Currency 2'
            ]
        );
        TransportBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Budget supply 3 · Sadia Chowdhury Amberline · Amberline'],
            [
                'supplier_name' => 'Transport Budget supply 3 · Sadia Chowdhury Amberline · Amberline',
                'item_name' => 'Sadia Chowdhury Amberline',
                'pack_qty' => 25,
                'lead_days' => 25,
                'min_order' => 25,
                'currency_code' => 'Karachi Currency 3'
            ]
        );
        TransportBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Budget supply 4 · Rahim Ahmed Amberline · Amberline'],
            [
                'supplier_name' => 'Transport Budget supply 4 · Rahim Ahmed Amberline · Amberline',
                'item_name' => 'Rahim Ahmed Amberline',
                'pack_qty' => 30,
                'lead_days' => 30,
                'min_order' => 30,
                'currency_code' => 'Karachi Currency 4'
            ]
        );
        TransportBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Budget diary 1 · Lamia Chowdhury Amberline · Amberline'],
            [
                'entry_title' => 'Transport Budget diary 1 · Lamia Chowdhury Amberline · Amberline',
                'happened_on' => '2026-12-05',
                'owner_name' => 'Lamia Chowdhury Amberline',
                'minutes_spent' => 15,
                'next_step' => 'Karachi Next step 1',
                'diary_note' => 'Transport Budget diary 1 · Lamia Chowdhury Amberline · Amberline is a transport row for Amberline in Karachi, Pakistan. The amount on this row is 4092.00 PKR. It belongs on the Diary · Amberline book and is not reused by another application.'
            ]
        );
        TransportBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Budget diary 2 · Kabir Ahmed Amberline · Amberline'],
            [
                'entry_title' => 'Transport Budget diary 2 · Kabir Ahmed Amberline · Amberline',
                'happened_on' => '2026-12-06',
                'owner_name' => 'Kabir Ahmed Amberline',
                'minutes_spent' => 20,
                'next_step' => 'Karachi Next step 2',
                'diary_note' => 'Transport Budget diary 2 · Kabir Ahmed Amberline · Amberline is a transport row for Amberline in Karachi, Pakistan. The amount on this row is 4116.00 PKR. It belongs on the Diary · Amberline book and is not reused by another application.'
            ]
        );
        TransportBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Budget diary 3 · Nusrat Chowdhury Amberline · Amberline'],
            [
                'entry_title' => 'Transport Budget diary 3 · Nusrat Chowdhury Amberline · Amberline',
                'happened_on' => '2026-12-07',
                'owner_name' => 'Nusrat Chowdhury Amberline',
                'minutes_spent' => 25,
                'next_step' => 'Karachi Next step 3',
                'diary_note' => 'Transport Budget diary 3 · Nusrat Chowdhury Amberline · Amberline is a transport row for Amberline in Karachi, Pakistan. The amount on this row is 4140.00 PKR. It belongs on the Diary · Amberline book and is not reused by another application.'
            ]
        );
        TransportBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Budget diary 4 · Tariq Ahmed Amberline · Amberline'],
            [
                'entry_title' => 'Transport Budget diary 4 · Tariq Ahmed Amberline · Amberline',
                'happened_on' => '2026-12-08',
                'owner_name' => 'Tariq Ahmed Amberline',
                'minutes_spent' => 30,
                'next_step' => 'Karachi Next step 4',
                'diary_note' => 'Transport Budget diary 4 · Tariq Ahmed Amberline · Amberline is a transport row for Amberline in Karachi, Pakistan. The amount on this row is 4164.00 PKR. It belongs on the Diary · Amberline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'transport-budget-open'],
            [
                'title' => 'How Amberline opens Transport Budget',
                'excerpt' => 'Amberline\'s Transport Budget is the transport record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Amberline in Karachi runs Transport Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'transport-budget-monday'],
            [
                'title' => 'Transport Budget Monday checklist',
                'category' => 'transport',
                'body' => 'Open Transport Budget, then Money · Amberline, then Diary · Amberline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
