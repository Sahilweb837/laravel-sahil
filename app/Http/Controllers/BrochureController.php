<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrochureController extends Controller
{
    public function sendRequest(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'regex:/^[0-9]{10}$/'],
            'course' => ['required', 'string', 'max:180'],
            'page' => ['nullable', 'string', 'max:255'],
            'page_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $serviceId = config('services.emailjs.training_service_id');
        $templateId = config('services.emailjs.brochure_template_id');
        $publicKey = config('services.emailjs.public_key');
        $privateKey = config('services.emailjs.private_key');

        if (!$serviceId || !$templateId || !$publicKey || !$privateKey) {
            Log::error('Brochure EmailJS notification was not sent because EmailJS credentials are incomplete.');
            return response()->json(['message' => 'Email service is not configured. Please try again later.'], 503);
        }

        $name = trim($data['name']);
        $email = strtolower(trim($data['email']));
        $phone = $data['phone'];
        $course = trim($data['course']);
        $page = $data['page'] ?? '';
        $pageUrl = $data['page_url'] ?? '';
        $subject = 'Brochure Request - ' . $course;
        $message = "Brochure request received.\nName: {$name}\nEmail: {$email}\nPhone: {$phone}\nCourse: {$course}\nPage: {$pageUrl}";

        try {
            $response = Http::timeout(20)->post('https://api.emailjs.com/api/v1.0/email/send', [
                'service_id' => $serviceId,
                'template_id' => $templateId,
                'user_id' => $publicKey,
                'accessToken' => $privateKey,
                'template_params' => [
                    'name' => $name,
                    'user_name' => $name,
                    'from_name' => $name,
                    'fullName' => $name,
                    'email' => $email,
                    'user_email' => $email,
                    'from_email' => $email,
                    'reply_to' => $email,
                    'number' => $phone,
                    'phone' => $phone,
                    'mobile' => $phone,
                    'mobile_number' => $phone,
                    'phone_number' => $phone,
                    'course' => $course,
                    'course_name' => $course,
                    'page' => $page,
                    'page_url' => $pageUrl,
                    'subject' => $subject,
                    'message' => $message,
                ],
            ]);

            if (!$response->successful()) {
                Log::warning('Brochure EmailJS send failed.', [
                    'status' => $response->status(),
                    'response' => substr($response->body(), 0, 500),
                ]);

                return response()->json(['message' => 'The email service could not accept the request. Please try again.'], 502);
            }

            return response()->json(['message' => 'Brochure request sent successfully.']);
        } catch (\Throwable $exception) {
            Log::warning('Brochure EmailJS request failed.', ['error' => $exception->getMessage()]);
            return response()->json(['message' => 'Unable to send the request right now. Please try again.'], 502);
        }
    }
}
