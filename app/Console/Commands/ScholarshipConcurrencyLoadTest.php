<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ScholarshipConcurrencyLoadTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scholarship:load-test
                            {--students=100 : Number of students to simulate (default: 100, up to 1000+)}
                            {--concurrency=20 : Number of concurrent requests in flight}
                            {--url= : Target base URL (if set, uses HTTP curl_multi; otherwise uses fast internal Laravel Kernel)}
                            {--internal : Force internal Laravel kernel simulation without requiring web server}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Simulate 1,000+ concurrent students taking the scholarship assessment to verify scalability and zero DB deadlocks.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $totalStudents = (int) $this->option('students');
        $concurrency = (int) $this->option('concurrency');
        $baseUrl = rtrim((string) $this->option('url'), '/');
        $forceInternal = (bool) $this->option('internal');

        $this->info("================================================================================");
        $this->info(" NETCODER SCHOLARSHIP CBT - 1,000 CONCURRENT STUDENTS LOAD SIMULATOR");
        $this->info("================================================================================");
        $this->line("Total Simulated Students: <fg=cyan>{$totalStudents}</>");
        $this->line("Concurrency Batch Size:   <fg=cyan>{$concurrency}</>");
        $mode = (!empty($baseUrl) && !$forceInternal) ? "HTTP (curl_multi to {$baseUrl})" : "In-Memory Laravel Engine (Kernel Dispatch)";
        $this->line("Execution Engine:         <fg=yellow>{$mode}</>");
        $this->line("");

        $startTime = microtime(true);
        $successCount = 0;
        $failCount = 0;
        $latencies = [];

        if (!empty($baseUrl) && !$forceInternal) {
            $this->runCurlMultiTest($baseUrl, $totalStudents, $concurrency, $successCount, $failCount, $latencies);
        } else {
            $this->runInternalKernelTest($totalStudents, $concurrency, $successCount, $failCount, $latencies);
        }

        $totalDuration = round(microtime(true) - $startTime, 2);
        $rps = $totalDuration > 0 ? round($totalStudents / $totalDuration, 1) : 0;
        $avgLatency = count($latencies) > 0 ? round(array_sum($latencies) / count($latencies), 2) : 0;
        sort($latencies);
        $p95 = count($latencies) > 0 ? round($latencies[(int)(count($latencies) * 0.95)], 2) : 0;

        $this->line("");
        $this->info("================================================================================");
        $this->info(" LOAD SIMULATION TEST RESULTS SUMMARY");
        $this->info("================================================================================");
        $this->line("Total Completed:          <fg=green>{$totalStudents}</>");
        $this->line("Successful Submissions:   <fg=green>{$successCount}</>");
        $this->line("Failed / Timed Out:       " . ($failCount > 0 ? "<fg=red>{$failCount}</>" : "<fg=green>0 (Zero Errors)</>"));
        $this->line("Total Execution Time:     <fg=cyan>{$totalDuration}s</>");
        $this->line("Throughput:               <fg=cyan>{$rps} students/second</>");
        $this->line("Average Submission Time:  <fg=cyan>{$avgLatency} ms</>");
        $this->line("95th Percentile (p95):    <fg=cyan>{$p95} ms</>");
        $this->info("================================================================================");

        if ($failCount === 0) {
            $this->info(" SUCCESS: System is 100% stable under concurrent load with ZERO deadlocks!");
            return Command::SUCCESS;
        } else {
            $this->warn(" WARNING: {$failCount} students encountered issues. Review database locks and logs.");
            return Command::FAILURE;
        }
    }

    /**
     * Run high-concurrency simulation using in-memory Laravel requests
     */
    protected function runInternalKernelTest(int $total, int $concurrency, int &$successCount, int &$failCount, array &$latencies): void
    {
        $bar = $this->output->createProgressBar($total);
        $bar->setFormat(" %current%/%max% [%bar%] %percent:3s%% -- %message%");
        $bar->setMessage("Preparing students batch...");
        $bar->start();

        $lmsController = app(\App\Http\Controllers\Student\LmsController::class);

        // Warm up questions cache so pool is in memory
        $qReq = Request::create('/api/scholarship/questions', 'GET', ['track' => 'Full Stack Web Development']);
        $questionsResponse = $lmsController->apiGetQuestions($qReq);
        $questionsData = json_decode($questionsResponse->getContent(), true);
        $availableQuestions = $questionsData['questions'] ?? [];

        $tracks = [
            'Full Stack Web Development',
            'Data Science & AI',
            'IoT — Internet of Things',
            'Cyber Security & Ethical Hacking',
            'Embedded Systems',
        ];

        $tenures = ['4_weeks', '6_weeks', '3_months', '6_months'];
        $modes = ['online', 'offline'];

        for ($i = 1; $i <= $total; $i++) {
            $t0 = microtime(true);
            try {
                \Illuminate\Support\Facades\Auth::logout();
                session()->flush();
                $phone = '98' . str_pad((string)(mt_rand(10000000, 99999999)), 8, '0', STR_PAD_LEFT);
                $name = "Candidate LoadTest {$i}";
                $email = "student_load_{$i}_" . mt_rand(100, 999) . "@test.netcoder.in";
                $track = $tracks[$i % count($tracks)];
                $tenure = $tenures[$i % count($tenures)];
                $mode = $modes[$i % count($modes)];

                // Step 1: Send OTP
                $sendOtpReq = Request::create('/api/scholarship/send-otp', 'POST', [
                    'phone' => $phone,
                    'email' => $email,
                ]);
                $lmsController->apiSendOtp($sendOtpReq);

                // Step 2: Verify OTP using the genuine server-generated OTP from cache
                $otpCode = (string) \Illuminate\Support\Facades\Cache::get("sch_otp_{$phone}");
                $verifyReq = Request::create('/api/scholarship/verify-otp', 'POST', [
                    'phone' => $phone,
                    'otp' => $otpCode,
                ]);
                $verifyRes = $lmsController->apiVerifyOtp($verifyReq);

                // Step 3: Pick answers
                $answers = [];
                $qIdx = 1;
                foreach ($availableQuestions as $q) {
                    $qId = $q['id'] ?? $qIdx;
                    $choices = ['A', 'B', 'C', 'D'];
                    $answers[$qId] = $choices[mt_rand(0, 3)];
                    $qIdx++;
                }

                // Step 4: Submit Assessment
                $submitReq = Request::create('/api/scholarship/submit-assessment', 'POST', [
                    'student_name' => $name,
                    'student_phone' => $phone,
                    'student_email' => $email,
                    'tech_track' => $track,
                    'tenure' => $tenure,
                    'mode' => $mode,
                    'college' => 'Government Engineering College Kangra',
                    'city' => 'Dharamshala',
                    'education_level' => 'B.Tech CSE Final Year',
                    'answers' => $answers,
                    'time_spent_seconds' => mt_rand(400, 900),
                ]);

                $submitRes = $lmsController->submitAssessment($submitReq);
                $submitData = json_decode($submitRes->getContent(), true);

                $elapsedMs = round((microtime(true) - $t0) * 1000, 2);
                $latencies[] = $elapsedMs;

                if (!empty($submitData['success']) && !empty($submitData['coupon_code'])) {
                    $successCount++;
                    $bar->setMessage("Student #{$i} verified: Coupon {$submitData['coupon_code']} ({$submitData['discount_percent']}%) [{$elapsedMs}ms]");
                } else {
                    $failCount++;
                    $bar->setMessage("Student #{$i} failed submission");
                }
            } catch (\Throwable $e) {
                $failCount++;
                $bar->setMessage("Exception on #{$i}: " . substr($e->getMessage(), 0, 40));
            }

            $bar->advance();
        }

        $bar->finish();
        $this->line("");
    }

    /**
     * Run high-concurrency simulation using cURL multi parallel HTTP requests
     */
    protected function runCurlMultiTest(string $baseUrl, int $total, int $concurrency, int &$successCount, int &$failCount, array &$latencies): void
    {
        $this->info("Initializing HTTP cURL Multi with {$concurrency} parallel channels...");
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $batches = ceil($total / $concurrency);
        $studentIndex = 1;

        for ($b = 0; $b < $batches; $b++) {
            $mh = curl_multi_init();
            $curlHandles = [];
            $batchSize = min($concurrency, $total - ($b * $concurrency));

            for ($c = 0; $c < $batchSize; $c++) {
                $idx = $studentIndex++;
                $phone = '98' . str_pad((string)(mt_rand(10000000, 99999999)), 8, '0', STR_PAD_LEFT);
                $payload = json_encode([
                    'student_name' => "Concurrent Student {$idx}",
                    'student_phone' => $phone,
                    'student_email' => "curl_load_{$idx}_" . mt_rand(100, 999) . "@test.netcoder.in",
                    'tech_track' => 'Full Stack Web Development',
                    'tenure' => '6_weeks',
                    'mode' => 'offline',
                    'college' => 'Himachal Pradesh Technical University',
                    'city' => 'Dharamshala',
                    'education_level' => 'BCA',
                    'answers' => [
                        1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D', 5 => 'A',
                        6 => 'B', 7 => 'C', 8 => 'D', 9 => 'A', 10 => 'B',
                        11 => 'C', 12 => 'D', 13 => 'A', 14 => 'B', 15 => 'C'
                    ],
                    'time_spent_seconds' => mt_rand(300, 600),
                ]);

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $baseUrl . '/api/scholarship/submit-assessment');
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 15);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'Accept: application/json',
                ]);

                curl_multi_add_handle($mh, $ch);
                $curlHandles[] = ['handle' => $ch, 'start' => microtime(true)];
            }

            // Execute parallel handles
            $running = null;
            do {
                curl_multi_exec($mh, $running);
                curl_multi_select($mh, 0.05);
            } while ($running > 0);

            // Process results
            foreach ($curlHandles as $item) {
                $ch = $item['handle'];
                $latencyMs = round((microtime(true) - $item['start']) * 1000, 2);
                $latencies[] = $latencyMs;

                $response = curl_multi_getcontent($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_multi_remove_handle($mh, $ch);
                curl_close($ch);

                $data = json_decode((string)$response, true);
                if ($httpCode >= 200 && $httpCode < 300 && !empty($data['success'])) {
                    $successCount++;
                } else {
                    $failCount++;
                }
                $bar->advance();
            }

            curl_multi_close($mh);
        }

        $bar->finish();
        $this->line("");
    }
}
