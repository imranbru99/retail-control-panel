<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailControlPanelRecord;
use App\Models\RetailControlPanelParty;
use App\Models\RetailControlPanelCash;
use App\Models\RetailControlPanelCrew;
use App\Models\RetailControlPanelSupply;
use App\Models\RetailControlPanelDiary;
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
                'name' => 'Driftworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000080',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-control-panel.test'],
            [
                'name' => 'Amara Boateng Driftworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000000801',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-control-panel.test'],
            [
                'name' => 'Chika Osei Driftworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000000802',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftworks',
            'legal_name' => 'Driftworks Retail Control Panel',
            'tagline' => 'Retail Control Panel in Addis Ababa',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '180 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000080',
            'company_email' => 'hello@retail-control-panel.test',
            'whatsapp' => '25100000080',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'DRIF-0080',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailControlPanelRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Control Panel record 1 · Amara Boateng Driftworks · Driftworks'],
            [
                'counter_name' => 'Retail Control Panel record 1 · Amara Boateng Driftworks · Driftworks',
                'sku_code' => 'Addis Ababa SKU 1',
                'aisle_code' => 'Addis Ababa Aisle 1',
                'owner_name' => 'Amara Boateng Driftworks',
                'opened_on' => '2026-12-27',
                'external_ref' => 'Addis Ababa External reference 1'
            ]
        );
        RetailControlPanelRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Control Panel record 2 · Chika Osei Driftworks · Driftworks'],
            [
                'counter_name' => 'Retail Control Panel record 2 · Chika Osei Driftworks · Driftworks',
                'sku_code' => 'Addis Ababa SKU 2',
                'aisle_code' => 'Addis Ababa Aisle 2',
                'owner_name' => 'Chika Osei Driftworks',
                'opened_on' => '2026-12-01',
                'external_ref' => 'Addis Ababa External reference 2'
            ]
        );
        RetailControlPanelRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Control Panel record 3 · Kwame Boateng Driftworks · Driftworks'],
            [
                'counter_name' => 'Retail Control Panel record 3 · Kwame Boateng Driftworks · Driftworks',
                'sku_code' => 'Addis Ababa SKU 3',
                'aisle_code' => 'Addis Ababa Aisle 3',
                'owner_name' => 'Kwame Boateng Driftworks',
                'opened_on' => '2026-12-02',
                'external_ref' => 'Addis Ababa External reference 3'
            ]
        );
        RetailControlPanelRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Control Panel record 4 · Amina Osei Driftworks · Driftworks'],
            [
                'counter_name' => 'Retail Control Panel record 4 · Amina Osei Driftworks · Driftworks',
                'sku_code' => 'Addis Ababa SKU 4',
                'aisle_code' => 'Addis Ababa Aisle 4',
                'owner_name' => 'Amina Osei Driftworks',
                'opened_on' => '2026-12-03',
                'external_ref' => 'Addis Ababa External reference 4'
            ]
        );
        RetailControlPanelParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Control Panel party 1 · Jelani Boateng Driftworks · Driftworks'],
            [
                'shopper_name' => 'Retail Control Panel party 1 · Jelani Boateng Driftworks · Driftworks',
                'loyalty_code' => 'Addis Ababa Loyalty code 1',
                'visit_count' => 82,
                'opted_in' => true,
                'contact_name' => 'Jelani Boateng Driftworks',
                'renewal_on' => '2026-12-27'
            ]
        );
        RetailControlPanelParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Control Panel party 2 · Zuri Osei Driftworks · Driftworks'],
            [
                'shopper_name' => 'Retail Control Panel party 2 · Zuri Osei Driftworks · Driftworks',
                'loyalty_code' => 'Addis Ababa Loyalty code 2',
                'visit_count' => 87,
                'opted_in' => false,
                'contact_name' => 'Zuri Osei Driftworks',
                'renewal_on' => '2026-12-01'
            ]
        );
        RetailControlPanelParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Control Panel party 3 · Kofi Boateng Driftworks · Driftworks'],
            [
                'shopper_name' => 'Retail Control Panel party 3 · Kofi Boateng Driftworks · Driftworks',
                'loyalty_code' => 'Addis Ababa Loyalty code 3',
                'visit_count' => 2,
                'opted_in' => true,
                'contact_name' => 'Kofi Boateng Driftworks',
                'renewal_on' => '2026-12-02'
            ]
        );
        RetailControlPanelParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Control Panel party 4 · Ayo Osei Driftworks · Driftworks'],
            [
                'shopper_name' => 'Retail Control Panel party 4 · Ayo Osei Driftworks · Driftworks',
                'loyalty_code' => 'Addis Ababa Loyalty code 4',
                'visit_count' => 7,
                'opted_in' => false,
                'contact_name' => 'Ayo Osei Driftworks',
                'renewal_on' => '2026-12-03'
            ]
        );
        RetailControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Retail Control Panel cash 1 · Imani Boateng Driftworks · Driftworks'],
            [
                'money_title' => 'Retail Control Panel cash 1 · Imani Boateng Driftworks · Driftworks',
                'issued_on' => '2026-12-27',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'currency_code' => 'Addis Ababa Currency 1',
                'late_fee' => 1582.00
            ]
        );
        RetailControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Retail Control Panel cash 2 · Thabo Osei Driftworks · Driftworks'],
            [
                'money_title' => 'Retail Control Panel cash 2 · Thabo Osei Driftworks · Driftworks',
                'issued_on' => '2026-12-01',
                'method_name' => 'card',
                'money_state' => 'sent',
                'currency_code' => 'Addis Ababa Currency 2',
                'late_fee' => 1606.00
            ]
        );
        RetailControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Retail Control Panel cash 3 · Nia Boateng Driftworks · Driftworks'],
            [
                'money_title' => 'Retail Control Panel cash 3 · Nia Boateng Driftworks · Driftworks',
                'issued_on' => '2026-12-02',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'currency_code' => 'Addis Ababa Currency 3',
                'late_fee' => 1630.00
            ]
        );
        RetailControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Retail Control Panel cash 4 · Sefu Osei Driftworks · Driftworks'],
            [
                'money_title' => 'Retail Control Panel cash 4 · Sefu Osei Driftworks · Driftworks',
                'issued_on' => '2026-12-03',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'currency_code' => 'Addis Ababa Currency 4',
                'late_fee' => 1654.00
            ]
        );
        RetailControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Control Panel crew 1 · Amara Boateng Driftworks · Driftworks'],
            [
                'crew_name' => 'Retail Control Panel crew 1 · Amara Boateng Driftworks · Driftworks',
                'hourly_rate' => 1593.00,
                'phone_no' => 'Addis Ababa Phone 1',
                'hired_on' => '2026-12-27',
                'station_name' => 'Amara Boateng Driftworks',
                'badge_code' => 'Addis Ababa Badge 1'
            ]
        );
        RetailControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Control Panel crew 2 · Chika Osei Driftworks · Driftworks'],
            [
                'crew_name' => 'Retail Control Panel crew 2 · Chika Osei Driftworks · Driftworks',
                'hourly_rate' => 1617.00,
                'phone_no' => 'Addis Ababa Phone 2',
                'hired_on' => '2026-12-01',
                'station_name' => 'Chika Osei Driftworks',
                'badge_code' => 'Addis Ababa Badge 2'
            ]
        );
        RetailControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Control Panel crew 3 · Kwame Boateng Driftworks · Driftworks'],
            [
                'crew_name' => 'Retail Control Panel crew 3 · Kwame Boateng Driftworks · Driftworks',
                'hourly_rate' => 1641.00,
                'phone_no' => 'Addis Ababa Phone 3',
                'hired_on' => '2026-12-02',
                'station_name' => 'Kwame Boateng Driftworks',
                'badge_code' => 'Addis Ababa Badge 3'
            ]
        );
        RetailControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Control Panel crew 4 · Amina Osei Driftworks · Driftworks'],
            [
                'crew_name' => 'Retail Control Panel crew 4 · Amina Osei Driftworks · Driftworks',
                'hourly_rate' => 1665.00,
                'phone_no' => 'Addis Ababa Phone 4',
                'hired_on' => '2026-12-03',
                'station_name' => 'Amina Osei Driftworks',
                'badge_code' => 'Addis Ababa Badge 4'
            ]
        );
        RetailControlPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Control Panel supply 1 · Jelani Boateng Driftworks · Driftworks'],
            [
                'supplier_name' => 'Retail Control Panel supply 1 · Jelani Boateng Driftworks · Driftworks',
                'pack_qty' => 82,
                'last_cost' => 1604.00,
                'contract_until' => '2026-12-27',
                'warehouse_name' => 'Jelani Boateng Driftworks',
                'currency_code' => 'Addis Ababa Currency 1'
            ]
        );
        RetailControlPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Control Panel supply 2 · Zuri Osei Driftworks · Driftworks'],
            [
                'supplier_name' => 'Retail Control Panel supply 2 · Zuri Osei Driftworks · Driftworks',
                'pack_qty' => 87,
                'last_cost' => 1628.00,
                'contract_until' => '2026-12-01',
                'warehouse_name' => 'Zuri Osei Driftworks',
                'currency_code' => 'Addis Ababa Currency 2'
            ]
        );
        RetailControlPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Control Panel supply 3 · Kofi Boateng Driftworks · Driftworks'],
            [
                'supplier_name' => 'Retail Control Panel supply 3 · Kofi Boateng Driftworks · Driftworks',
                'pack_qty' => 2,
                'last_cost' => 1652.00,
                'contract_until' => '2026-12-02',
                'warehouse_name' => 'Kofi Boateng Driftworks',
                'currency_code' => 'Addis Ababa Currency 3'
            ]
        );
        RetailControlPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Control Panel supply 4 · Ayo Osei Driftworks · Driftworks'],
            [
                'supplier_name' => 'Retail Control Panel supply 4 · Ayo Osei Driftworks · Driftworks',
                'pack_qty' => 7,
                'last_cost' => 1676.00,
                'contract_until' => '2026-12-03',
                'warehouse_name' => 'Ayo Osei Driftworks',
                'currency_code' => 'Addis Ababa Currency 4'
            ]
        );
        RetailControlPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Control Panel diary 1 · Imani Boateng Driftworks · Driftworks'],
            [
                'entry_title' => 'Retail Control Panel diary 1 · Imani Boateng Driftworks · Driftworks',
                'owner_name' => 'Imani Boateng Driftworks',
                'follow_up_on' => '2026-12-27',
                'cost_impact' => 1615.00,
                'public_flag' => true,
                'diary_note' => 'Retail Control Panel diary 1 · Imani Boateng Driftworks · Driftworks is a retail row for Driftworks in Addis Ababa, Ethiopia. The amount on this row is 1615.00 ETB. It belongs on the Diary · Driftworks book and is not reused by another application.'
            ]
        );
        RetailControlPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Control Panel diary 2 · Thabo Osei Driftworks · Driftworks'],
            [
                'entry_title' => 'Retail Control Panel diary 2 · Thabo Osei Driftworks · Driftworks',
                'owner_name' => 'Thabo Osei Driftworks',
                'follow_up_on' => '2026-12-01',
                'cost_impact' => 1639.00,
                'public_flag' => false,
                'diary_note' => 'Retail Control Panel diary 2 · Thabo Osei Driftworks · Driftworks is a retail row for Driftworks in Addis Ababa, Ethiopia. The amount on this row is 1639.00 ETB. It belongs on the Diary · Driftworks book and is not reused by another application.'
            ]
        );
        RetailControlPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Control Panel diary 3 · Nia Boateng Driftworks · Driftworks'],
            [
                'entry_title' => 'Retail Control Panel diary 3 · Nia Boateng Driftworks · Driftworks',
                'owner_name' => 'Nia Boateng Driftworks',
                'follow_up_on' => '2026-12-02',
                'cost_impact' => 1663.00,
                'public_flag' => true,
                'diary_note' => 'Retail Control Panel diary 3 · Nia Boateng Driftworks · Driftworks is a retail row for Driftworks in Addis Ababa, Ethiopia. The amount on this row is 1663.00 ETB. It belongs on the Diary · Driftworks book and is not reused by another application.'
            ]
        );
        RetailControlPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Control Panel diary 4 · Sefu Osei Driftworks · Driftworks'],
            [
                'entry_title' => 'Retail Control Panel diary 4 · Sefu Osei Driftworks · Driftworks',
                'owner_name' => 'Sefu Osei Driftworks',
                'follow_up_on' => '2026-12-03',
                'cost_impact' => 1687.00,
                'public_flag' => false,
                'diary_note' => 'Retail Control Panel diary 4 · Sefu Osei Driftworks · Driftworks is a retail row for Driftworks in Addis Ababa, Ethiopia. The amount on this row is 1687.00 ETB. It belongs on the Diary · Driftworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-control-panel-open'],
            [
                'title' => 'How Driftworks opens Retail Control Panel',
                'excerpt' => 'Driftworks in Addis Ababa: For retail in Addis Ababa, Driftworks uses Retail Control Panel instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Driftworks in Addis Ababa runs Retail Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-control-panel-monday'],
            [
                'title' => 'Retail Control Panel Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Control Panel, then Money · Driftworks, then Diary · Driftworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
