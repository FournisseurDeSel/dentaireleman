<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Models\ContactSubmission;

class ContactFormController extends Controller
{
    public function store(ContactFormRequest $request)
    {
        if ($request->filled('honeypot')) {
            return redirect()->back();
        }

        ContactSubmission::create($request->validated());

        return redirect()
            ->route('contact', ['locale' => current_locale()])
            ->with('success', __('contact.success'));
    }
}
