# Trackify — Mini Issue Tracker

A clean, team-focused issue tracker built with Laravel 13. Manage projects, report bugs, tag issues, assign teammates, and leave comments — all from one interface.

---

## What's inside

- **Projects** — Create and manage projects with start dates, deadlines, and descriptions. Project owners can edit and delete their own projects (everyone else gets read-only access).
- **Issues** — Each project has its own issue list. Issues have a status (open, in progress, closed), a priority (low, medium, high), and an optional due date. The list supports filtering by status, priority, and tag, plus a live search with debounce.
- **Tags** — Create reusable tags with custom colours. Attach or detach tags from any issue in real time — no page reload needed.
- **Comments** — Leave comments on issues under your name. Comments load via AJAX and paginate automatically. New comments appear at the top of the list instantly when posted.
- **User assignment** — Assign one or more team members to any issue. The assignee panel updates via AJAX the same way tags do.
- **Authorization** — Only the user who created a project can edit or delete it. Everyone can view everything.

---

## Tech stack

| Layer | What's used |
|---|---|
| Framework | Laravel 13 |
| Auth | Laravel Breeze (Blade stack) |
| Frontend | Tailwind CSS, Alpine.js |
| Database | MySQL 9 |
| Build tool | Vite |

---

## Getting started

### Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL

### Installation

**1. Clone the repo**

```bash
git clone <your-repo-url>
cd trackify
```

**2. Install PHP dependencies**

```bash
composer install
```

**3. Install JavaScript dependencies**

```bash
npm install
```

**4. Copy the environment file and generate a key**

```bash
cp .env.example .env
php artisan key:generate
```

**5. Configure your database in `.env`**

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=trackify
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database first if it doesn't exist:

```bash
mysql -u root -p -e "CREATE DATABASE trackify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**6. Run migrations and seed demo data**

```bash
php artisan migrate
php artisan db:seed
```

**7. Build the assets**

```bash
npm run build
```

**8. Start the development server**

```bash
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

---

## Demo accounts

After running the seeder, five accounts are ready to go. All use the same password.

| Name | Email | Password | Department |
|---|---|---|---|
| Alice Johnson | alice@trackify.test | password | Engineering |
| Bob Martinez | bob@trackify.test | password | Engineering |
| Clara Owen | clara@trackify.test | password | Product |
| David Kim | david@trackify.test | password | Design |
| Eva Rossi | eva@trackify.test | password | QA |

Alice and Bob own projects. All five appear as assignable team members across issues.

---

## Project structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ProjectController.php
│   │   ├── IssueController.php
│   │   ├── TagController.php
│   │   ├── CommentController.php
│   │   ├── IssueTagController.php
│   │   └── IssueUserController.php
│   └── Requests/
│       ├── StoreProjectRequest.php
│       ├── UpdateProjectRequest.php
│       ├── StoreIssueRequest.php
│       ├── UpdateIssueRequest.php
│       ├── StoreTagRequest.php
│       └── StoreCommentRequest.php
├── Models/
│   ├── User.php
│   ├── Project.php
│   ├── Issue.php
│   ├── Tag.php
│   └── Comment.php
└── Policies/
    └── ProjectPolicy.php

database/
├── migrations/     — one file per table, plus a dedicated migration adding start_date and deadline to projects
├── factories/      — realistic fake data for all models
└── seeders/        — seeds 5 projects, 34 issues, 8 tags, 112 comments, 5 users

resources/views/
├── layouts/        — app and guest layouts
├── projects/       — index, create, edit, show
├── issues/         — create, edit, show (with AJAX)
├── tags/           — index with inline create form
└── partials/       — status and priority badge components
```

---

## How the AJAX works

**Tags** — The issue detail page has a "Manage tags" button that opens a modal with checkboxes for every tag. When you save, a `PUT` request goes to `/projects/{project}/issues/{issue}/tags` with the selected tag IDs. The tag display updates immediately without a reload.

**Assignees** — Same pattern. "Manage" opens a modal of all users. A `PUT` to `.../assignees` syncs the pivot table and refreshes the sidebar list.

**Comments** — When the issue page loads, comments are fetched from `.../comments` and rendered client-side. Pagination is handled by a `next_page` cursor returned by the API. Posting a new comment sends a `POST` request, validates server-side, and prepends the result to the list on success. Validation errors appear inline — no alert boxes.

**Search** — The search field on the project page has a 400ms debounce. After you stop typing, the filter form submits automatically.

---

## Running fresh

To wipe everything and reseed:

```bash
php artisan migrate:fresh --seed
```

---

## Notes

- `QUEUE_CONNECTION` is set to `sync` — no queue worker needed.
- Sessions and cache use the file driver — no Redis required.
- All N+1 queries are avoided with eager loading (`with(['tags', 'assignees', 'comments'])`).
