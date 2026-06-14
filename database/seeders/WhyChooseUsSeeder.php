<?php

namespace Database\Seeders;

use App\Models\WhyChooseUs;
use Illuminate\Database\Seeder;

class WhyChooseUsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title'=>'Premium Quality Standards', 'description'=>'Apparel that meets international quality expectations.', 'icon_key'=>'quality',       'sort_order'=>1],
            ['title'=>'Flexible Production',        'description'=>'Accommodating both small and large production runs.',   'icon_key'=>'flexible',      'sort_order'=>2],
            ['title'=>'Low MOQ Options',            'description'=>'Ideal for startups, growing brands, and distributors.','icon_key'=>'lightning',     'sort_order'=>3],
            ['title'=>'Competitive Pricing',        'description'=>'Excellent value without compromising on quality.',     'icon_key'=>'pricing',       'sort_order'=>4],
            ['title'=>'Reliable Communication',     'description'=>'Available throughout your entire project lifecycle.',  'icon_key'=>'communication', 'sort_order'=>5],
            ['title'=>'On-Time Delivery',           'description'=>'We understand deadlines and deliver accordingly.',     'icon_key'=>'clock',         'sort_order'=>6],
            ['title'=>'International Export',       'description'=>'Serving clients worldwide with global shipping.',      'icon_key'=>'globe',         'sort_order'=>7],
            ['title'=>'Customer-Focused',           'description'=>'Your success is our top priority, always.',            'icon_key'=>'heart',         'sort_order'=>8],
        ];

        foreach ($items as $item) {
            WhyChooseUs::updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
