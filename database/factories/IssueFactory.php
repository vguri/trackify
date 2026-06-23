<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class IssueFactory extends Factory
{
    private static array $titles = [
        'Login page throws 500 error on invalid credentials',
        'Password reset email not being delivered',
        'Dashboard charts not rendering on Safari',
        'Export to CSV includes deleted records',
        'Pagination breaks when filter is active',
        'User avatar upload fails for files over 2MB',
        'Search results return duplicates',
        'Notification badge count not resetting after read',
        'Mobile nav menu overlaps content on small screens',
        'Date picker resets when form validation fails',
        'API rate limit not applied to authenticated requests',
        'Dark mode toggle does not persist on page refresh',
        'Bulk delete silently fails for selected items',
        'Loading spinner stays visible after request completes',
        'Footer links broken after domain migration',
        'Sorting by date shows incorrect order',
        'Session expires too early on slow connections',
        'Draft autosave overwrites published content',
        'Onboarding checklist does not mark steps as complete',
        'Role permissions not enforced on API endpoints',
        'Add keyboard shortcut to submit forms',
        'Improve error messages on the registration form',
        'Cache invalidation not triggered after record update',
        'Add confirmation dialog before permanent delete',
        'Integrate Stripe webhook for subscription cancellations',
        'Add "remember me" support to login flow',
        'Implement CSV import for bulk user creation',
        'Add activity log for admin actions',
        'Build email digest for weekly summary',
        'Support markdown in issue descriptions',
        'Lazy load images in the project gallery',
        'Add two-factor authentication option',
        'Expose health check endpoint for uptime monitoring',
        'Write unit tests for the billing service',
        'Document the REST API with OpenAPI spec',
        'Refactor auth middleware to use policies',
        'Move image processing to a background job',
        'Replace deprecated package before next release',
        'Upgrade Node.js to v22 in CI config',
        'Set up Sentry for frontend error tracking',
    ];

    private static array $descriptions = [
        'Steps to reproduce: log in with a valid account, navigate to the settings page, and click Save without changing anything. The request returns a 422 but the error message shown is generic and unhelpful.',
        'This started happening after the deployment on Tuesday. Users are reporting they never receive the reset link. Checked the mail logs and the job is queued but never dispatched.',
        'Confirmed on Safari 17 on macOS. The bar chart on the overview page stays blank. Console shows a TypeError related to the canvas context. Works fine on Chrome and Firefox.',
        'When a user is soft-deleted and then the export is triggered, their row still appears in the CSV. The query needs a `whereNull(\'deleted_at\')` clause.',
        'Reproduce by applying the "status: open" filter, going to page 2, then changing the filter. The page number stays at 2 but there may not be that many results, causing an empty state incorrectly.',
        'The upload endpoint rejects anything above 2MB even though the docs say 5MB is supported. Likely a misconfigured `upload_max_filesize` in the PHP config or a validation rule that is too strict.',
        'Searching for a term that appears in both the title and the body of a record returns the same item twice. The join in the search query is not deduplicating results.',
        'After clicking "Mark all as read", the red badge on the nav icon still shows the old count until a hard refresh. The store state updates but the component does not re-render.',
        'On screens narrower than 375px the hamburger menu opens but the dropdown overlaps the main content and cannot be dismissed. Needs a proper z-index fix and a click-outside handler.',
        'If you fill out the create form, pick a due date, submit with a missing required field, fix the error, and re-submit — the date field is empty. Old value is not preserved via `old()`.',
        'Authenticated users can bypass the rate limit by passing a valid Bearer token. The middleware applies limits per IP only, not per user. Needs to key by user ID when authenticated.',
        'The theme preference is saved to localStorage but is not read back on initial page load, causing a flash of the light theme before Alpine picks up the stored value.',
        'Selecting 10+ items and clicking "Delete selected" shows a success toast but the records remain. The backend receives an empty array. The selected IDs are not being serialised correctly.',
        'After a form submission returns a validation error, the spinner that was shown during the request remains visible. The finally block that hides it is not reached on error responses.',
        'About 12 links in the footer still point to the old domain. They need updating to the new URL and should be checked for redirects vs. hard 404s.',
    ];

    public function definition(): array
    {
        $status    = $this->faker->randomElement(['open', 'in_progress', 'closed']);
        $createdAt = $this->faker->dateTimeBetween('-5 months', '-3 weeks');
        $closedAt  = $status === 'closed'
            ? $this->faker->dateTimeBetween($createdAt, '-1 day')
            : null;

        return [
            'project_id'  => Project::factory(),
            'title'       => $this->faker->unique()->randomElement(self::$titles),
            'description' => $this->faker->randomElement(self::$descriptions),
            'status'      => $status,
            'priority'    => $this->faker->randomElement(['low', 'medium', 'high']),
            'due_date'    => $this->faker->optional(0.7)->dateTimeBetween('now', '+3 months'),
            'closed_at'   => $closedAt,
            'created_at'  => $createdAt,
            'updated_at'  => $closedAt ?? $this->faker->dateTimeBetween($createdAt, 'now'),
        ];
    }
}
