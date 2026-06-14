<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title'             => 'Custom Apparel Manufacturing',
                'slug'              => 'custom-apparel-manufacturing',
                'short_description' => 'We manufacture garments according to your specifications, designs, measurements, and branding requirements.',
                'full_description'  => 'Our custom apparel manufacturing service covers everything from design consultation to final delivery. We work with your team to understand exact specifications, select appropriate fabrics, and produce garments that perfectly represent your brand identity.',
                'features'          => ['Custom Designs & Patterns','Precise Measurements','Brand Integration','All Fabric Types','Private Labeling','Sample Development'],
                'price_from'        => null,
                'moq'               => 'Contact for MOQ',
                'sort_order'        => 1,
                'is_active'         => true,
            ],
            [
                'title'             => 'Sportswear Manufacturing',
                'slug'              => 'sportswear-manufacturing',
                'short_description' => 'High-performance sports apparel including team jerseys, training wear, gym wear, and activewear for clubs and brands.',
                'full_description'  => 'We produce a wide range of sports apparel with performance fabrics, sublimation printing, and custom designs for teams and sports brands.',
                'features'          => ['Football Jerseys','Cricket Uniforms','Basketball Kits','Training Wear','Gym & Activewear','Performance Sportswear'],
                'price_from'        => null,
                'moq'               => 'Contact for MOQ',
                'sort_order'        => 2,
                'is_active'         => true,
            ],
            [
                'title'             => 'Baby Garments Manufacturing',
                'slug'              => 'baby-garments-manufacturing',
                'short_description' => 'Comfortable and high-quality baby apparel crafted with premium, infant-safe materials for brands and retailers.',
                'full_description'  => 'We manufacture comfortable and safe baby garments using soft, hypoallergenic fabrics. All items meet safety standards for infant clothing.',
                'features'          => ['Baby Rompers','Baby T-Shirts','Baby Sets','Infant Clothing','Custom Collections','Safe Fabrics'],
                'price_from'        => null,
                'moq'               => 'Contact for MOQ',
                'sort_order'        => 3,
                'is_active'         => true,
            ],
            [
                'title'             => 'Casual & Fashion Apparel',
                'slug'              => 'casual-fashion-apparel',
                'short_description' => 'Complete casual wear manufacturing — T-Shirts, Polos, Hoodies, Tracksuits, Shorts, Joggers & custom fashion collections.',
                'full_description'  => 'From basic tees to complete fashion collections, we manufacture casual and fashion apparel for brands, retailers, and e-commerce sellers worldwide.',
                'features'          => ['T-Shirts & Polo Shirts','Hoodies & Sweatshirts','Tracksuits & Joggers','Shorts & Fashion Wear','Custom Collections','Brand Labels'],
                'price_from'        => null,
                'moq'               => 'Contact for MOQ',
                'sort_order'        => 4,
                'is_active'         => true,
            ],
            [
                'title'             => 'Private Label Manufacturing',
                'slug'              => 'private-label-manufacturing',
                'short_description' => 'Launch your own clothing brand with complete private-label solutions including custom labels, hang tags, and packaging.',
                'full_description'  => 'We offer end-to-end private label manufacturing services, helping startups and established brands create their own product lines with full brand identity integration.',
                'features'          => ['Custom Labels & Tags','Hang Tags & Packaging','Brand Identity Integration','Custom Product Development','MOQ-Friendly','Worldwide Shipping'],
                'price_from'        => null,
                'moq'               => 'Contact for MOQ',
                'sort_order'        => 5,
                'is_active'         => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
