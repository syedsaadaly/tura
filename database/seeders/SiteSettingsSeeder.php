<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General / Brand
            ['key' => 'hero_line1',        'value' => 'TURA',        'type' => 'text',     'group' => 'general', 'label' => 'Hero Line 1'],
            ['key' => 'hero_line2',        'value' => 'APPAREL',     'type' => 'text',     'group' => 'general', 'label' => 'Hero Line 2'],
            ['key' => 'hero_tagline',      'value' => 'Premium Apparel Manufacturing Partner for Brands, Retailers & Distributors', 'type' => 'text', 'group' => 'general', 'label' => 'Hero Tagline'],
            ['key' => 'hero_sub',          'value' => 'Premium Apparel Manufacturing Partner for Brands, Retailers & Distributors. FBR Registered Manufacturing Unit.', 'type' => 'text', 'group' => 'general', 'label' => 'Footer Sub Text'],
            ['key' => 'about_text',        'value' => 'TURA Apparel is a professional apparel manufacturing unit, Registered in FBR focused on providing customized garment production solutions for local and international clients. We understand that every brand has unique requirements. That is why we offer flexible manufacturing services, low minimum order quantities (MOQ), premium craftsmanship, and personalized support throughout the production journey.', 'type' => 'textarea', 'group' => 'general', 'label' => 'About Text'],
            ['key' => 'meta_description',  'value' => 'TURA Apparel is a premium apparel manufacturing unit (FBR Registered) offering custom sportswear, baby garments, casual wear, and private label manufacturing for brands, retailers and distributors worldwide.', 'type' => 'textarea', 'group' => 'general', 'label' => 'Meta Description'],
            ['key' => 'logo',              'value' => null,           'type' => 'image',    'group' => 'general', 'label' => 'Site Logo'],
            ['key' => 'favicon',           'value' => null,           'type' => 'image',    'group' => 'general', 'label' => 'Favicon'],

            // Contact
            ['key' => 'contact_email',   'value' => 'info@turaapparel.com',  'type' => 'email', 'group' => 'contact', 'label' => 'Email'],
            ['key' => 'contact_phone',   'value' => '+92 300 0000000',       'type' => 'text',  'group' => 'contact', 'label' => 'Phone'],
            ['key' => 'contact_address', 'value' => 'Pakistan',              'type' => 'text',  'group' => 'contact', 'label' => 'Address'],

            // Social
            ['key' => 'social_whatsapp',  'value' => null, 'type' => 'url', 'group' => 'social', 'label' => 'WhatsApp'],
            ['key' => 'social_instagram', 'value' => null, 'type' => 'url', 'group' => 'social', 'label' => 'Instagram'],
            ['key' => 'social_linkedin',  'value' => null, 'type' => 'url', 'group' => 'social', 'label' => 'LinkedIn'],
            ['key' => 'social_facebook',  'value' => null, 'type' => 'url', 'group' => 'social', 'label' => 'Facebook'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
