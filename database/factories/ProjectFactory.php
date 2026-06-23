<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    private static array $names = [
        'Customer Portal Redesign',
        'Mobile App v2.0',
        'API Gateway Migration',
        'Admin Dashboard',
        'Payment Integration',
        'User Onboarding Flow',
        'Search & Filtering Engine',
        'Email Notification System',
        'Analytics & Reporting',
        'Authentication Overhaul',
        'Data Export Service',
        'CI/CD Pipeline Setup',
        'Performance Optimization',
        'Multi-language Support',
        'Billing & Subscriptions',
    ];

    private static array $descriptions = [
        'Rebuild the customer-facing portal with a modern UI, faster load times, and improved accessibility across all devices.',
        'Develop the next major version of the mobile app with offline support, push notifications, and a refreshed design system.',
        'Migrate legacy REST endpoints to a centralized API gateway with rate limiting, versioning, and better error handling.',
        'Build an internal dashboard for managing users, content, and system configuration without touching the codebase.',
        'Integrate Stripe for one-time payments and subscriptions, including webhook handling and invoicing.',
        'Redesign the signup and first-run experience to reduce drop-off and guide users to their first success faster.',
        'Implement full-text search with filters, sorting, and faceted navigation across all core content types.',
        'Build a reliable notification system for transactional emails, digests, and in-app alerts with user preferences.',
        'Add event tracking, funnel analysis, and exportable reports so the team can make data-driven decisions.',
        'Replace the current session-based auth with JWT tokens, add OAuth support, and enforce two-factor authentication.',
        'Allow users to export their data in CSV and JSON formats, with scheduled exports and email delivery.',
        'Set up automated testing, staging deployments, and production releases through a fully automated pipeline.',
        'Profile and fix bottlenecks in page load time, database queries, and background job throughput.',
        'Add support for French, German, and Spanish, including locale-aware formatting and a translation management workflow.',
        'Implement tiered subscription plans, usage limits, upgrade/downgrade flows, and a billing history page.',
    ];

    public function definition(): array
    {
        $name      = $this->faker->unique()->randomElement(self::$names);
        $desc      = $this->faker->randomElement(self::$descriptions);
        $createdAt = $this->faker->dateTimeBetween('-6 months', '-2 weeks');

        return [
            'user_id'     => User::factory(),
            'name'        => $name,
            'description' => $desc,
            'start_date'  => $this->faker->dateTimeBetween('-5 months', '-1 month'),
            'deadline'    => $this->faker->dateTimeBetween('now', '+6 months'),
            'created_at'  => $createdAt,
            'updated_at'  => $createdAt,
        ];
    }
}
