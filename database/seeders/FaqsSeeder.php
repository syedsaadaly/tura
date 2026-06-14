<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqsSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['question'=>'Do you provide samples before bulk production?','answer'=>'Yes. We develop samples for client approval before starting mass production. This allows you to evaluate fabric quality, stitching standards, measurements, design accuracy, and overall product appearance before committing to full-scale production.','sort_order'=>1],
            ['question'=>'Can you manufacture custom designs?','answer'=>'Absolutely. We specialize in custom apparel manufacturing based on client requirements. You can provide your own designs, patterns, and measurements, or our team can assist in developing them from scratch according to your vision and brand identity.','sort_order'=>2],
            ['question'=>'Do you export internationally?','answer'=>'Yes. We serve both local and international clients and offer worldwide shipping options through reliable logistics partners. We ensure safe packaging and timely delivery to any destination around the globe.','sort_order'=>3],
            ['question'=>'What is your minimum order quantity?','answer'=>'MOQ depends on the product type and manufacturing requirements. We offer low MOQ options that are ideal for startups, growing brands, retailers, and distributors. Please contact us directly to discuss your specific project requirements and get a tailored quote.','sort_order'=>4],
            ['question'=>'Can you manufacture private-label products?','answer'=>'Yes. We offer complete private-label manufacturing solutions for clothing brands, including custom labels, hang tags, packaging design, brand identity integration, and full custom product development to help you successfully launch or expand your clothing line.','sort_order'=>5],
        ];

        foreach ($faqs as $faq) {
            Faq::create(array_merge($faq, ['is_active' => true]));
        }
    }
}
