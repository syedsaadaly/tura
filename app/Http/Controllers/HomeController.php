<?php

namespace App\Http\Controllers;

use App\Models\BulkOrderRequest;
use App\Models\ContactInquiry;
use App\Models\Faq;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\WhyChooseUs;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services     = Service::active()->get();
        $processSteps = ProcessStep::active()->get();
        $faqs         = Faq::active()->get();
        $whyItems     = WhyChooseUs::active()->get();
        $settings     = SiteSetting::all()->pluck('value', 'key');

        return view('welcome', compact('services', 'processSteps', 'faqs', 'whyItems', 'settings'));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        ContactInquiry::create($validated);

        return back()->with('success', 'Thank you for reaching out! We will contact you within 24 hours.');
    }

    public function submitBulkOrder(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|max:255',
            'phone'             => 'nullable|string|max:50',
            'company'           => 'nullable|string|max:255',
            'product_type'      => 'required|string|max:255',
            'quantity'          => 'required|string|max:100',
            'design_details'    => 'nullable|string|max:5000',
            'fabric_preference' => 'nullable|string|max:255',
            'delivery_timeline' => 'nullable|string|max:255',
        ]);

        BulkOrderRequest::create($validated);

        return back()->with('order_success', 'Your bulk order request has been received! Our team will get back to you within 48 hours.');
    }
}
