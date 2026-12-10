# SDD ledger — plan: docs/superpowers/plans/2026-12-07-weighed-durian-inventory.md

- Ruling: Put per-kilogram price on Category and snapshot it on each Product — one rate belongs to each variety and avoids repeated seller entry — cost if wrong: category rate edits change unsold fruits.
- Ruling: Keep one product row per physical fruit. Legacy rows stay unavailable until admin confirms a fresh measured weight, preventing old aggregate stock from appearing as individual fruits.
- Ruling: Format measured weights to gram precision and trim trailing zeroes, so displayed weight still matches scale reading.
- RED→GREEN: `test_admin_saves_one_weighed_fruit_and_calculates_price_from_kilogram_rate`; first run failed on missing rate/size validation, then passed after product pricing changes.
- RED→GREEN: `test_buyer_can_filter_weighed_fruit_by_variety_and_see_unit_rate`; first run failed because category filters were ignored, then implementation passed filtering and displayed weight/rate/total.
- RED→GREEN: `test_buyer_catalog_paginates_individual_fruit_listings`; first run showed all 13 rows without pagination, then passed after 12-row pages were added.
- Verified: `php artisan test` — 38 tests / 262 assertions passed, including legacy inventory visibility and gram precision.
- Verified: `php artisan view:cache && php artisan view:clear` — both passed.
- Verified: `git diff --check` — passed.
- Blocked external state: `php artisan migrate --seed` cannot authenticate to PostgreSQL role `duren` at `127.0.0.1:5432`; configured database received no schema/data changes.
