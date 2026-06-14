<?php

namespace Database\Seeders;

use App\Models\ProcessStep;
use Illuminate\Database\Seeder;

class ProcessStepsSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            ['step_number'=>1,'title'=>'Initial Consultation','description'=>'Contact our team and share your requirements. We discuss Product Type, Design Requirements, Fabric Preferences, Quantity, Target Market, and Delivery Timeline.','details'=>['Product Type & Design','Fabric Preferences','Quantity Requirements','Target Market','Delivery Timeline']],
            ['step_number'=>2,'title'=>'Sample Development','description'=>'Before production, we prepare a sample for your review — evaluating Fabric Quality, Stitching Standards, Measurements, and Design Accuracy. We proceed only after your approval.','details'=>['Fabric Quality','Stitching Standards','Measurements','Design Accuracy','Overall Appearance']],
            ['step_number'=>3,'title'=>'Order Confirmation','description'=>'Once the sample is approved, we finalize Pricing, Production Schedule, Payment Terms, and Delivery Requirements.','details'=>['Pricing Agreement','Production Schedule','Payment Terms','Delivery Details']],
            ['step_number'=>4,'title'=>'Advance Payment','description'=>'To secure production and manage material procurement, an advance payment is required. Percentages are agreed upon through mutual understanding between both parties.','details'=>['Material Procurement','Production Security','Flexible Terms','Mutual Agreement']],
            ['step_number'=>5,'title'=>'Production','description'=>'Our skilled manufacturing team begins production according to approved specifications while maintaining strict quality standards throughout the process.','details'=>['Expert Manufacturing Team','Approved Specifications','Strict Quality Standards','Regular Updates']],
            ['step_number'=>6,'title'=>'Quality Control','description'=>'Every order undergoes thorough quality inspection before shipment to ensure consistency and complete customer satisfaction.','details'=>['Pre-Shipment Inspection','Consistency Checks','Defect-Free Guarantee','Customer Satisfaction']],
            ['step_number'=>7,'title'=>'Delivery & Shipping','description'=>'We deliver products both locally and internationally through reliable logistics partners, ensuring safe and timely delivery.','details'=>['Local & International Shipping','Reliable Logistics Partners','Safe Packaging','Tracking Information']],
        ];

        foreach ($steps as $step) {
            ProcessStep::updateOrCreate(
                ['step_number' => $step['step_number']],
                array_merge($step, ['is_active' => true])
            );
        }
    }
}
