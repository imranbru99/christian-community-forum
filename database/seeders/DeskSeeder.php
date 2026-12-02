<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ForumThread::query()->updateOrCreate(
            ['thread_title' => 'Thread 1'],
            [
                'thread_title' => 'Thread 1',
                'opened_on' => '2026-12-02',
                'ministry' => 'Ministry 1',
                'author_name' => 'Author 1',
                'closed' => true,
                'replies' => 3,
                'moderator_note' => 'Notes for moderator note on record 1.'
            ]
        );
        \App\Models\ForumThread::query()->updateOrCreate(
            ['thread_title' => 'Thread 2'],
            [
                'thread_title' => 'Thread 2',
                'opened_on' => '2026-12-03',
                'ministry' => 'Ministry 2',
                'author_name' => 'Author 2',
                'closed' => false,
                'replies' => 7,
                'moderator_note' => 'Notes for moderator note on record 2.'
            ]
        );
        \App\Models\ForumThread::query()->updateOrCreate(
            ['thread_title' => 'Thread 3'],
            [
                'thread_title' => 'Thread 3',
                'opened_on' => '2026-12-04',
                'ministry' => 'Ministry 3',
                'author_name' => 'Author 3',
                'closed' => true,
                'replies' => 11,
                'moderator_note' => 'Notes for moderator note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Parishforum Ministry',
                'reach' => 'desk1@christian-community-forum.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Parishforum Ministry',
                'reach' => 'desk2@christian-community-forum.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Parishforum Ministry',
                'reach' => 'desk3@christian-community-forum.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
