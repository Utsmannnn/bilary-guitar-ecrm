# Bilary Guitar — Indie Stage Application Redesign

**Status:** Awaiting user review; design only, no application implementation started.
**Date:** 2026-12-30

## 1. Context and goal

Replace the current visual presentation throughout the Bilary Guitar application with the approved **Indie Stage** direction. The scope covers the customer storefront, authentication, and the admin/owner CRM. Keep the existing Laravel routes, controllers, data, validation, permissions, and business workflows intact. This is a presentation redesign, not a CRM feature or database change.

The repository is a Laravel Blade application. Customer pages extend `resources/views/layouts/app.blade.php`; operational pages extend `resources/views/layouts/admin.blade.php`. Shared styling currently lives in `public/css/bilary.css`. The home page already has a distinct editorial layout and an inline guitar illustration; these are existing local changes and must be reviewed and incorporated rather than blindly overwritten during implementation.

## 2. Design direction

### Indie Stage identity

- Use a charcoal / near-black foundation, warm off-white text and surfaces, saturated coral-orange for primary actions, and restrained electric-lime accents for emphasis and status.
- Use a strong display face or existing safe system stack with a compact, high-contrast hierarchy. Use expressive headline treatment on the storefront; preserve highly legible body copy, labels, data, and controls in admin.
- Put existing product photography and guitar details first. When a product has no photo, use a designed brand-consistent fallback treatment rather than fabricated product imagery or unrelated stock photos.
- Use a consistent set of buttons, badges, inputs, alerts, cards, tables, spacing, border treatments, focus states, and motion tokens across both layouts. Apply the same brand identity differently by purpose: expressive marketing surfaces for customers, calm operational surfaces for CRM users.

### Motion and accessibility

- Use brief CSS transitions for interactive feedback and small entrance reveals where content order is clear. Use restrained ambient/spotlight or guitar motion only where it supports the hero; do not use continuous motion on dense operational data.
- Do not make content, controls, validation, or actions depend on animation. Preserve native form submission and existing request/response behavior.
- Provide visible keyboard focus and semantic labels/structure. Respect `prefers-reduced-motion` by removing or minimizing nonessential transitions and all ambient/reveal motion.
- Avoid new front-end animation dependencies; use the existing Blade/CSS setup unless implementation investigation establishes a concrete need and gets separate approval.

## 3. Application areas and page treatment

### Storefront (`layouts.app`)

Retain one shared customer shell with responsive navigation, current authentication/cart affordances, session/error alerts, page content, and footer. Rework its visual shell and responsive menu without removing destinations or changing route names.

Apply the shared treatment to these existing screens, retaining all current content and interactions:

- Home: existing hero, guitar illustration, collections, offers/rewards, community, and testimonials; give it the strongest Indie Stage composition.
- Catalog and product detail: searchable/filterable product list, stock/series/category labels, safe soundcheck links, quantities, add-to-cart, bundle and upsell suggestions.
- Cart/checkout and order invoice/detail: item update/removal, voucher, shipping, payment, packing option, proof upload, and current status/rewards information.
- Custom guitar/PO request.
- Chat and complaint/ticket forms.
- Testimonials and customer profile/order history.
- Loyalty and membership points.

### Authentication (`layouts.app`)

Treat login and registration as focused entry screens within the shared brand, with responsive composition, clear validation/error states, keyboard focus, and preserved POST actions, CSRF, remember-me, referral and membership copy. Do not introduce new authentication flows. Do not expose demo credentials in redesigned public UI; preserve real authentication behavior and never surface secrets.

### Operations (`layouts.admin`)

Keep all current role-gated destinations and the owner/admin distinction. Rework the header/sidebar/content frame as an operational CRM shell with compact navigation, clear active state, accessible responsive navigation, and readable content width. Use consistent operational page headings, action placement, cards, forms, status badges, and scrollable table containers.

Cover the existing admin dashboard; customer database/export; product list/create/edit/delete; order list/detail/status updates; voucher list/create/toggle/delete; testimonial moderation; complaints; live chat; and email logs. Keep current authorization, actions, confirmation/validation semantics, and all values/data. Dashboard KPIs, membership distribution, complaint summaries, top products, low-stock alerts, and recent orders remain present and legible. Owner-only or admin-only links remain governed by existing permissions.

## 4. Architecture and implementation boundary

**Recommended approach:** preserve the two existing Blade layout boundaries and route/controller contracts. Establish shared visual tokens and reusable CSS patterns in the existing stylesheet, then update the shared layout markup and only the individual views that need a structural hook to support the new composition or responsive behavior. Use narrowly named layout/page classes to avoid accidental restyling of unrelated/admin controls. Do not rewrite every Blade screen independently and do not introduce a new component framework solely for this refresh.

No database schema, records, seeds, payment/email/Zoho services, business rules, route names, controller behavior, or authorization policy changes are in scope. Do not change dependency manifests for animation or visual libraries. Preserve existing local modifications and avoid replacing whole files without reconciling their current state first.

## 5. Responsive behavior

- Wide screens: customer navigation remains readable without clipping; use editorial hero/product composition. Admin presents persistent navigation and a clear data workspace.
- Compact/tablet screens: layouts reflow, controls keep practical hit areas, and admin navigation can collapse using accessible state/controls.
- Phone: content becomes a single-column flow; actions remain visible and usable; long CRM/product tables stay within a labelled horizontal-scroll container rather than widening the viewport. Forms, cards, navigation, chat, and checkout must not cause page-level horizontal overflow.
- Do not remove information on smaller screens merely to fit; reflow or use an explicit scroll region.

## 6. Validation and acceptance criteria

1. `npm run build` succeeds; run the narrow relevant Laravel tests plus the existing suite when practical.
2. Run PHP syntax checks on changed Blade/PHP-adjacent files as applicable, `vendor/bin/pint --dirty --format agent` if PHP files changed, and `git diff --check`.
3. Browser QA covers customer home, catalog/detail, cart/checkout, login/register, chat or complaint, and admin dashboard plus representative operational list/form/detail screens. Use desktop and phone viewports.
4. Confirm route destinations, menu state, forms, CSRF/method fields, validation and session messages, role-dependent navigation, and operational controls remain wired to their original actions.
5. Confirm keyboard-visible focus, reduced-motion behavior, readable text/status contrast, and no page-level horizontal overflow on phone. Confirm long tables scroll inside their own region.
6. Confirm no schema/data/service changes and no new runtime dependencies.
7. Review before/after screenshots and report verification results and any blocked checks without claiming unrun checks passed.

## 7. Out of scope

- Database/schema/seed changes or touching the user's MySQL/service configuration.
- New CRM features, business rules, payment/auth flows, endpoints, or permission changes.
- Replacing Bilary product content or product photos with unrelated products/assets.
- Third-party font, icon, animation, or component-library dependency additions.
- Committing or publishing changes unless the user separately asks.

## 8. Implementation sequence after spec approval

1. Recheck working-tree status and inspect every target Blade/CSS file and repo-specific rule before editing; preserve unrelated local work.
2. Introduce the coherent Indie Stage tokens and shared storefront/admin layout patterns.
3. Apply focused page-specific structure where necessary, beginning with common customer/catalog/auth flows and CRM dashboard/table/form patterns; then complete remaining scoped screens.
4. Implement responsive menu/table behavior, focus states, and reduced-motion-aware CSS.
5. Run build, tests, PHP formatting/syntax, diff checks, and browser QA from Section 6; fix regressions before reporting.
