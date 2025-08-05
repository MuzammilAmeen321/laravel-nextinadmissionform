<?php

namespace App\Http\Controllers;

use App\Models\AdmissionForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdmissionFormController extends Controller
{
    /**
     * Display the admission form.
     *
     * @return \Illuminate\View\View
     */
    public function showForm()
    {
        return view('admissionform.form');
    }

    /**
     * Store the submitted admission form data.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Define base validation rules
        dd($request->all());
        $rules = [
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'father_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'city' => 'required|string',
            'submission_date' => 'required|date',
            'courses' => 'required|array|min:1|max:3', // Matches courses[] in HTML
            'courses.*' => 'string|in:frontend,backend,fullstack,react,laravel,htmlcss,php,database,wordpress,flutter,seo',
            'total_fee' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:online,cash',
            'declaration' => 'accepted', // Matches declaration checkbox
            'parent_signature' => 'nullable|string',
        ];

        // Add conditional validation rules based on payment_method
        if ($request->input('payment_method') === 'online') {
            $rules['payment_type'] = 'required|string|in:jazzcash,easypaisa,bank';

            if ($request->input('payment_type') === 'jazzcash') {
                $rules['jazzcash_number'] = 'required|string|max:20';
                $rules['jazzcash_transaction_id'] = 'required|string|max:50';
                $rules['jazzcash_screenshot'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
            } elseif ($request->input('payment_type') === 'easypaisa') {
                $rules['easypaisa_number'] = 'required|string|max:20';
                $rules['easypaisa_transaction_id'] = 'required|string|max:50';
                $rules['easypaisa_screenshot'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
            } elseif ($request->input('payment_type') === 'bank') {
                $rules['bank_account_number'] = 'required|string|max:50';
                $rules['bank_transaction_id'] = 'required|string|max:50';
                $rules['bank_screenshot'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
            }
        } elseif ($request->input('payment_method') === 'cash') {
            $rules['cash_receipt_number'] = 'required|string|max:50';
            $rules['cash_receipt_screenshot'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
        }

        // Validate the request
        try {
            $validated = $request->validate($rules);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed: ' . json_encode($e->errors()));
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        // Handle file upload based on payment method and type
        $screenshotPath = null;
        try {
            if ($request->input('payment_method') === 'online') {
                if ($request->input('payment_type') === 'jazzcash' && $request->hasFile('jazzcash_screenshot')) {
                    $screenshotPath = $request->file('jazzcash_screenshot')->store('screenshots', 'public');
                } elseif ($request->input('payment_type') === 'easypaisa' && $request->hasFile('easypaisa_screenshot')) {
                    $screenshotPath = $request->file('easypaisa_screenshot')->store('screenshots', 'public');
                } elseif ($request->input('payment_type') === 'bank' && $request->hasFile('bank_screenshot')) {
                    $screenshotPath = $request->file('bank_screenshot')->store('screenshots', 'public');
                }
            } elseif ($request->input('payment_method') === 'cash' && $request->hasFile('cash_receipt_screenshot')) {
                $screenshotPath = $request->file('cash_receipt_screenshot')->store('screenshots', 'public');
            }
        } catch (\Exception $e) {
            Log::error('File upload failed: ' . $e->getMessage());
            return redirect()->back()->withErrors(['file_upload' => 'Failed to upload payment screenshot. Please try again.'])->withInput();
        }

        // Prepare data for storage
        $data = [
            'full_name' => $validated['full_name'],
            'phone_number' => $validated['phone_number'],
            'father_name' => $validated['father_name'],
            'email' => $validated['email'],
            'address' => $validated['address'], // Fixed typo (was address_BUCKET)
            'city' => $validated['city'],
            'submission_date' => $validated['submission_date'],
            'selected_courses' => json_encode($validated['courses']), // Store as JSON
            'total_fee' => $validated['total_fee'],
            'payment_method' => $validated['payment_method'],
            'payment_type' => $validated['payment_method'] === 'online' ? $validated['payment_type'] : null,
            'payment_details' => null,
            'payment_screenshot_path' => $screenshotPath,
            'terms_accepted' => $validated['declaration'],
            'parent_signature' => $validated['parent_signature'] ?? null,
        ];

        // Store payment-specific details
        if ($validated['payment_method'] === 'online') {
            if ($validated['payment_type'] === 'jazzcash') {
                $data['payment_details'] = json_encode([
                    'jazzcash_number' => $validated['jazzcash_number'],
                    'jazzcash_transaction_id' => $validated['jazzcash_transaction_id'],
                ]);
            } elseif ($validated['payment_type'] === 'easypaisa') {
                $data['payment_details'] = json_encode([
                    'easypaisa_number' => $validated['easypaisa_number'],
                    'easypaisa_transaction_id' => $validated['easypaisa_transaction_id'],
                ]);
            } elseif ($validated['payment_type'] === 'bank') {
                $data['payment_details'] = json_encode([
                    'bank_account_number' => $validated['bank_account_number'],
                    'bank_transaction_id' => $validated['bank_transaction_id'],
                ]);
            }
        } elseif ($validated['payment_method'] === 'cash') {
            $data['payment_details'] = json_encode([
                'cash_receipt_number' => $validated['cash_receipt_number'],
            ]);
        }

        // Save to database
        
            AdmissionForm::create($data);
            
        

        return redirect()->back()->with('success', 'Admission form submitted successfully!');
    }
}