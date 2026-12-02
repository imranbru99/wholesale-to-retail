<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleToRetailRecord;
use App\Models\WholesaleToRetailParty;
use App\Models\WholesaleToRetailCash;
use App\Models\WholesaleToRetailCrew;
use App\Models\WholesaleToRetailSupply;
use App\Models\WholesaleToRetailDiary;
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
                'name' => 'Willowlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000049',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-to-retail.test'],
            [
                'name' => 'Amina Begum Willowlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000000491',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-to-retail.test'],
            [
                'name' => 'Yusuf Islam Willowlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000000492',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowlane',
            'legal_name' => 'Willowlane Wholesale to Retail',
            'tagline' => 'Wholesale to Retail in Karachi',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '149 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000049',
            'company_email' => 'hello@wholesale-to-retail.test',
            'whatsapp' => '9200000049',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'WILL-0049',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleToRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Wholesale to Retail record 1 · Amina Begum · Willowlane'],
            [
                'counter_name' => 'Wholesale to Retail record 1 · Amina Begum · Willowlane',
                'sku_code' => 'Karachi SKU 1',
                'aisle_code' => 'Karachi Aisle 1',
                'taxable_item' => true,
                'owner_name' => 'Amina Begum',
                'sequence_no' => 51
            ]
        );
        WholesaleToRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Wholesale to Retail record 2 · Yusuf Islam · Willowlane'],
            [
                'counter_name' => 'Wholesale to Retail record 2 · Yusuf Islam · Willowlane',
                'sku_code' => 'Karachi SKU 2',
                'aisle_code' => 'Karachi Aisle 2',
                'taxable_item' => false,
                'owner_name' => 'Yusuf Islam',
                'sequence_no' => 56
            ]
        );
        WholesaleToRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Wholesale to Retail record 3 · Noor Begum · Willowlane'],
            [
                'counter_name' => 'Wholesale to Retail record 3 · Noor Begum · Willowlane',
                'sku_code' => 'Karachi SKU 3',
                'aisle_code' => 'Karachi Aisle 3',
                'taxable_item' => true,
                'owner_name' => 'Noor Begum',
                'sequence_no' => 61
            ]
        );
        WholesaleToRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Wholesale to Retail record 4 · Farid Islam · Willowlane'],
            [
                'counter_name' => 'Wholesale to Retail record 4 · Farid Islam · Willowlane',
                'sku_code' => 'Karachi SKU 4',
                'aisle_code' => 'Karachi Aisle 4',
                'taxable_item' => false,
                'owner_name' => 'Farid Islam',
                'sequence_no' => 66
            ]
        );
        WholesaleToRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Wholesale to Retail party 1 · Hana Begum · Willowlane'],
            [
                'shopper_name' => 'Wholesale to Retail party 1 · Hana Begum · Willowlane',
                'loyalty_code' => 'Karachi Loyalty code 1',
                'visit_count' => 51,
                'preferred_aisle' => 'Karachi Preferred aisle 1',
                'approved_flag' => true,
                'condition_note' => 'Wholesale to Retail party 1 · Hana Begum · Willowlane is a retail row for Willowlane in Karachi, Pakistan. The amount on this row is 982.00 PKR. It belongs on the Accounts · Wholesale to Retail book and is not reused by another application.'
            ]
        );
        WholesaleToRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Wholesale to Retail party 2 · Imran Islam · Willowlane'],
            [
                'shopper_name' => 'Wholesale to Retail party 2 · Imran Islam · Willowlane',
                'loyalty_code' => 'Karachi Loyalty code 2',
                'visit_count' => 56,
                'preferred_aisle' => 'Karachi Preferred aisle 2',
                'approved_flag' => false,
                'condition_note' => 'Wholesale to Retail party 2 · Imran Islam · Willowlane is a retail row for Willowlane in Karachi, Pakistan. The amount on this row is 1006.00 PKR. It belongs on the Accounts · Wholesale to Retail book and is not reused by another application.'
            ]
        );
        WholesaleToRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Wholesale to Retail party 3 · Sadia Begum · Willowlane'],
            [
                'shopper_name' => 'Wholesale to Retail party 3 · Sadia Begum · Willowlane',
                'loyalty_code' => 'Karachi Loyalty code 3',
                'visit_count' => 61,
                'preferred_aisle' => 'Karachi Preferred aisle 3',
                'approved_flag' => true,
                'condition_note' => 'Wholesale to Retail party 3 · Sadia Begum · Willowlane is a retail row for Willowlane in Karachi, Pakistan. The amount on this row is 1030.00 PKR. It belongs on the Accounts · Wholesale to Retail book and is not reused by another application.'
            ]
        );
        WholesaleToRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Wholesale to Retail party 4 · Rahim Islam · Willowlane'],
            [
                'shopper_name' => 'Wholesale to Retail party 4 · Rahim Islam · Willowlane',
                'loyalty_code' => 'Karachi Loyalty code 4',
                'visit_count' => 66,
                'preferred_aisle' => 'Karachi Preferred aisle 4',
                'approved_flag' => false,
                'condition_note' => 'Wholesale to Retail party 4 · Rahim Islam · Willowlane is a retail row for Willowlane in Karachi, Pakistan. The amount on this row is 1054.00 PKR. It belongs on the Accounts · Wholesale to Retail book and is not reused by another application.'
            ]
        );
        WholesaleToRetailCash::query()->updateOrCreate(
            ['money_title' => 'Wholesale to Retail cash 1 · Lamia Begum · Willowlane'],
            [
                'money_title' => 'Wholesale to Retail cash 1 · Lamia Begum · Willowlane',
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'tax_amount' => 993.00,
                'money_state' => 'draft',
                'approved_flag' => true
            ]
        );
        WholesaleToRetailCash::query()->updateOrCreate(
            ['money_title' => 'Wholesale to Retail cash 2 · Kabir Islam · Willowlane'],
            [
                'money_title' => 'Wholesale to Retail cash 2 · Kabir Islam · Willowlane',
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'tax_amount' => 1017.00,
                'money_state' => 'sent',
                'approved_flag' => false
            ]
        );
        WholesaleToRetailCash::query()->updateOrCreate(
            ['money_title' => 'Wholesale to Retail cash 3 · Nusrat Begum · Willowlane'],
            [
                'money_title' => 'Wholesale to Retail cash 3 · Nusrat Begum · Willowlane',
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'tax_amount' => 1041.00,
                'money_state' => 'partial',
                'approved_flag' => true
            ]
        );
        WholesaleToRetailCash::query()->updateOrCreate(
            ['money_title' => 'Wholesale to Retail cash 4 · Tariq Islam · Willowlane'],
            [
                'money_title' => 'Wholesale to Retail cash 4 · Tariq Islam · Willowlane',
                'issued_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'tax_amount' => 1065.00,
                'money_state' => 'paid',
                'approved_flag' => false
            ]
        );
        WholesaleToRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Wholesale to Retail crew 1 · Amina Begum Willowlane · Willowlane'],
            [
                'crew_name' => 'Wholesale to Retail crew 1 · Amina Begum Willowlane · Willowlane',
                'shift_name' => 'open',
                'hourly_rate' => 1004.00,
                'review_on' => '2026-12-23',
                'crew_note' => 'Wholesale to Retail crew 1 · Amina Begum Willowlane · Willowlane is a retail row for Willowlane in Karachi, Pakistan. The amount on this row is 1004.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.',
                'language_name' => 'Amina Begum Willowlane'
            ]
        );
        WholesaleToRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Wholesale to Retail crew 2 · Yusuf Islam Willowlane · Willowlane'],
            [
                'crew_name' => 'Wholesale to Retail crew 2 · Yusuf Islam Willowlane · Willowlane',
                'shift_name' => 'mid',
                'hourly_rate' => 1028.00,
                'review_on' => '2026-12-24',
                'crew_note' => 'Wholesale to Retail crew 2 · Yusuf Islam Willowlane · Willowlane is a retail row for Willowlane in Karachi, Pakistan. The amount on this row is 1028.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.',
                'language_name' => 'Yusuf Islam Willowlane'
            ]
        );
        WholesaleToRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Wholesale to Retail crew 3 · Noor Begum Willowlane · Willowlane'],
            [
                'crew_name' => 'Wholesale to Retail crew 3 · Noor Begum Willowlane · Willowlane',
                'shift_name' => 'close',
                'hourly_rate' => 1052.00,
                'review_on' => '2026-12-25',
                'crew_note' => 'Wholesale to Retail crew 3 · Noor Begum Willowlane · Willowlane is a retail row for Willowlane in Karachi, Pakistan. The amount on this row is 1052.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.',
                'language_name' => 'Noor Begum Willowlane'
            ]
        );
        WholesaleToRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Wholesale to Retail crew 4 · Farid Islam Willowlane · Willowlane'],
            [
                'crew_name' => 'Wholesale to Retail crew 4 · Farid Islam Willowlane · Willowlane',
                'shift_name' => 'night',
                'hourly_rate' => 1076.00,
                'review_on' => '2026-12-26',
                'crew_note' => 'Wholesale to Retail crew 4 · Farid Islam Willowlane · Willowlane is a retail row for Willowlane in Karachi, Pakistan. The amount on this row is 1076.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.',
                'language_name' => 'Farid Islam Willowlane'
            ]
        );
        WholesaleToRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Wholesale to Retail supply 1 · Hana Begum Willowlane · Willowlane'],
            [
                'supplier_name' => 'Wholesale to Retail supply 1 · Hana Begum Willowlane · Willowlane',
                'sku_code' => 'Karachi Supplier SKU 1',
                'last_cost' => 1015.00,
                'contact_name' => 'Hana Begum Willowlane',
                'contract_until' => '2026-12-23',
                'currency_code' => 'Karachi Currency 1'
            ]
        );
        WholesaleToRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Wholesale to Retail supply 2 · Imran Islam Willowlane · Willowlane'],
            [
                'supplier_name' => 'Wholesale to Retail supply 2 · Imran Islam Willowlane · Willowlane',
                'sku_code' => 'Karachi Supplier SKU 2',
                'last_cost' => 1039.00,
                'contact_name' => 'Imran Islam Willowlane',
                'contract_until' => '2026-12-24',
                'currency_code' => 'Karachi Currency 2'
            ]
        );
        WholesaleToRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Wholesale to Retail supply 3 · Sadia Begum Willowlane · Willowlane'],
            [
                'supplier_name' => 'Wholesale to Retail supply 3 · Sadia Begum Willowlane · Willowlane',
                'sku_code' => 'Karachi Supplier SKU 3',
                'last_cost' => 1063.00,
                'contact_name' => 'Sadia Begum Willowlane',
                'contract_until' => '2026-12-25',
                'currency_code' => 'Karachi Currency 3'
            ]
        );
        WholesaleToRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Wholesale to Retail supply 4 · Rahim Islam Willowlane · Willowlane'],
            [
                'supplier_name' => 'Wholesale to Retail supply 4 · Rahim Islam Willowlane · Willowlane',
                'sku_code' => 'Karachi Supplier SKU 4',
                'last_cost' => 1087.00,
                'contact_name' => 'Rahim Islam Willowlane',
                'contract_until' => '2026-12-26',
                'currency_code' => 'Karachi Currency 4'
            ]
        );
        WholesaleToRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Wholesale to Retail diary 1 · Lamia Begum Willowlane · Willowlane'],
            [
                'entry_title' => 'Wholesale to Retail diary 1 · Lamia Begum Willowlane · Willowlane',
                'happened_at' => '2026-12-23 08:15:00',
                'follow_up_on' => '2026-12-23',
                'witness_name' => 'Lamia Begum Willowlane',
                'attachment_ref' => 'Karachi File reference 1',
                'minutes_spent' => 51
            ]
        );
        WholesaleToRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Wholesale to Retail diary 2 · Kabir Islam Willowlane · Willowlane'],
            [
                'entry_title' => 'Wholesale to Retail diary 2 · Kabir Islam Willowlane · Willowlane',
                'happened_at' => '2026-12-24 09:15:00',
                'follow_up_on' => '2026-12-24',
                'witness_name' => 'Kabir Islam Willowlane',
                'attachment_ref' => 'Karachi File reference 2',
                'minutes_spent' => 56
            ]
        );
        WholesaleToRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Wholesale to Retail diary 3 · Nusrat Begum Willowlane · Willowlane'],
            [
                'entry_title' => 'Wholesale to Retail diary 3 · Nusrat Begum Willowlane · Willowlane',
                'happened_at' => '2026-12-25 10:15:00',
                'follow_up_on' => '2026-12-25',
                'witness_name' => 'Nusrat Begum Willowlane',
                'attachment_ref' => 'Karachi File reference 3',
                'minutes_spent' => 61
            ]
        );
        WholesaleToRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Wholesale to Retail diary 4 · Tariq Islam Willowlane · Willowlane'],
            [
                'entry_title' => 'Wholesale to Retail diary 4 · Tariq Islam Willowlane · Willowlane',
                'happened_at' => '2026-12-26 11:15:00',
                'follow_up_on' => '2026-12-26',
                'witness_name' => 'Tariq Islam Willowlane',
                'attachment_ref' => 'Karachi File reference 4',
                'minutes_spent' => 66
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-to-retail-open'],
            [
                'title' => 'How Willowlane opens Wholesale to Retail',
                'excerpt' => 'Wholesale to Retail is the operating desk Willowlane uses in Karachi for retail work: customers, stock, money, and the people on the shop.',
                'body' => 'Willowlane in Karachi runs Wholesale to Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-to-retail-monday'],
            [
                'title' => 'Wholesale to Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Wholesale to Retail, then Money · Willowlane, then Diary · Willowlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
