<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SendIndustrialTrainingTestEmail extends Command
{
    protected $signature = 'industrial-training:email-test {--email= : Test email address used in the template email field}';

    protected $description = 'Send a clearly labeled test email using the Industrial Training EmailJS service and template';

    public function handle(): int
    {
        $recipient = trim((string) $this->option('email'));
        if (!$recipient || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $this->error('Provide a valid test address with --email=you@example.com.');
            return self::INVALID;
        }

        $serviceId = config('services.emailjs.training_service_id');
        $templateId = config('services.emailjs.training_template_id');
        $publicKey = config('services.emailjs.public_key');
        $privateKey = config('services.emailjs.private_key');

        if (!$serviceId || !$templateId || !$publicKey || !$privateKey) {
            $this->error('EmailJS configuration is incomplete. Check the EMAILJS_TRAINING_* and EMAILJS_* values in the server environment.');
            return self::FAILURE;
        }

        $applicationNo = 'TEST-' . now()->format('Ymd-His');
        $params = [
            'name' => 'TEST - Industrial Training',
            'email' => $recipient,
            'student_email' => $recipient,
            'reply_to' => $recipient,
            'phone' => '+91 99999 00000',
            'number' => '9999900000',
            'college' => 'TEST ONLY - Sample College',
            'qualification' => 'Test Applicant',
            'course' => 'Industrial Training',
            'domain' => 'EmailJS Template Test',
            'course_domain' => 'EmailJS Template Test',
            'duration' => '6 Weeks - TEST',
            'mode' => 'Online - TEST',
            'application_no' => $applicationNo,
            'application_id' => $applicationNo,
            'date' => now()->format('d M Y'),
            'slot' => 'TEST ONLY - ' . $applicationNo,
            'address' => 'TEST ONLY - Sample College',
            'message' => 'TEST EMAIL ONLY. Confirm that the Industrial Training EmailJS template delivers and renders its fields correctly. Reference: ' . $applicationNo,
        ];

        try {
            $response = Http::timeout(20)->post('https://api.emailjs.com/api/v1.0/email/send', [
                'service_id' => $serviceId,
                'template_id' => $templateId,
                'user_id' => $publicKey,
                'accessToken' => $privateKey,
                'template_params' => $params,
            ]);
        } catch (\Throwable $exception) {
            $this->error('EmailJS request failed: ' . $exception->getMessage());
            return self::FAILURE;
        }

        if (!$response->successful()) {
            $this->error('EmailJS rejected the test email (HTTP ' . $response->status() . '): ' . substr($response->body(), 0, 500));
            return self::FAILURE;
        }

        $this->info('EmailJS accepted the test email (' . $applicationNo . '). Check the configured inbox and spam folder.');
        return self::SUCCESS;
    }
}
