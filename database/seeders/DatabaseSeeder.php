<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $alice = User::create([
            'name'         => 'Alice Johnson',
            'email'        => 'alice@trackify.test',
            'password'     => Hash::make('password'),
            'department'   => 'Engineering',
            'job_title'    => 'Lead Backend Developer',
            'avatar_color' => '#10b981',
        ]);

        $bob = User::create([
            'name'         => 'Bob Martinez',
            'email'        => 'bob@trackify.test',
            'password'     => Hash::make('password'),
            'department'   => 'Product',
            'job_title'    => 'Product Manager',
            'avatar_color' => '#3b82f6',
        ]);

        $extras = [
            ['name' => 'Clara Owen',  'email' => 'clara@trackify.test', 'department' => 'Design',      'job_title' => 'UI/UX Designer',       'avatar_color' => '#ec4899'],
            ['name' => 'David Kim',   'email' => 'david@trackify.test', 'department' => 'Engineering', 'job_title' => 'Frontend Developer',   'avatar_color' => '#f59e0b'],
            ['name' => 'Eva Rossi',   'email' => 'eva@trackify.test',   'department' => 'QA',          'job_title' => 'QA Engineer',          'avatar_color' => '#8b5cf6'],
        ];

        $extraUsers = collect($extras)->map(fn ($d) => User::create(array_merge($d, ['password' => Hash::make('password')])));
        $allUsers   = collect([$alice, $bob])->merge($extraUsers);

        $tags = collect([
            ['name' => 'bug',         'color' => '#ef4444'],
            ['name' => 'feature',     'color' => '#3b82f6'],
            ['name' => 'enhancement', 'color' => '#10b981'],
            ['name' => 'docs',        'color' => '#f59e0b'],
            ['name' => 'design',      'color' => '#ec4899'],
            ['name' => 'backend',     'color' => '#06b6d4'],
            ['name' => 'frontend',    'color' => '#84cc16'],
            ['name' => 'urgent',      'color' => '#f97316'],
        ])->map(fn ($data) => Tag::create($data));

        foreach ([$alice, $alice, $alice, $bob, $bob] as $owner) {
            $project = Project::factory()->create(['user_id' => $owner->id]);

            Issue::factory(rand(5, 8))
                ->create(['project_id' => $project->id])
                ->each(function (Issue $issue) use ($tags, $allUsers) {
                    $issue->tags()->attach(
                        $tags->random(rand(1, 3))->pluck('id')
                    );
                    $issue->assignees()->attach(
                        $allUsers->random(rand(1, 2))->pluck('id')
                    );
                    Comment::factory(rand(2, 5))->create(['issue_id' => $issue->id]);
                });
        }
    }
}
