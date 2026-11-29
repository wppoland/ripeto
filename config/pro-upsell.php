<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package ripeto-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Ripeto Pro',
    'url'        => 'https://plogins.com/ripeto-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'Ripeto reward coupon. Feature-complete PRO.',
        'pl' => 'Kupon nagrody za ponowne zamówienie. Kompletna wersja PRO.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Reward coupon', 'desc' => 'When a customer reorders, a coupon you choose is automatically applied to the cart, rewarding repeat purchases.'],
            'pl' => ['title' => 'Kupon nagrody', 'desc' => 'Gdy klient zamawia ponownie, wybrany przez Ciebie kupon sam trafia do koszyka jako nagroda za powtórny zakup.'],
        ],
        [
            'en' => ['title' => 'Resilient to bad codes', 'desc' => 'Invalid or expired codes are skipped silently, so the cart never breaks.'],
            'pl' => ['title' => 'Odporny na błędne kody', 'desc' => 'Nieprawidłowe lub wygasłe kody są pomijane po cichu, więc koszyk nigdy się nie psuje.'],
        ],
        [
            'en' => ['title' => 'Reward settings', 'desc' => 'Configure the coupon under WooCommerce > Reorder > "Reorder reward (Pro)".'],
            'pl' => ['title' => 'Ustawienia nagrody', 'desc' => 'Skonfiguruj kupon w WooCommerce > Reorder, w sekcji "Reorder reward (Pro)".'],
        ],
        [
            'en' => ['title' => 'Builds on the free plugin', 'desc' => 'Runs on top of the free Ripeto plugin; without it the add-on stays inactive.'],
            'pl' => ['title' => 'Rozszerza darmową wtyczkę', 'desc' => 'Działa na bazie darmowego Ripeto; bez niego dodatek się nie uruchamia.'],
        ],
    ],
];
