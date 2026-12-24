<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact-us');
    }

    public function send(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:254'],
            'subject' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        if ($request->input('action') === 'Preview') {
            return view('pages.contact-us', ['preview' => $validated]);
        }

        Mail::to(config('mail.from.address'))->send(new ContactMessage($validated));

        return redirect()
            ->route('contact-us')
            ->with('status', 'Thank you! Your message has been sent.');
    }
}
