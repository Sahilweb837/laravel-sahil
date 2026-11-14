<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RuntimeException;
use UnexpectedValueException;

class BackendStudentPortal
{
    public function enabled(): bool
    {
        return (bool) config('services.backend_lms.student_portal_enabled', true);
    }

    public function login(string $email, string $password): array
    {
        return $this->authenticate('/lms/auth/login', [
            'email' => strtolower(trim($email)),
            'password' => $password,
            'device_name' => 'laravel-sahil-web',
        ]);
    }

    public function register(array $student): array
    {
        return $this->authenticate('/lms/auth/register', [
            ...$student,
            'password_confirmation' => $student['password'],
            'email' => strtolower(trim($student['email'])),
            'device_name' => 'laravel-sahil-web',
        ]);
    }

    public function establishLocalSession(array $identity, string $token, string $password): User
    {
        $backendId = filter_var($identity['id'] ?? null, FILTER_VALIDATE_INT);
        $email = strtolower(trim((string) ($identity['email'] ?? '')));
        $name = trim((string) ($identity['name'] ?? ''));

        if (!$backendId || $email === '' || $name === '' || ($identity['role'] ?? null) !== 'student') {
            throw new UnexpectedValueException('The backend returned an invalid student identity.');
        }

        $user = DB::transaction(function () use ($backendId, $email, $name, $identity, $password): User {
            $user = User::where('backend_user_id', $backendId)->first();
            if (!$user) {
                $user = User::where('email', $email)->first();
                if ($user && $user->role !== 'student') {
                    throw new RuntimeException('This email is already used by a non-student Laravel account.');
                }
            }

            if (!$user) {
                $user = new User([
                    'email' => $email,
                    'password' => Hash::make(Str::random(64)),
                    'role' => 'student',
                ]);
            }

            $user->fill([
                'backend_user_id' => $backendId,
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'phone' => $identity['phone'] ?? $user->phone,
                'avatar' => $identity['avatar'] ?? $user->avatar,
                'role' => 'student',
                'status' => 'active',
            ]);
            $user->save();

            return $user;
        });

        session(['backend_lms_token' => $token]);
        Auth::login($user);

        return $user;
    }

    public function submitPlacement(array $application): int
    {
        $response = $this->send('post', '/placement/apply', $application);
        $applicationId = $response->json('application_id');
        if (!$response->successful() || $response->json('success') !== true
            || !is_numeric($applicationId) || (int) $applicationId < 1) {
            $message = $response->json('message');
            throw new RuntimeException(
                is_string($message) && $message !== ''
                    ? $message
                    : 'The placement application service could not save your application.'
            );
        }

        return (int) $applicationId;
    }

    public function placementPlans(): Collection
    {
        $response = $this->send('get', '/placement/plans');
        $data = $response->json('data');

        if (!$response->successful() || $response->json('success') !== true || !is_array($data)) {
            throw new RuntimeException('Placement prices could not be loaded from the course admin.');
        }

        $plans = collect($data)->map(function ($plan): object {
            if (!is_array($plan)
                || !is_string($plan['slug'] ?? null)
                || !is_string($plan['name'] ?? null)
                || !is_string($plan['durationLabel'] ?? null)
                || !is_numeric($plan['onlinePrice'] ?? null)
                || !is_numeric($plan['offlinePrice'] ?? null)
                || (float) $plan['onlinePrice'] < 0
                || (float) $plan['offlinePrice'] < 0) {
                throw new UnexpectedValueException('The placement pricing service returned invalid plan data.');
            }

            return (object) $plan;
        })->values();

        if ($plans->isEmpty()) {
            throw new RuntimeException('No placement plans are currently configured. Please contact Netcoder support.');
        }

        return $plans;
    }

    public function placementCourses(): Collection
    {
        $response = $this->send('get', '/courses');
        $data = $response->json('data');

        if (!$response->successful() || $response->json('success') !== true || !is_array($data)) {
            throw new RuntimeException('Courses could not be loaded from the course admin.');
        }

        return collect($data)->map(function ($course): object {
            if (!is_array($course)
                || !is_string($course['slug'] ?? null)
                || !is_string($course['title'] ?? null)) {
                throw new UnexpectedValueException('The course service returned invalid course data.');
            }

            return (object) $course;
        })->values();
    }

