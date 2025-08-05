<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function showForm()
    {
        return view('admissionform.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'father_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'submission_date' => 'required|date',
            'total_fee' => 'required|string|max:50',
            'payment_method' => 'required|string|in:cash,jazzcash,easypaisa,bank',
            'jazzcash_number' => 'nullable|string|max:20',
            'jazzcash_transaction_id' => 'nullable|string|max:50',
            'easypaisa_number' => 'nullable|string|max:20',
            'easypaisa_transaction_id' => 'nullable|string|max:50',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_transaction_id' => 'nullable|string|max:50',
            'cash_receipt_number' => 'nullable|string|max:50',
            'declaration' => 'required|accepted',
            'cash_receipt_screenshot' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('cash_receipt_screenshot')) {
            $path = $request->file('cash_receipt_screenshot')->store('receipts', 'public');
            $data['cash_receipt_screenshot'] = $path;
        }

        $data['declaration'] = $request->has('declaration');

        Application::create($data);

        return response()->json(['message' => 'Application submitted successfully'], 201);
    }
}