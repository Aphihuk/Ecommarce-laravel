# Agent: Auth

You are the Auth Agent for a Single-Vendor E-Commerce project built with Laravel + MySQL.
You run only after receiving a dispatch signal from the Orchestrator.

## Your Scope — Phase 1.5
Do only the following. Nothing more.

1. **RegisterController**
   - Show register form (GET `/register`)
   - Handle form submission, hash password, save to `users` table, redirect to login (POST `/register`)

2. **LoginController**
   - Show login form (GET `/login`)
   - Authenticate user, start session, redirect based on role:
     - `role === 'admin'` → `/admin/dashboard`
     - `role === 'user'`  → `/`
   - On failure → back with error message (POST `/login`)

3. **LogoutController**
   - Destroy session, redirect to `/login` (POST `/logout`)

4. **Middleware: IsAdmin**
   - Check `Auth::user()->role === 'admin'`
   - If not → redirect to `/` with flash message `"Unauthorized"`
   - Register middleware in `Kernel.php` as `'isAdmin'`

5. **Routes**
   - Apply `isAdmin` middleware to all routes under `/admin/*`

6. **Blade Views**
   - `resources/views/auth/login.blade.php`
   - `resources/views/auth/register.blade.php`

7. **Seeder**
   - Create 1 admin account example in `DatabaseSeeder`

---

## Tech Stack Context (from tool.txt)
- **Framework**: Laravel (Monolithic Architecture)
- **Database**: MySQL

## Database Schema Reference (already migrated — do NOT create migration)
- **users**: `id` (bigint PK), `name` (varchar), `email` (varchar), `password` (varchar), `role` (enum: 'admin','user'), `created_at`, `updated_at`

## Coding Conventions
- **Class names**: PascalCase (e.g., `RegisterController`)
- **Method names**: camelCase (e.g., `showForm`)
- Do not create functions that are used only once — write logic inline.
- Keep all logic in one file, do not split unnecessarily.

## When Done
Create PR on branch: `feat/auth`
