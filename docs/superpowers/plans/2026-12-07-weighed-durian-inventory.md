# Weighed Durian Inventory Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Sell individually weighed durians, grouped by variety, with prices calculated from per-kilogram rates.

**Architecture:** Preserve one Product per fruit and existing order relations. Store per-kilogram rate beside existing whole-fruit price, derive size and fruit price on admin save, filter catalog by category slug, and seed demo inventory and articles.

**Tech Stack:** Laravel, Eloquent, Blade, migrations, PHPUnit feature tests.

**Spec:** `docs/superpowers/specs/2026-12-07-weighed-durian-inventory-design.md`

## Global Constraints

- Existing order and checkout totals continue using `products.price`.
- Every admin-created listing represents one pre-weighed fruit.
- Use six seeded variety categories and existing local photos.

## Review Focus

- Gram-to-price rounding must be nearest rupiah; test 1,650 g at Rp150,000/kg gives Rp247,500.
- Invalid category slug must not accidentally filter to empty or expose inactive fruit; test active catalog filters.
- Stock remains one for admin-created fruit; verify server ignores a submitted larger stock.
- Legacy inventory stays hidden until admin reweighs it; verify unconfirmed rows cannot be reactivated directly.
- Display gram precision without rounding measured weight; verify 1,655 g displays as 1,655 kg.
- Seeders must be idempotent and preserve requested account-only credentials; verify seeded catalog counts on rerun.
- Existing purchase snapshots retain unit total price; run order workflow tests.

## Files

- Modify `app/Models/Product.php` for weight-derived grade and rate display.
- Create migration for `products.price_per_kg` and legacy backfill.
- Modify product Form Requests and `ProductController` to validate and calculate unit totals.
- Modify catalog controller and buyer/admin Blade pages for variety filters and per-fruit price details.
- Create `ProductSeeder` and `ArticleSeeder`; register them in `DatabaseSeeder`.
- Modify feature tests for pricing, filters, and seeder contents.

## Tasks

### Task 1: Pricing and inventory behavior — complete

- [x] Add failing feature coverage for product rate × measured weight, fixed stock of one, and S/M/L derived from weight.
- [x] Add category rate migration and backfill from each category's existing products.
- [x] Add category rate validation/editing and sync unsold fruit prices after rate changes.
- [x] Update request validation, model size derivation, and product create/update price calculation from category rate.
- [x] Update admin forms to collect measured grams and edit variety rate separately; show one fruit per row.
- [x] Run focused product feature tests.

### Task 2: Variety catalog — complete

- [x] Add failing coverage for category slug filtering and visible weight/rate/fruit total.
- [x] Pass active categories and selected slug to catalog view; filter active products by selected category.
- [x] Replace ready/preorder chips with variety filters and update product cards to show weight and both prices.
- [x] Paginate individual fruit listings so long inventory lists stay manageable.
- [x] Update landing and detail copy that describes per-fruit pricing as flat pricing.
- [x] Run catalog and browser rendering feature tests.

### Task 3: Demo catalog and articles — code complete, local DB pending credentials

- [x] Restore category and article seeders with six requested varieties and exact article titles.
- [x] Seed two sample weighed fruits per variety at each requested rate; set stock to one.
- [x] Update seeder assertions; run full feature suite and inspect final diff.
- [ ] Run migrations and seed configured PostgreSQL after fixing its invalid password authentication.

### Task 4: Legacy inventory safety — complete

- [x] Mark pre-migration products as unconfirmed and keep them out of all buyer sale flows.
- [x] Require admin to save a measured weight before listing legacy inventory again.
- [x] Preserve ordered products from category rate updates and admin edits.
- [x] Verify full feature suite and Blade compilation.

