# Indie Stage Application Redesign Implementation Plan

> **For agentic workers:** Execute this plan task-by-task in this session with explicit checkpoints. Do not commit changes unless the user separately asks.

**Goal:** Restyle Bilary Guitar's customer storefront, authentication, and admin/owner CRM in the approved Indie Stage visual direction without changing routes, business behavior, data, or permissions.

**Architecture:** Keep the current two Blade layout boundaries (`layouts.app` and `layouts.admin`) and existing routes/controllers. Extend the existing stylesheet with namespaced visual tokens and shared patterns, adjust shared layouts and only the views requiring structural hooks, then verify full routes and responsive behavior.

**Tech Stack:** Laravel 13, PHP 8.4, Blade, plain CSS, Vite, PHPUnit.

**Spec:** `docs/superpowers/specs/2026-12-30-indie-stage-application-redesign-design.md`

## Global Constraints

- Preserve every existing route, controller, form action/method, CSRF token, permission check, data value, and CRM workflow.
- Do not change database schema, records, seeders, services, or package/dependency manifests.
- Keep Bilary Guitar and its guitar/catalog content; do not fabricate product imagery or replace it with unrelated assets.
- Use charcoal, warm off-white, coral-orange, and restrained electric-lime accents; make admin operationally calm and legible.
- Keep CSS motion nonessential, light, and disabled/minimized under `prefers-reduced-motion`.
- Preserve local uncommitted work; do not overwrite files without re-reading and reconciling current contents.
- Do not commit or publish.

---

## File map

- `public/css/bilary.css`: add or revise namespaced tokens, customer/admin/auth component styling, responsive rules, focus and reduced-motion rules.
- `resources/views/layouts/app.blade.php`: customer shell, navigation/menu, page alerts, footer; add only needed structural classes/hooks.
- `resources/views/layouts/admin.blade.php`: admin shell/navigation, responsive toggle if needed, alerts, content workspace; preserve role checks and route destinations.
- `resources/views/home.blade.php`: reconcile existing locally modified hero/illustration and apply Indie Stage composition without removing current sections/data.
- `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`: add focused auth composition hooks; preserve fields/actions and remove public demo credential display.
- Customer views: `resources/views/products/index.blade.php`, `products/show.blade.php`, `orders/cart.blade.php`, `orders/show.blade.php`, `orders/custom.blade.php`, `chat/index.blade.php`, `complaints/index.blade.php`, `testimonials/index.blade.php`, `profile/index.blade.php`, `loyalty/index.blade.php`: add minimal semantic classes/hooks only where shared styling cannot target existing structure safely.
- Admin views: `resources/views/admin/dashboard.blade.php`, `admin/customers/index.blade.php`, `admin/products/index.blade.php`, `admin/products/form.blade.php`, `admin/orders/index.blade.php`, `admin/orders/show.blade.php`, `admin/vouchers/index.blade.php`, `admin/testimonials/index.blade.php`, `admin/complaints/index.blade.php`, `admin/chat/index.blade.php`, `admin/emails/index.blade.php`: add minimal component/page hooks only where needed; preserve existing content and control behavior.
- Tests: create focused feature tests in `tests/Feature/` for shell rendering, authentication-page safety, role-gated admin shell, and route/form preservation if existing test setup supports fixtures without touching production services.

## Task 1: Baseline, rules, and safe test setup

**Files:** Read only initially; tests may be added under `tests/Feature/` after inspecting existing test conventions.

- [ ] Recheck `git status --short`, branch, and existing diff for all target files; record which changes predate this task.
- [ ] Check whether `.ai/rules` exists; if present, read index, all matching rule files, and search relevant keywords before any code edit.
- [ ] Inspect both layouts, the existing CSS in full, every listed view, routes, and existing auth/model factories needed for safe feature tests.
- [ ] Inspect PHPUnit configuration and test environment; ensure test execution uses isolated test storage/database and never changes MySQL/service configuration.
- [ ] Run baseline `npm run build` and current PHPUnit suite, record actual output, and distinguish pre-existing failures from new failures.

## Task 2: Design regression tests

**Files:** Create narrowly scoped tests under `tests/Feature/` after confirming current factories and route behavior.

- [ ] Add a storefront-shell test asserting the home response contains the new design shell markers while retaining primary product navigation.
- [ ] Add login/register page assertions proving the pages render, retain expected form fields/actions, and the login page no longer renders seeded demo password text.
- [ ] Add an admin-shell test using the existing role/user factory patterns; assert the dashboard is available to authorized roles and that role-gated admin links remain correctly restricted.
- [ ] Add/extend route render tests only for views that can be safely reached with existing factories and no external service calls; avoid brittle snapshots and asserting CSS details beyond stable shell classes.
- [ ] Run each new narrow test and confirm failures are due to not-yet-present assertions before implementation.

