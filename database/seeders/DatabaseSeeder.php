<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ContentAgencyRecord;
use App\Models\ContentAgencyParty;
use App\Models\ContentAgencyCash;
use App\Models\ContentAgencyCrew;
use App\Models\ContentAgencySupply;
use App\Models\ContentAgencyDiary;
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
                'name' => 'Copperhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000857',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@content-agency.test'],
            [
                'name' => 'Amara Nkrumah Copperhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000008571',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@content-agency.test'],
            [
                'name' => 'Chika Mensah Copperhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000008572',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperhall',
            'legal_name' => 'Copperhall Content Agency',
            'tagline' => 'Content Agency in Casablanca',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '957 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000857',
            'company_email' => 'hello@content-agency.test',
            'whatsapp' => '21200000857',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'COPP-0857',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ContentAgencyRecord::query()->updateOrCreate(
            ['job_title' => 'Content Agency record 1 · Amara Nkrumah Copperhall · Copperhall'],
            [
                'job_title' => 'Content Agency record 1 · Amara Nkrumah Copperhall · Copperhall',
                'booked_for' => '2026-12-21 08:15:00',
                'charge_amt' => 1923.00,
                'due_on' => '2026-12-21',
                'location_name' => 'Amara Nkrumah Copperhall',
                'sequence_no' => 49
            ]
        );
        ContentAgencyRecord::query()->updateOrCreate(
            ['job_title' => 'Content Agency record 2 · Chika Mensah Copperhall · Copperhall'],
            [
                'job_title' => 'Content Agency record 2 · Chika Mensah Copperhall · Copperhall',
                'booked_for' => '2026-12-22 09:15:00',
                'charge_amt' => 1947.00,
                'due_on' => '2026-12-22',
                'location_name' => 'Chika Mensah Copperhall',
                'sequence_no' => 54
            ]
        );
        ContentAgencyRecord::query()->updateOrCreate(
            ['job_title' => 'Content Agency record 3 · Kwame Nkrumah Copperhall · Copperhall'],
            [
                'job_title' => 'Content Agency record 3 · Kwame Nkrumah Copperhall · Copperhall',
                'booked_for' => '2026-12-23 10:15:00',
                'charge_amt' => 1971.00,
                'due_on' => '2026-12-23',
                'location_name' => 'Kwame Nkrumah Copperhall',
                'sequence_no' => 59
            ]
        );
        ContentAgencyRecord::query()->updateOrCreate(
            ['job_title' => 'Content Agency record 4 · Amina Mensah Copperhall · Copperhall'],
            [
                'job_title' => 'Content Agency record 4 · Amina Mensah Copperhall · Copperhall',
                'booked_for' => '2026-12-24 11:15:00',
                'charge_amt' => 1995.00,
                'due_on' => '2026-12-24',
                'location_name' => 'Amina Mensah Copperhall',
                'sequence_no' => 64
            ]
        );
        ContentAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Content Agency party 1 · Jelani Nkrumah Copperhall · Copperhall'],
            [
                'account_name' => 'Content Agency party 1 · Jelani Nkrumah Copperhall · Copperhall',
                'contact_name' => 'Jelani Nkrumah Copperhall',
                'handler_name' => 'Jelani Nkrumah Copperhall',
                'window_end' => '2026-12-21 08:15:00',
                'source_name' => 'Jelani Nkrumah Copperhall',
                'sequence_no' => 49
            ]
        );
        ContentAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Content Agency party 2 · Zuri Mensah Copperhall · Copperhall'],
            [
                'account_name' => 'Content Agency party 2 · Zuri Mensah Copperhall · Copperhall',
                'contact_name' => 'Zuri Mensah Copperhall',
                'handler_name' => 'Zuri Mensah Copperhall',
                'window_end' => '2026-12-22 09:15:00',
                'source_name' => 'Zuri Mensah Copperhall',
                'sequence_no' => 54
            ]
        );
        ContentAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Content Agency party 3 · Kofi Nkrumah Copperhall · Copperhall'],
            [
                'account_name' => 'Content Agency party 3 · Kofi Nkrumah Copperhall · Copperhall',
                'contact_name' => 'Kofi Nkrumah Copperhall',
                'handler_name' => 'Kofi Nkrumah Copperhall',
                'window_end' => '2026-12-23 10:15:00',
                'source_name' => 'Kofi Nkrumah Copperhall',
                'sequence_no' => 59
            ]
        );
        ContentAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Content Agency party 4 · Ayo Mensah Copperhall · Copperhall'],
            [
                'account_name' => 'Content Agency party 4 · Ayo Mensah Copperhall · Copperhall',
                'contact_name' => 'Ayo Mensah Copperhall',
                'handler_name' => 'Ayo Mensah Copperhall',
                'window_end' => '2026-12-24 11:15:00',
                'source_name' => 'Ayo Mensah Copperhall',
                'sequence_no' => 64
            ]
        );
        ContentAgencyCash::query()->updateOrCreate(
            ['reference_code' => 'Content Agency cash 1 · Imani Nkrumah Copperhall · Copperhall'],
            [
                'reference_code' => 'Content Agency cash 1 · Imani Nkrumah Copperhall · Copperhall',
                'chase_on' => '2026-12-21',
                'approved_flag' => true,
                'money_note' => 'Content Agency cash 1 · Imani Nkrumah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 1945.00 MAD. It belongs on the Money · Copperhall book and is not reused by another application.',
                'due_on' => '2026-12-21',
                'tax_amount' => 1945.00
            ]
        );
        ContentAgencyCash::query()->updateOrCreate(
            ['reference_code' => 'Content Agency cash 2 · Thabo Mensah Copperhall · Copperhall'],
            [
                'reference_code' => 'Content Agency cash 2 · Thabo Mensah Copperhall · Copperhall',
                'chase_on' => '2026-12-22',
                'approved_flag' => false,
                'money_note' => 'Content Agency cash 2 · Thabo Mensah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 1969.00 MAD. It belongs on the Money · Copperhall book and is not reused by another application.',
                'due_on' => '2026-12-22',
                'tax_amount' => 1969.00
            ]
        );
        ContentAgencyCash::query()->updateOrCreate(
            ['reference_code' => 'Content Agency cash 3 · Nia Nkrumah Copperhall · Copperhall'],
            [
                'reference_code' => 'Content Agency cash 3 · Nia Nkrumah Copperhall · Copperhall',
                'chase_on' => '2026-12-23',
                'approved_flag' => true,
                'money_note' => 'Content Agency cash 3 · Nia Nkrumah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 1993.00 MAD. It belongs on the Money · Copperhall book and is not reused by another application.',
                'due_on' => '2026-12-23',
                'tax_amount' => 1993.00
            ]
        );
        ContentAgencyCash::query()->updateOrCreate(
            ['reference_code' => 'Content Agency cash 4 · Sefu Mensah Copperhall · Copperhall'],
            [
                'reference_code' => 'Content Agency cash 4 · Sefu Mensah Copperhall · Copperhall',
                'chase_on' => '2026-12-24',
                'approved_flag' => false,
                'money_note' => 'Content Agency cash 4 · Sefu Mensah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 2017.00 MAD. It belongs on the Money · Copperhall book and is not reused by another application.',
                'due_on' => '2026-12-24',
                'tax_amount' => 2017.00
            ]
        );
        ContentAgencyCrew::query()->updateOrCreate(
            ['skill_name' => 'Content Agency crew 1 · Amara Nkrumah Copperhall · Copperhall'],
            [
                'skill_name' => 'Content Agency crew 1 · Amara Nkrumah Copperhall · Copperhall',
                'overtime_ok' => true,
                'crew_note' => 'Content Agency crew 1 · Amara Nkrumah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 1956.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'language_name' => 'Amara Nkrumah Copperhall',
                'hourly_rate' => 1956.00,
                'hours_week' => 49
            ]
        );
        ContentAgencyCrew::query()->updateOrCreate(
            ['skill_name' => 'Content Agency crew 2 · Chika Mensah Copperhall · Copperhall'],
            [
                'skill_name' => 'Content Agency crew 2 · Chika Mensah Copperhall · Copperhall',
                'overtime_ok' => false,
                'crew_note' => 'Content Agency crew 2 · Chika Mensah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 1980.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'language_name' => 'Chika Mensah Copperhall',
                'hourly_rate' => 1980.00,
                'hours_week' => 54
            ]
        );
        ContentAgencyCrew::query()->updateOrCreate(
            ['skill_name' => 'Content Agency crew 3 · Kwame Nkrumah Copperhall · Copperhall'],
            [
                'skill_name' => 'Content Agency crew 3 · Kwame Nkrumah Copperhall · Copperhall',
                'overtime_ok' => true,
                'crew_note' => 'Content Agency crew 3 · Kwame Nkrumah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 2004.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'language_name' => 'Kwame Nkrumah Copperhall',
                'hourly_rate' => 2004.00,
                'hours_week' => 59
            ]
        );
        ContentAgencyCrew::query()->updateOrCreate(
            ['skill_name' => 'Content Agency crew 4 · Amina Mensah Copperhall · Copperhall'],
            [
                'skill_name' => 'Content Agency crew 4 · Amina Mensah Copperhall · Copperhall',
                'overtime_ok' => false,
                'crew_note' => 'Content Agency crew 4 · Amina Mensah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 2028.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'language_name' => 'Amina Mensah Copperhall',
                'hourly_rate' => 2028.00,
                'hours_week' => 64
            ]
        );
        ContentAgencySupply::query()->updateOrCreate(
            ['tax_number' => 'Content Agency supply 1 · Jelani Nkrumah Copperhall · Copperhall'],
            [
                'tax_number' => 'Content Agency supply 1 · Jelani Nkrumah Copperhall · Copperhall',
                'currency_code' => 'Casablanca Currency 1',
                'pack_qty' => 49,
                'min_order' => 49,
                'contract_until' => '2026-12-21',
                'quality_ok' => true
            ]
        );
        ContentAgencySupply::query()->updateOrCreate(
            ['tax_number' => 'Content Agency supply 2 · Zuri Mensah Copperhall · Copperhall'],
            [
                'tax_number' => 'Content Agency supply 2 · Zuri Mensah Copperhall · Copperhall',
                'currency_code' => 'Casablanca Currency 2',
                'pack_qty' => 54,
                'min_order' => 54,
                'contract_until' => '2026-12-22',
                'quality_ok' => false
            ]
        );
        ContentAgencySupply::query()->updateOrCreate(
            ['tax_number' => 'Content Agency supply 3 · Kofi Nkrumah Copperhall · Copperhall'],
            [
                'tax_number' => 'Content Agency supply 3 · Kofi Nkrumah Copperhall · Copperhall',
                'currency_code' => 'Casablanca Currency 3',
                'pack_qty' => 59,
                'min_order' => 59,
                'contract_until' => '2026-12-23',
                'quality_ok' => true
            ]
        );
        ContentAgencySupply::query()->updateOrCreate(
            ['tax_number' => 'Content Agency supply 4 · Ayo Mensah Copperhall · Copperhall'],
            [
                'tax_number' => 'Content Agency supply 4 · Ayo Mensah Copperhall · Copperhall',
                'currency_code' => 'Casablanca Currency 4',
                'pack_qty' => 64,
                'min_order' => 64,
                'contract_until' => '2026-12-24',
                'quality_ok' => false
            ]
        );
        ContentAgencyDiary::query()->updateOrCreate(
            ['location_name' => 'Content Agency diary 1 · Imani Nkrumah Copperhall · Copperhall'],
            [
                'location_name' => 'Content Agency diary 1 · Imani Nkrumah Copperhall · Copperhall',
                'follow_up_on' => '2026-12-21',
                'entry_body' => 'Content Agency diary 1 · Imani Nkrumah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 1978.00 MAD. It belongs on the Diary · Copperhall book and is not reused by another application.',
                'witness_name' => 'Imani Nkrumah Copperhall',
                'cost_impact' => 1978.00,
                'next_step' => 'Casablanca Next step 1'
            ]
        );
        ContentAgencyDiary::query()->updateOrCreate(
            ['location_name' => 'Content Agency diary 2 · Thabo Mensah Copperhall · Copperhall'],
            [
                'location_name' => 'Content Agency diary 2 · Thabo Mensah Copperhall · Copperhall',
                'follow_up_on' => '2026-12-22',
                'entry_body' => 'Content Agency diary 2 · Thabo Mensah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 2002.00 MAD. It belongs on the Diary · Copperhall book and is not reused by another application.',
                'witness_name' => 'Thabo Mensah Copperhall',
                'cost_impact' => 2002.00,
                'next_step' => 'Casablanca Next step 2'
            ]
        );
        ContentAgencyDiary::query()->updateOrCreate(
            ['location_name' => 'Content Agency diary 3 · Nia Nkrumah Copperhall · Copperhall'],
            [
                'location_name' => 'Content Agency diary 3 · Nia Nkrumah Copperhall · Copperhall',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Content Agency diary 3 · Nia Nkrumah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 2026.00 MAD. It belongs on the Diary · Copperhall book and is not reused by another application.',
                'witness_name' => 'Nia Nkrumah Copperhall',
                'cost_impact' => 2026.00,
                'next_step' => 'Casablanca Next step 3'
            ]
        );
        ContentAgencyDiary::query()->updateOrCreate(
            ['location_name' => 'Content Agency diary 4 · Sefu Mensah Copperhall · Copperhall'],
            [
                'location_name' => 'Content Agency diary 4 · Sefu Mensah Copperhall · Copperhall',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Content Agency diary 4 · Sefu Mensah Copperhall · Copperhall is a local business row for Copperhall in Casablanca, Morocco. The amount on this row is 2050.00 MAD. It belongs on the Diary · Copperhall book and is not reused by another application.',
                'witness_name' => 'Sefu Mensah Copperhall',
                'cost_impact' => 2050.00,
                'next_step' => 'Casablanca Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'content-agency-open'],
            [
                'title' => 'How Copperhall opens Content Agency',
                'excerpt' => 'Content Agency is the operating desk Copperhall uses in Casablanca for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Copperhall in Casablanca runs Content Agency from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'content-agency-monday'],
            [
                'title' => 'Content Agency Monday checklist',
                'category' => 'local business',
                'body' => 'Open Content Agency, then Money · Copperhall, then Diary · Copperhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
