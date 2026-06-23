<?php

namespace Database\Factories;

use App\Models\Issue;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    private static array $bodies = [
        'I can reproduce this consistently on my machine. Will start looking into the root cause today.',
        'Just pushed a fix to the feature branch — can someone review and test before we merge?',
        'This is happening in production too. Marking as high priority.',
        'Confirmed. The issue is in the query — missing a WHERE clause that should filter out soft-deleted records.',
        'Tested the fix locally and it works. Approved the PR, waiting on CI to pass.',
        'Could this be related to the deployment last Thursday? That\'s when the first report came in.',
        'Added a failing test that covers this case. The fix should make it green.',
        'Spoke to the user who reported this — they said it happens every time, not intermittently.',
        'I think the root cause is in the middleware, not the controller. Let me dig into it.',
        'Quick workaround for now: clearing the browser cache resolves it temporarily.',
        'The API logs show the request is arriving correctly — the issue must be on the response side.',
        'Rolled back the last migration on staging to verify — confirmed that introduced the regression.',
        'This needs a database index on that column before it can go to production, otherwise it will be too slow.',
        'Checked with the design team — the updated mockup is in Figma, link in the PR description.',
        'We had a similar issue last quarter. The fix was to debounce the input before sending the request.',
        'Leaving this one for the next sprint — low impact and there is a workaround already documented.',
        'The fix is live on staging. Please test and confirm before we deploy to production.',
        'User error on my end — closing this. The feature works as expected.',
        'Added to the backlog. We will revisit when we start the refactor next month.',
        'This blocks the release. Needs to be resolved before Friday.',
    ];

    public function definition(): array
    {
        return [
            'issue_id'    => Issue::factory(),
            'author_name' => User::inRandomOrder()->value('name') ?? $this->faker->name(),
            'body'        => $this->faker->randomElement(self::$bodies),
        ];
    }
}
