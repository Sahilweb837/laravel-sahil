<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test 1: Invalid mobile number (less than 10 digits) and invalid email
$validator = \Illuminate\Support\Facades\Validator::make([
    'student_name' => 'John',
    'contact_number' => '98765', // Invalid: only 5 digits
    'email' => 'invalid-email',   // Invalid: not an email
    'course' => 'Full-Stack',
    'semester' => '1st',
    'heard_about' => 'Social Media',
    'overall_assessment' => 'Very Satisfied',
    'seminar_length' => 'Satisfied',
    'recommend' => 'Very Likely',
    'team_experience' => 'Excellent',
    'session_interest' => 'Excellent',
], [
    'student_name'       => 'required|string|min:2|max:255',
    'contact_number'     => ['required', 'regex:/^[0-9]{10}$/'],
    'email'              => 'required|email|max:255',
    'course'             => 'required|string|max:255',
    'semester'           => 'required|string|max:50',
    'heard_about'        => 'required|string|max:100',
    'overall_assessment' => 'required|string|max:100',
    'seminar_length'     => 'required|string|max:100',
    'recommend'          => 'required|string|max:100',
    'team_experience'    => 'required|string|max:100',
    'session_interest'   => 'required|string|max:100',
], [
    'contact_number.regex' => 'Mobile number must be exactly 10 digits (e.g. 9876543210).',
    'email.email' => 'Please enter a valid email address (e.g. name@example.com).',
]);

echo "TEST 1 - Invalid data:\n";
echo "Fails as expected? " . ($validator->fails() ? "YES" : "NO") . "\n";
echo "Errors: " . json_encode($validator->errors()->all(), JSON_PRETTY_PRINT) . "\n\n";

// Test 2: Valid 10-digit mobile number + valid email
$validator2 = \Illuminate\Support\Facades\Validator::make([
    'student_name' => 'John Doe',
    'contact_number' => '9876543210',
    'email' => 'john.doe@example.com',
    'course' => 'Full-Stack Web Development',
    'semester' => '3rd Semester',
    'heard_about' => 'Social Media',
    'overall_assessment' => 'Very Satisfied',
    'seminar_length' => 'Satisfied',
    'recommend' => 'Very Likely',
    'team_experience' => 'Excellent',
    'session_interest' => 'Excellent',
], [
    'student_name'       => 'required|string|min:2|max:255',
    'contact_number'     => ['required', 'regex:/^[0-9]{10}$/'],
    'email'              => 'required|email|max:255',
    'course'             => 'required|string|max:255',
    'semester'           => 'required|string|max:50',
    'heard_about'        => 'required|string|max:100',
    'overall_assessment' => 'required|string|max:100',
    'seminar_length'     => 'required|string|max:100',
    'recommend'          => 'required|string|max:100',
    'team_experience'    => 'required|string|max:100',
    'session_interest'   => 'required|string|max:100',
]);

echo "TEST 2 - Valid data:\n";
echo "Passes as expected? " . ($validator2->passes() ? "YES" : "NO") . "\n";

// Test 3: Insert into database with email
$fb = \App\Models\Feedback::create([
    'student_name'       => 'Simulated User',
    'contact_number'     => '9123456789',
    'email'              => 'simulated@netcoder.in',
    'course'             => 'Data Science AI & ML',
    'semester'           => '4th Semester',
    'heard_about'        => 'Word of Mouth',
    'overall_assessment' => 'Very Satisfied',
    'seminar_length'     => 'Satisfied',
    'recommend'          => 'Very Likely',
    'team_experience'    => 'Excellent',
    'session_interest'   => 'Excellent',
    'suggestions'        => 'Great presentation!',
    'interested_courses' => ['Data Science AI & ML'],
]);

echo "TEST 3 - Database Record Created with ID: " . $fb->id . " and Email: " . $fb->email . "\n";