    public function syncCurrentStudent(?User $user): array
    {
        if (!$user || !$this->enabled()) {
            return ['liveClasses' => collect()];
        }

        $token = session('backend_lms_token');
        if (!is_string($token) || $token === '' || !$user->backend_user_id) {
            return ['liveClasses' => collect()];
        }

        try {
            $enrollments = [];
            $liveClasses = null;
            $page = 1;
            $lastPage = 1;
            do {
                $endpoint = '/lms/dashboard'.($page > 1 ? '?page='.$page : '');
                $response = $this->send('get', $endpoint, [], $token);
                if ($response->unauthorized()) {
                    session()->forget('backend_lms_token');
                    return ['liveClasses' => collect()];
                }
                if (!$response->successful()) {
                    return ['liveClasses' => collect()];
                }

                $data = $response->json('data');
                if (!is_array($data) || !is_array($data['student'] ?? null)
                    || (int) ($data['student']['id'] ?? 0) !== (int) $user->backend_user_id) {
                    return ['liveClasses' => collect()];
                }

                $pageEnrollments = $data['enrollments']['data'] ?? null;
                $meta = $response->json('meta');
                $currentPage = is_array($meta) ? filter_var($meta['currentPage'] ?? null, FILTER_VALIDATE_INT) : false;
                $lastPage = is_array($meta) ? filter_var($meta['lastPage'] ?? null, FILTER_VALIDATE_INT) : false;
                if (!is_array($pageEnrollments) || !is_array($data['liveClasses'] ?? null)
                    || !is_int($currentPage) || !is_int($lastPage)
                    || $currentPage !== $page || $lastPage < $page || $lastPage > 100) {
                    return ['liveClasses' => collect()];
                }
                if ($page === 1) {
                    $liveClasses = $data['liveClasses'];
                }
                array_push($enrollments, ...$pageEnrollments);
                $page++;
            } while ($page <= $lastPage);

            $resolvedEnrollments = [];
            foreach ($enrollments as $remoteEnrollment) {
                if (!is_array($remoteEnrollment) || !is_array($remoteEnrollment['course'] ?? null)
                    || !is_string($remoteEnrollment['course']['slug'] ?? null)) {
                    continue;
                }

                $course = Course::where('slug', $remoteEnrollment['course']['slug'])->first();
                if (!$course) {
                    continue;
                }

                $status = $remoteEnrollment['status'] ?? null;
                $rawProgramDays = $remoteEnrollment['programDays'] ?? null;
                $programDays = $rawProgramDays !== null ? (is_numeric($rawProgramDays) ? (int) $rawProgramDays : (string) $rawProgramDays) : null;
                $programPrice = $remoteEnrollment['programPrice'] ?? null;
                if (!in_array($status, ['active', 'completed'], true)
                    || ($programPrice !== null && (!is_numeric($programPrice) || (float) $programPrice < 0))) {
                    continue;
                }

                $resolvedEnrollments[] = [
                    'course' => $course,
                    'status' => $status,
                    'enrolled_at' => $remoteEnrollment['enrolledAt'] ?? now(),
                    'expires_at' => $remoteEnrollment['expiresAt'] ?? null,
                    'program_days' => $programDays,
                    'program_price' => $programPrice,
                    'fee_total' => $remoteEnrollment['feeTotal'] ?? ($programPrice !== null ? (float) $programPrice : 0),
                    'fee_paid' => $remoteEnrollment['feePaid'] ?? null,
                    'fee_due' => $remoteEnrollment['feeDue'] ?? null,
                    'fee_status' => $remoteEnrollment['feeStatus'] ?? null,
                    'payment_method' => $remoteEnrollment['paymentMethod'] ?? null,
                    'due_date' => $remoteEnrollment['dueDate'] ?? null,
                    'payment_notes' => $remoteEnrollment['paymentNotes'] ?? null,
                ];
            }

            $normalizedLiveClasses = collect($liveClasses)->map(function ($class): object {
                if (!is_array($class)) {
                    return (object) [
                        'id' => null,
                        'title' => 'Live class',
                        'course_title' => 'Your course',
                        'course_slug' => '',
                        'mentor_name' => null,
                        'start_at' => null,
                        'meeting_url' => null,
                        'platform' => 'Online',
                        'status' => 'scheduled',
                    ];
                }

                $meetingUrl = $class['meeting_url'] ?? null;
                if ($meetingUrl !== null && (!is_string($meetingUrl)
                    || !in_array(parse_url($meetingUrl, PHP_URL_SCHEME), ['http', 'https'], true)
                    || filter_var($meetingUrl, FILTER_VALIDATE_URL) === false)) {
                    $meetingUrl = null;
                }

                return (object) [
                    'id' => $class['id'] ?? null,
                    'title' => $class['title'] ?? 'Live class',
                    'course_title' => $class['course_title'] ?? 'Your course',
                    'course_slug' => $class['course_slug'] ?? '',
                    'mentor_name' => $class['mentor_name'] ?? null,
                    'start_at' => $class['start_at'] ?? null,
                    'meeting_url' => $meetingUrl,
                    'platform' => $class['platform'] ?? 'Online',
                    'status' => $class['status'] ?? 'scheduled',
                ];
            });

            DB::transaction(function () use ($resolvedEnrollments, $user): void {
                $syncedCourseIds = [];
                foreach ($resolvedEnrollments as $remoteEnrollment) {
                    $course = $remoteEnrollment['course'];
                    $enrollment = Enrollment::firstOrNew([
                        'user_id' => $user->id,
                        'course_id' => $course->id,
                    ]);
                    $enrollment->fill(collect($remoteEnrollment)->except('course')->all());
                    $enrollment->save();
                    $syncedCourseIds[] = $course->id;
                }

                $staleEnrollments = Enrollment::where('user_id', $user->id)
                    ->whereIn('status', ['active', 'completed']);
                if ($syncedCourseIds !== []) {
                    $staleEnrollments->whereNotIn('course_id', $syncedCourseIds);
                }
                $staleEnrollments->update(['status' => 'revoked', 'updated_at' => now()]);
            });

            return [
                'liveClasses' => $normalizedLiveClasses,
            ];
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("BackendStudentPortal syncCurrentStudent error: " . $e->getMessage());
            return [
                'liveClasses' => collect(),
            ];
        }
    }

