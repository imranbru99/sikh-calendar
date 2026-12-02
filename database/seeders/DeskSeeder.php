<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\NanakshahiDay::query()->updateOrCreate(
            ['day_label' => 'Day 1'],
            [
                'day_label' => 'Day 1',
                'civil_on' => '2026-12-02',
                'nanakshahi_month' => 'cheth',
                'gurpurab' => 'Gurpurab 1',
                'announced' => true,
                'sangat' => 'Sangat 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\NanakshahiDay::query()->updateOrCreate(
            ['day_label' => 'Day 2'],
            [
                'day_label' => 'Day 2',
                'civil_on' => '2026-12-03',
                'nanakshahi_month' => 'vaisakh',
                'gurpurab' => 'Gurpurab 2',
                'announced' => false,
                'sangat' => 'Sangat 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\NanakshahiDay::query()->updateOrCreate(
            ['day_label' => 'Day 3'],
            [
                'day_label' => 'Day 3',
                'civil_on' => '2026-12-04',
                'nanakshahi_month' => 'jeth',
                'gurpurab' => 'Gurpurab 3',
                'announced' => true,
                'sangat' => 'Sangat 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Nanakshahidesk Gurdwara',
                'reach' => 'desk1@sikh-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Nanakshahidesk Gurdwara',
                'reach' => 'desk2@sikh-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Nanakshahidesk Gurdwara',
                'reach' => 'desk3@sikh-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
