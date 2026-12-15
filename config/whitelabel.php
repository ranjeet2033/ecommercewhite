<?php

return [
    /*
    |--------------------------------------------------------------------------
    | White-Label Brand Identity Defaults
    |--------------------------------------------------------------------------
    | Fallback values when not yet customized in Admin -> Store Settings.
    | Any buyer can rebrand cleanly from Admin Panel or .env variables.
    */
    'name' => env('BRAND_NAME', 'JYC'),
    'full_name' => env('BRAND_FULL_NAME', 'JY Collection'),
    'tagline' => env('BRAND_TAGLINE', 'Wear Your Style'),
    'domain' => env('BRAND_DOMAIN', 'jycollection.in'),
    'description' => env('BRAND_DESCRIPTION', 'Gen-Z streetwear crafted with heavyweight combed cotton, boxy studio fits, and clean silhouettes.'),
    'logo' => env('BRAND_LOGO', 'images/logo.png'),
    'favicon' => env('BRAND_FAVICON', 'favicon.svg'),

    'primary_color' => env('BRAND_PRIMARY_COLOR', '#2563eb'),
    'accent_color' => env('BRAND_ACCENT_COLOR', '#38bdf8'),

    'currency_symbol' => env('BRAND_CURRENCY', '₹'),
    'gstin' => env('BRAND_GSTIN', ''),

    'email' => env('BRAND_EMAIL', 'support@jycollection.in'),
    'phone' => env('BRAND_PHONE', '+91 91315 51183'),
    'whatsapp' => env('BRAND_WHATSAPP', '919131551183'),
    'address' => env('BRAND_ADDRESS', 'Studio Hub, New Delhi, India'),
    'business_hours' => env('BRAND_HOURS', 'Mon - Sat: 10:00 AM - 8:00 PM IST'),

    'announcement_men' => env('BRAND_ANNOUNCEMENT_MEN', '240 GSM HEAVYWEIGHT GEN-Z DROPS'),
    'announcement_women' => env('BRAND_ANNOUNCEMENT_WOMEN', 'WOMEN GEN-Z STREETWEAR DROPS'),
];
