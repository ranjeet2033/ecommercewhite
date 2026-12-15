<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

class Brand
{
    protected static ?bool $hasTable = null;

    protected static function hasSettingsTable(): bool
    {
        if (static::$hasTable !== null) {
            return static::$hasTable;
        }
        try {
            return static::$hasTable = Schema::hasTable('settings');
        } catch (\Throwable) {
            return static::$hasTable = false;
        }
    }

    public static function setting(string $key, mixed $default = null): mixed
    {
        if (!static::hasSettingsTable()) {
            return $default;
        }
        try {
            $val = Setting::getVal($key);
            return ($val !== null && $val !== '') ? $val : $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function resetCache(): void
    {
        static::$hasTable = null;
        Setting::clearCache();
    }

    public static function name(): string
    {
        return (string) static::setting('brand_name', config('whitelabel.name', 'JYC'));
    }

    public static function fullName(): string
    {
        return (string) static::setting('brand_full_name', config('whitelabel.full_name', 'JY Collection'));
    }

    public static function tagline(): string
    {
        return (string) static::setting('brand_tagline', config('whitelabel.tagline', 'Wear Your Style'));
    }

    public static function domain(): string
    {
        return (string) static::setting('brand_domain', config('whitelabel.domain', 'jycollection.in'));
    }

    public static function description(): string
    {
        return (string) static::setting('brand_description', config('whitelabel.description', 'Heavyweight streetwear studio crafted for modern rotation.'));
    }

    public static function logo(): string
    {
        $path = (string) static::setting('brand_logo', config('whitelabel.logo', 'images/logo.png'));
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        return asset(ltrim($path, '/'));
    }

    public static function logoRaw(): string
    {
        return (string) static::setting('brand_logo', config('whitelabel.logo', 'images/logo.png'));
    }

    public static function favicon(): string
    {
        $path = (string) static::setting('brand_favicon', config('whitelabel.favicon', 'favicon.svg'));
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        return asset(ltrim($path, '/'));
    }

    public static function faviconRaw(): string
    {
        return (string) static::setting('brand_favicon', config('whitelabel.favicon', 'favicon.svg'));
    }

    public static function primaryColor(): string
    {
        return (string) static::setting('brand_primary_color', config('whitelabel.primary_color', '#2563eb'));
    }

    public static function accentColor(): string
    {
        return (string) static::setting('brand_accent_color', config('whitelabel.accent_color', '#38bdf8'));
    }

    public static function currency(): string
    {
        return (string) static::setting('brand_currency', config('whitelabel.currency_symbol', '₹'));
    }

    public static function gstin(): string
    {
        return (string) static::setting('brand_gstin', config('whitelabel.gstin', ''));
    }

    public static function email(): string
    {
        return (string) static::setting('store_email', config('whitelabel.email', 'support@jycollection.in'));
    }

    public static function phone(): string
    {
        return (string) static::setting('store_phone', config('whitelabel.phone', '+91 91315 51183'));
    }

    public static function whatsapp(): string
    {
        return (string) static::setting('store_whatsapp', config('whitelabel.whatsapp', '919131551183'));
    }

    public static function address(): string
    {
        return (string) static::setting('store_address', config('whitelabel.address', 'Studio Hub, New Delhi, India'));
    }

    public static function businessHours(): string
    {
        return (string) static::setting('business_hours', config('whitelabel.business_hours', 'Mon - Sat: 10:00 AM - 8:00 PM IST'));
    }

    public static function announcement(string $gender = 'men'): string
    {
        if ($gender === 'women') {
            return (string) static::setting('brand_announcement_women', config('whitelabel.announcement_women', 'WOMEN GEN-Z STREETWEAR DROPS'));
        }
        return (string) static::setting('brand_announcement_men', config('whitelabel.announcement_men', '240 GSM HEAVYWEIGHT GEN-Z DROPS'));
    }

    public static function social(string $network, string $fallback = ''): string
    {
        return (string) static::setting($network . '_url', $fallback);
    }

    public static function page(string $key, string $default = ''): string
    {
        return (string) static::setting($key, $default);
    }

    public static function privacyPolicy(): string
    {
        $brandName = static::name();
        $fullName = static::fullName();
        $domain = static::domain();
        $email = static::email();
        $default = "{$fullName} ({$brandName}, accessible at {$domain}) respects your privacy and protects your personal data with 256-bit SSL encryption across all browsing and checkout sessions. Customer contact details, shipping addresses, and order records are collected strictly for order fulfillment, courier updates, customer support, and legally required tax invoicing. We never sell or rent customer data to third parties. For privacy requests or data removal inquiries, email {$email}.";
        return (string) static::setting('privacy_policy_content', $default);
    }

    public static function termsPolicy(): string
    {
        $brandName = static::name();
        $fullName = static::fullName();
        $domain = static::domain();
        $default = "By placing an order on {$brandName} ({$domain}), you agree to provide accurate delivery, contact, and sizing information. Product colors may vary slightly due to studio lighting or screen calibration. All original designs, graphics, lookbook photography, and brand marks remain the intellectual property of {$fullName}.";
        return (string) static::setting('terms_content', $default);
    }

    public static function shippingPolicy(): string
    {
        $currency = static::currency();
        $freeLimit = number_format((float) static::setting('shipping_rate_limit', '1999'), 0);
        $shipFee = number_format((float) static::setting('shipping_charge', '99'), 0);
        $default = "Free Express Shipping applies automatically on orders of {$currency}{$freeLimit} or above. Flat {$currency}{$shipFee} delivery fee below {$currency}{$freeLimit}.\nAll in-stock items dispatch within 24–48 business hours.\nEstimated Pan-India delivery in 3–5 working days via verified courier partners.";
        $raw = (string) static::setting('shipping_policy_content', $default);
        return $raw;
    }

    public static function returnsPolicy(): string
    {
        $default = "We offer a 7-day return and exchange policy from the date of delivery on unworn items with original tags and packaging intact.\nFree reverse pickup is available for hassle-free size swaps.\nApproved refunds are processed to the original payment method or Store Wallet within 5 business days.";
        return (string) static::setting('returns_policy_content', $default);
    }

    public static function codPolicy(): string
    {
        $default = "Free cancellation is allowed within 6 hours or prior to courier dispatch.\nHigh-value COD orders may require phone/WhatsApp verification before dispatch.\nRepeated refusal of delivered COD parcels may restrict COD access.";
        return (string) static::setting('cod_policy_content', $default);
    }

    public static function lines(string $raw): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw) ?: [])));
    }

    public static function faqs(): array
    {
        $brandName = static::name();
        $default = "How do {$brandName} garments fit? | Most styles feature a relaxed studio fit true to size. Check the size guide on any product page before ordering.\nHow do I track my shipment? | Enter your tracking ID or order reference on the Track Order page for live courier checkpoints.\nHow does 7-day exchange work? | Simply reach out via WhatsApp or email within 7 days of delivery with your order number for a quick size swap.";
        $raw = (string) static::setting('faqs_content', $default);
        $items = [];
        foreach (static::lines($raw) as $line) {
            if (str_contains($line, '|')) {
                [$q, $a] = array_map('trim', explode('|', $line, 2));
                if ($q !== '' && $a !== '') {
                    $items[] = ['q' => $q, 'a' => $a];
                }
            }
        }
        return $items;
    }

    public static function founders(): array
    {
        $default = "Naveen Navrange | Founder & Creative Lead\nGajendra Markande | Co-Founder & Production\nOmkar Banjare | Co-Founder & Operations";
        $raw = (string) static::setting('story_founders', $default);
        $items = [];
        foreach (static::lines($raw) as $line) {
            if (str_contains($line, '|')) {
                [$name, $role] = array_map('trim', explode('|', $line, 2));
                if ($name !== '') {
                    $items[] = ['name' => $name, 'role' => $role];
                }
            } else {
                $items[] = ['name' => $line, 'role' => 'Co-Founder'];
            }
        }
        return $items;
    }

    public static function timeline(): array
    {
        $brandName = static::name();
        $fullName = static::fullName();
        $default = "Chapter 01 | Origin & Vision | Before {$brandName}, the journey started with a clear goal: replace flimsy fast fashion with heavyweight studio essentials.\nChapter 02 | Sourcing & Craft | Partnered directly with certified textile mills and print labs to perfect fabric density and stitching durability.\nChapter 03 | Studio Launch | {$fullName} ({$brandName}) launched ready-to-wear drops crafted for everyday street comfort and durability.\nChapter 04 | Pan-India Community | Delivering thousands of verified drops across India with fast dispatch and transparent quality standards.";
        $raw = (string) static::setting('story_timeline', $default);
        $items = [];
        foreach (static::lines($raw) as $line) {
            $parts = array_map('trim', explode('|', $line, 3));
            if (count($parts) === 3) {
                $items[] = ['year' => $parts[0], 'title' => $parts[1], 'text' => $parts[2]];
            }
        }
        return $items;
    }

    public static function whatsappEnabled(): bool
    {
        return static::setting('whatsapp_enabled', '1') === '1';
    }

    /**
     * Compact array shared globally to Blade views as $brand.
     */
    public static function toArray(): array
    {
        return [
            'name' => static::name(),
            'full_name' => static::fullName(),
            'tagline' => static::tagline(),
            'domain' => static::domain(),
            'description' => static::description(),
            'logo' => static::logo(),
            'logo_raw' => static::logoRaw(),
            'favicon' => static::favicon(),
            'primary_color' => static::primaryColor(),
            'accent_color' => static::accentColor(),
            'currency' => static::currency(),
            'gstin' => static::gstin(),
            'email' => static::email(),
            'phone' => static::phone(),
            'whatsapp' => static::whatsapp(),
            'address' => static::address(),
            'hours' => static::businessHours(),
        ];
    }
}
