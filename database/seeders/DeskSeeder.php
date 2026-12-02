<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\JapaPack::query()->updateOrCreate(
            ['mantra_name' => 'Mantra 1'],
            [
                'mantra_name' => 'Mantra 1',
                'clean_on' => '2026-12-02',
                'teacher_name' => 'Teacher 1',
                'attempts' => 3,
                'clean' => true,
                'count_target' => 3,
                'stumble' => 'Notes for where you stumbled on record 1.'
            ]
        );
        \App\Models\JapaPack::query()->updateOrCreate(
            ['mantra_name' => 'Mantra 2'],
            [
                'mantra_name' => 'Mantra 2',
                'clean_on' => '2026-12-03',
                'teacher_name' => 'Teacher 2',
                'attempts' => 7,
                'clean' => false,
                'count_target' => 7,
                'stumble' => 'Notes for where you stumbled on record 2.'
            ]
        );
        \App\Models\JapaPack::query()->updateOrCreate(
            ['mantra_name' => 'Mantra 3'],
            [
                'mantra_name' => 'Mantra 3',
                'clean_on' => '2026-12-04',
                'teacher_name' => 'Teacher 3',
                'attempts' => 11,
                'clean' => true,
                'count_target' => 11,
                'stumble' => 'Notes for where you stumbled on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Japacount Temple',
                'reach' => 'desk1@mantra-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Japacount Temple',
                'reach' => 'desk2@mantra-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Japacount Temple',
                'reach' => 'desk3@mantra-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
