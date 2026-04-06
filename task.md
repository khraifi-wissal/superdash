# SuperDash — Phase 1 Foundation Task List

## Planning
- [x] Analyze existing frontend files (HTML/CSS/JS in superdash-main)
- [/] Create implementation_plan.md with full architecture design
- [ ] Get user approval of implementation plan

## Execution — Project Structure
- [ ] Create PHP project folder structure in `c:/Users/alime/Desktop/superdash-main/`
- [ ] Create `public/` entrypoint (`index.php`, `.htaccess`)
- [ ] Create `config/` layer (`app.php`, `database.php`, `auth.php`, `env.php`)
- [ ] Create `bootstrap/` (`app.php`, `container.php`)
- [ ] Create `routes/` (`web.php`, `api.php`)
- [ ] Create `src/` modular monolith folders (Auth, User, Common)
- [ ] Create `database/` (migrations, seeders)
- [ ] Create `resources/views/` (layouts, partials, pages)
- [ ] Create `resources/assets/` (CSS, JS source)
- [ ] Create `tests/` structure

## Execution — Frontend Integration
- [ ] Move existing HTML/CSS/JS into `resources/` structure
- [ ] Extract public nav partial from landing_page.html
- [ ] Extract footer partial from landing_page.html
- [ ] Extract dashboard sidebar (instructor) from dashboard.html
- [ ] Extract dashboard sidebar (learner) from user_dashboard.html
- [ ] Create PHP layout shells for public pages
- [ ] Create PHP layout shells for dashboard pages
- [ ] Create auth shell layout (login/register pages)
- [ ] Convert existing login HTML → PHP view
- [ ] Convert existing register HTML → PHP view

## Execution — Tailwind + Assets
- [ ] Create `package.json` with Tailwind CSS v3 dev dependency
- [ ] Create `tailwind.config.js`
- [ ] Create `postcss.config.js` (or use CLI)
- [ ] Create `resources/assets/css/app.css` (Tailwind imports + custom design tokens)
- [ ] Create `resources/assets/js/app.js` (consolidated JS entry)
- [ ] Add build scripts (`npm run dev`, `npm run build`)

## Execution — Auth System
- [ ] Create `src/Auth/` module (AuthController, AuthService, AuthRepository)
- [ ] Create `src/Auth/Middleware/AuthGuard.php`
- [ ] Create `src/Auth/Middleware/RoleGuard.php`
- [ ] Create `src/Auth/Middleware/GuestGuard.php`
- [ ] Create `src/Auth/TokenService.php` (JWT-less, server-side refresh token rotation)
- [ ] Create `src/Auth/PasswordService.php` (bcrypt/Argon2id)
- [ ] Create `src/Auth/CsrfService.php`
- [ ] Create `src/Auth/RateLimiter.php` (brute-force protection)
- [ ] Create sample login controller logic

## Execution — RBAC
- [ ] Create `src/Auth/RBAC/RoleRepository.php`
- [ ] Create `src/Auth/RBAC/PermissionChecker.php`
- [ ] Create `src/Common/Middleware/MiddlewareDispatcher.php`

## Execution — Database Migrations
- [ ] Create `database/migrations/001_create_users_table.sql`
- [ ] Create `database/migrations/002_create_roles_table.sql`
- [ ] Create `database/migrations/003_create_user_roles_table.sql`
- [ ] Create `database/migrations/004_create_refresh_tokens_table.sql`
- [ ] Create `database/migrations/005_create_password_resets_table.sql`
- [ ] Create `database/migrations/006_create_email_verifications_table.sql`
- [ ] Create `database/seeders/roles_seeder.sql`
- [ ] Create `database/run_migrations.php`

## Execution — Docker
- [ ] Create `Dockerfile` (PHP 8.3-FPM + extensions)
- [ ] Create `docker/nginx/nginx.conf`
- [ ] Create `docker/nginx/default.conf`
- [ ] Create `docker-compose.yml` (php, nginx, postgres, node)
- [ ] Create `.env.example`
- [ ] Create `.env` (gitignored)
- [ ] Create `docker/postgres/init.sql`

## Execution — Dashboard Skeletons
- [ ] Create instructor dashboard PHP view (`resources/views/instructor/dashboard.php`)
- [ ] Create learner dashboard PHP view (`resources/views/learner/dashboard.php`)
- [ ] Create protected route for `/instructor/dashboard`
- [ ] Create protected route for `/learner/dashboard`

## Execution — Code Quality Foundation
- [ ] Create `composer.json` (minimal: vlucas/phpdotenv, ramsey/uuid)
- [ ] Create `src/Common/Database/DB.php` (PDO wrapper with prepared statements)
- [ ] Create `src/Common/Http/Request.php`
- [ ] Create `src/Common/Http/Response.php`
- [ ] Create `src/Common/Http/Router.php`
- [ ] Create `src/Common/Validation/Validator.php`
- [ ] Create `src/Common/Security/Sanitizer.php`
- [ ] Create `src/Common/Logger/Logger.php`
- [ ] Create `src/Common/Helpers/` (functions.php, csrf.php)

## Verification
- [ ] Docker compose up and verify containers start
- [ ] Verify Nginx serves public/index.php
- [ ] Verify database migrations run
- [ ] Verify login route renders correct PHP view
- [ ] Verify role guard redirects unauthorized access
- [ ] Verify Tailwind builds correctly
