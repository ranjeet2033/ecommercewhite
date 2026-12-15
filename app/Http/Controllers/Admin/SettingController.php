<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Setting;
use App\Support\Brand;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [
            // White-Label Brand Identity
            'brand_name'               => 'nullable|string|max:40',
            'brand_full_name'          => 'nullable|string|max:120',
            'brand_tagline'            => 'nullable|string|max:120',
            'brand_domain'             => 'nullable|string|max:120',
            'brand_description'        => 'nullable|string|max:500',
            'brand_currency'           => 'nullable|string|max:10',
            'brand_gstin'              => 'nullable|string|max:40',
            'brand_primary_color'      => 'nullable|string|max:20',
            'brand_accent_color'       => 'nullable|string|max:20',
            'brand_announcement_men'   => 'nullable|string|max:180',
            'brand_announcement_women' => 'nullable|string|max:180',
            'brand_logo'               => 'nullable|file|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'brand_favicon'            => 'nullable|file|mimes:png,svg,ico,webp,jpg,jpeg|max:2048',

            // Commerce & Taxes
            'shipping_rate_limit' => 'required|numeric|min:0',
            'shipping_charge'     => 'required|numeric|min:0',
            'gst_rate_default'    => 'required|numeric|min:0|max:100',

            // Payment Gateways (Razorpay + Cashfree)
            'razorpay_enabled'    => 'nullable|boolean',
            'razorpay_key_id'     => 'nullable|string|max:120',
            'razorpay_key_secret' => 'nullable|string|max:160',
            'cashfree_enabled'    => 'nullable|boolean',
            'cashfree_env'        => 'nullable|in:sandbox,production',
            'cashfree_app_id'     => 'nullable|string|max:120',
            'cashfree_secret_key' => 'nullable|string|max:160',

            // Store Contact & Socials
            'store_phone'         => 'nullable|string|max:50',
            'store_whatsapp'      => 'nullable|string|max:50',
            'whatsapp_enabled'    => 'nullable|boolean',
            'store_email'         => 'nullable|email|max:100',
            'store_address'       => 'nullable|string|max:255',
            'business_hours'      => 'nullable|string|max:100',
            'instagram_url'       => 'nullable|url|max:255',
            'facebook_url'        => 'nullable|url|max:255',
            'youtube_url'         => 'nullable|url|max:255',
            'pinterest_url'       => 'nullable|url|max:255',

            // White-Label CMS Content & Policies
            'privacy_policy_content'   => 'nullable|string|max:5000',
            'terms_content'            => 'nullable|string|max:5000',
            'shipping_policy_content'  => 'nullable|string|max:5000',
            'returns_policy_content'   => 'nullable|string|max:5000',
            'cod_policy_content'       => 'nullable|string|max:5000',
            'drop_care_policy_content' => 'nullable|string|max:5000',
            'faqs_content'             => 'nullable|string|max:5000',
            'about_headline'           => 'nullable|string|max:255',
            'about_story_p1'           => 'nullable|string|max:2000',
            'about_story_p2'           => 'nullable|string|max:2000',
            'story_headline'           => 'nullable|string|max:255',
            'story_quote'              => 'nullable|string|max:500',
            'story_intro'              => 'nullable|string|max:2000',
            'story_founders'           => 'nullable|string|max:2000',
            'story_timeline'           => 'nullable|string|max:4000',
            'story_closing_quote'      => 'nullable|string|max:500',
            'story_closing_sub'        => 'nullable|string|max:500',

            // Integrations
            'shiprocket_email'           => 'nullable|email',
            'shiprocket_password'        => 'nullable|string|min:4',
            'shiprocket_pickup_location' => 'nullable|string',
            'google_client_id'           => 'nullable|string',
            'google_client_secret'       => 'nullable|string',
            'google_redirect_uri'        => 'nullable|url',
            'google_maps_api_key'        => 'nullable|string',
        ];

        $request->validate($rules);

        $brandDir = public_path('uploads/brand');
        if ($request->hasFile('brand_logo')) {
            if (!is_dir($brandDir)) {
                mkdir($brandDir, 0755, true);
            }
            $file = $request->file('brand_logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($brandDir, $filename);
            Setting::setVal('brand_logo', 'uploads/brand/' . $filename);
        }

        if ($request->hasFile('brand_favicon')) {
            if (!is_dir($brandDir)) {
                mkdir($brandDir, 0755, true);
            }
            $file = $request->file('brand_favicon');
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($brandDir, $filename);
            Setting::setVal('brand_favicon', 'uploads/brand/' . $filename);
        }

        $textKeys = [
            'brand_name',
            'brand_full_name',
            'brand_tagline',
            'brand_domain',
            'brand_description',
            'brand_currency',
            'brand_gstin',
            'brand_primary_color',
            'brand_accent_color',
            'brand_announcement_men',
            'brand_announcement_women',
            'shipping_rate_limit',
            'shipping_charge',
            'gst_rate_default',
            'razorpay_key_id',
            'razorpay_key_secret',
            'cashfree_env',
            'cashfree_app_id',
            'cashfree_secret_key',
            'store_phone',
            'store_whatsapp',
            'store_email',
            'store_address',
            'business_hours',
            'instagram_url',
            'facebook_url',
            'youtube_url',
            'pinterest_url',
            'shiprocket_email',
            'shiprocket_password',
            'shiprocket_pickup_location',
            'google_client_id',
            'google_client_secret',
            'google_redirect_uri',
            'google_maps_api_key',
            'privacy_policy_content',
            'terms_content',
            'shipping_policy_content',
            'returns_policy_content',
            'cod_policy_content',
            'drop_care_policy_content',
            'faqs_content',
            'about_headline',
            'about_story_p1',
            'about_story_p2',
            'story_headline',
            'story_quote',
            'story_intro',
            'story_founders',
            'story_timeline',
            'story_closing_quote',
            'story_closing_sub',
        ];

        foreach ($textKeys as $key) {
            if ($request->exists($key)) {
                Setting::setVal($key, $request->input($key) ?? '');
            }
        }

        if ($request->boolean('_cms_present') || $request->exists('whatsapp_enabled')) {
            Setting::setVal('whatsapp_enabled', $request->boolean('whatsapp_enabled') ? '1' : '0');
        }

        if ($request->boolean('_payment_settings_present')) {
            Setting::setVal('razorpay_enabled', $request->boolean('razorpay_enabled') ? '1' : '0');
            Setting::setVal('cashfree_enabled', $request->boolean('cashfree_enabled') ? '1' : '0');
        } else {
            if ($request->exists('razorpay_enabled')) {
                Setting::setVal('razorpay_enabled', $request->boolean('razorpay_enabled') ? '1' : '0');
            }
            if ($request->exists('cashfree_enabled')) {
                Setting::setVal('cashfree_enabled', $request->boolean('cashfree_enabled') ? '1' : '0');
            }
        }

        Brand::resetCache();

        AdminActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_settings',
            'details' => json_encode([
                'brand_name' => $request->input('brand_name'),
                'brand_domain' => $request->input('brand_domain'),
                'shipping_rate_limit' => $request->shipping_rate_limit,
                'shipping_charge' => $request->shipping_charge,
                'gst_rate_default' => $request->gst_rate_default,
            ]),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'White-label brand & store settings updated across the entire storefront.');
    }
}
