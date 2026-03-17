<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\EnquiryAdminMail;
use App\Mail\EnquiryCustomerMail;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $requestedProduct = $request->query('product');

        return view('frontend.contact', compact('requestedProduct'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255'],
            'phone'        => ['nullable', 'string', 'max:50'],
            'subject'      => ['nullable', 'string', 'max:255'],
            'product_name' => ['nullable', 'string', 'max:255'],
            'quantity'     => ['nullable', 'string', 'max:255'],
            'city'         => ['nullable', 'string', 'max:255'],
            'use_case'     => ['nullable', 'string', 'max:255'],
            'urgency'      => ['nullable', 'string', 'max:255'],
            'message'      => ['required', 'string'],
        ]);

        $validated['status'] = 'new';
        $validated['priority'] = $this->determinePriority($validated);
        $validated['source'] = 'website';

        $enquiry = Enquiry::create($validated);

        try {
            Mail::to(config('mail.from.address'))->send(new EnquiryAdminMail($enquiry));
        } catch (\Throwable $e) {
        }

        try {
            Mail::to($enquiry->email)->send(new EnquiryCustomerMail($enquiry));
        } catch (\Throwable $e) {
        }

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you for your enquiry. Our team will contact you soon.');
    }

    private function determinePriority(array $data): string
    {
        $highUrgency = ['immediate', 'urgent', 'today'];
        $highQuantityKeywords = ['1000', '5000', 'bulk'];

        if (!empty($data['urgency']) && in_array(strtolower($data['urgency']), $highUrgency)) {
            return 'high';
        }

        if (!empty($data['quantity'])) {
            $quantity = strtolower($data['quantity']);
            foreach ($highQuantityKeywords as $keyword) {
                if (str_contains($quantity, $keyword)) {
                    return 'high';
                }
            }
        }

        return 'medium';
    }
}
