<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Mailer;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Enquiry;

final class ContactController
{
    public function submit(): void
    {
        Request::verifyCsrf();

        $data = [
            'name'        => Request::input('name', '') ?? '',
            'email'       => Request::input('email', '') ?? '',
            'phone'       => Request::input('phone', '') ?? '',
            'service'     => Request::input('service', '') ?? '',
            'subject'     => Request::input('subject', '') ?? '',
            'message'     => Request::raw('message', '') ?? '',
            'website_url' => Request::input('website_url', '') ?? '', // honeypot
        ];

        if (Enquiry::isRateLimited(Request::ip())) {
            $_SESSION['_errors'] = ['form' => 'Too many messages from this connection. Please try again in fifteen minutes or call us directly.'];
            redirect('contact');
        }

        $validator = Validator::make($data, [
            'name'    => 'required|min:2|max:120',
            'email'   => 'required|email|max:190',
            'phone'   => 'required|phone|max:20',
            'subject' => 'required|min:3|max:200',
            'message' => 'required|min:10|max:4000',
        ]);

        if ($validator->fails()) {
            Request::backWithErrors($validator->errors(), $data, 'contact');
        }

        // Timing trap: forms submitted in under three seconds are bots
        $started = (int) ($_POST['form_started_at'] ?? 0);
        if ($started > 0 && (time() - $started) < 3) {
            Request::backWithErrors(['form' => 'Please take a moment to complete the form.'], $data, 'contact');
        }

        $id = Enquiry::create([
            'name'    => trim($data['name']),
            'email'   => trim($data['email']),
            'phone'   => trim($data['phone']),
            'service' => trim($data['service']),
            'subject' => trim($data['subject']),
            'message' => trim($data['message']),
        ]);

        $enquiry = Enquiry::find($id) ?? $data;
        try {
            Mailer::notifyEnquiry($enquiry);
        } catch (\Throwable) {
            // The enquiry is stored even if email delivery fails.
        }

        $_SESSION['_contact_success'] = 'Thank you — your message has reached our desk. We reply within one working day.';
        redirect('contact#enquiry-form');
    }
}