    public function enroll(string $courseSlug): void
    {
        $token = session('backend_lms_token');
        if (!is_string($token) || $token === '') {
            throw new RuntimeException('Your student session needs to be refreshed. Please sign in again.');
        }

        $response = $this->send('post', '/lms/enrollments', ['course_slug' => $courseSlug], $token);
        if ($response->unauthorized()) {
            throw new RuntimeException('Your student session has expired. Please sign in again.');
        }
        if (!$response->successful()) {
            throw new RuntimeException('The backend could not save this enrollment.');
        }
    }

    public function logout(): bool
    {
        $token = session('backend_lms_token');
        if (!is_string($token) || $token === '') {
            return true;
        }

        try {
            return $this->send('post', '/lms/auth/logout', [], $token)->successful();
        } catch (RuntimeException) {
            return false;
        }
    }

    private function authenticate(string $endpoint, array $payload): array
    {
        $response = $this->send('post', $endpoint, $payload);
        if (!$response->successful()) {
            $message = $response->json('message');
            if (in_array($response->status(), [401, 403, 422], true)) {
                throw new \InvalidArgumentException(is_string($message) ? $message : 'The supplied student details could not be verified.');
            }

            throw new RuntimeException('The student account service could not complete sign-in.');
        }

        $identity = $response->json('data');
        $token = $response->json('token');
        if (!is_array($identity) || !is_string($token) || $token === '') {
            throw new UnexpectedValueException('The student account service returned an invalid sign-in response.');
        }

        return ['identity' => $identity, 'token' => $token];
    }

    private function send(string $method, string $endpoint, array $payload = [], ?string $token = null): Response
    {
        $baseUrl = rtrim((string) config('services.backend_lms.api_url'), '/');
        if ($baseUrl === '') {
            throw new RuntimeException('The student account API URL is not configured.');
        }

        $request = Http::acceptJson()
            ->asJson()
            ->connectTimeout(3)
            ->timeout((int) config('services.backend_lms.timeout', 10));
        if ($token !== null) {
            $request = $request->withToken($token);
        }

        try {
            return $request->{$method}($baseUrl.$endpoint, $payload);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('The student account service is currently unavailable.', previous: $exception);
        }
    }
}
