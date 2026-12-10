# Weighed Durian Inventory

## Intent

Sell individual, already-weighed durians. Each fruit has its own weight and calculated total price, while buyers browse by six durian varieties.

## Goals

- Admin sets variety rate per kilogram once, then enters each fruit's actual weight in grams.
- App calculates fruit price as `rate × grams / 1000`, rounded to nearest rupiah.
- Each admin-created ready-stock row represents one fruit.
- Buyer catalog filters by variety and shows each available fruit's weight, rate, and total price.
- Seed six varieties, sample weighed inventory, and the three requested articles.

## Non-goals

- Do not change cart, checkout, payment, or order status flow.
- Do not add image generation; reuse local variety photos.
- Keep existing S/M/L label, derived from weight: under 1.5 kg is S, under 2.5 kg is M, otherwise L.

## Approaches

- Store one row per variety and model fruit lots separately: clean catalog model, but requires changing cart and order relations.
- Store one row per weighed fruit and group the catalog by variety: reuses current product and order relations; chosen for smallest complete change.
- Store only variety rows and let buyers request weight: conflicts with the decision to sell fruit that is already weighed.

## Constraints and implementation calls

- Existing `products.price` remains the whole-fruit price used by orders; products snapshot category `price_per_kg` when listed.
- Category rate changes recalculate unsold inventory; products already attached to orders remain unchanged.
- Each product row has ready stock of one fruit; existing order-item quantity and stock locking continue to apply.
- Existing rows become unavailable for sale until admin confirms their measured weight; this keeps legacy aggregate stock from being sold as weighed fruit.
- Display weight to gram precision, trimming unnecessary trailing zeroes.
- Catalog filters use category slugs and server-rendered links.
- Seed weights are sample inventory values and can be replaced by admin scale readings.
- Articles use existing local cover images and publish through the existing article model.
