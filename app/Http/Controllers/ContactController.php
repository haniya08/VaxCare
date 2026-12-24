<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10|max:5000',
        ]);

        try {
            Mail::raw(
                "Name: {$validated['name']}\n"
                . "Email: {$validated['email']}\n\n"
                . "Message:\n{$validated['message']}",
                function ($mail) use ($validated) {
                    $mail->to('VaxCare.pk@gmail.com')
                        ->subject($validated['subject'])
                        ->replyTo($validated['email'], $validated['name']);
                }
            );

            return back()->with('success', 'Your message has been sent successfully!');
        } catch (\Throwable $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Unable to send your message right now. Please try again later.');
        }
    }
}