## Task 3: Shared design tokens and component system

**Files:** Modify `public/css/bilary.css` only after re-reading its current full contents; keep existing home styling where it remains useful and remove/override conflicting rules deliberately.

- [ ] Define scoped Indie Stage color, spacing, radius, type, shadow, focus, and motion tokens under explicit customer/admin page roots.
- [ ] Implement reusable styles for typography, links, buttons, cards, badges/statuses, form controls, alerts, tables, empty states, and pagination/actions using existing markup where possible.
- [ ] Add mobile breakpoints for layout reflow, touch-sized controls, scrollable table wrappers, and no page-level horizontal overflow.
- [ ] Add reduced-motion overrides for all newly introduced transitions, reveals, and ambient hero movement.
- [ ] Run `npm run build` (CSS is served directly today; build also confirms the existing frontend pipeline remains healthy) and the narrow design-shell tests.

## Task 4: Customer shell and Indie Stage home

**Files:** Modify `resources/views/layouts/app.blade.php`, `resources/views/home.blade.php`, `public/css/bilary.css`.

- [ ] Restyle shared customer navigation, mobile menu states, alerts, footer, and page content frame with existing destinations and authentication/cart affordances intact.
- [ ] Preserve the existing inline guitar illustration and current home sections (hero, products, guides, community, offers/rewards, testimonials); apply the approved Indie Stage composition and motion without replacing content.
- [ ] Ensure navigation menu is keyboard operable, exposes accurate expanded state and controls, closes predictably, and focus remains visible.
- [ ] Implement storefront-feature regression assertions and exercise mobile/desktop browser navigation and page widths.

## Task 5: Authentication and customer screens

**Files:** Modify login/register views and the customer views enumerated in the File map only when hooks are needed; CSS remains in `public/css/bilary.css`.

- [ ] Add the focused authentication layout treatment while preserving POST routes, CSRF, validation, remember-me, referral, membership copy, and field IDs/names.
- [ ] Remove the UI block that publicly prints demo account credentials from the login screen; do not alter credential validation or seeded accounts.
- [ ] Apply shared Indie Stage treatments to catalog, product details, cart/checkout, order detail, custom request, chat, complaints, testimonials, profile/history, and loyalty screens, preserving each screen's current dynamic data and actions.
- [ ] Ensure forms/errors, status badges, recommendations, chat messages, and table/content areas remain legible and usable at narrow widths.
- [ ] Run relevant regression tests and manually exercise safe GET routes; do not submit real checkout/payment, complaint, or chat writes during QA.

## Task 6: Admin/owner shell and operations pages

**Files:** Modify `resources/views/layouts/admin.blade.php`, admin Blade views enumerated in the File map as necessary, and `public/css/bilary.css`.

- [ ] Add a stable `admin-page` scope and restyle header, compact navigation, active links, user identity, alerts, and content workspace while preserving original routes and `@if` role gates.
- [ ] Implement accessible responsive navigation at phone/tablet widths; maintain every destination and owner/admin difference.
- [ ] Restyle dashboard KPI cards and tables; customer export/list; product list/forms; orders list/detail; vouchers; testimonial moderation; complaints; live chat; and email logs using shared operational patterns.
- [ ] Keep wide data tables inside labelled horizontally scrollable regions; keep status text distinguishable without relying on color alone.
- [ ] Verify list/detail/form routes under authorized seeded/factory test identities and assert no role-gated action is exposed to disallowed roles.

## Task 7: Full verification and visual QA

**Files:** Any source/test files needing corrections from earlier tasks.

- [ ] Run `npm run build`.
- [ ] Run the narrow new/affected PHPUnit tests, then `php artisan test --compact` using safe isolated test configuration; report exact pass/fail counts.
- [ ] Run PHP syntax checks for changed PHP files, `vendor/bin/pint --dirty --format agent` if PHP files changed, and `git diff --check`.
- [ ] Run browser QA on desktop and phone viewport for home, catalog/detail, cart, login/register, chat/complaint, admin dashboard, an operational list, and an operational form/detail.
- [ ] Check menu keyboard behavior, visible focus, reduced motion, long-table scrolling, contrast/readability, and absence of page-level horizontal overflow.
- [ ] Review final diff to confirm only intended UI/test changes, no database/service/dependency modifications, and no overwriting of pre-existing local changes. Report blocked or unrun checks plainly.
