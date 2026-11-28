<?php
/**
 * ============================================================================
 * NETCODER SCHOLARSHIP CBT - 1,000 CONCURRENT STUDENTS LOAD TEST SCRIPT
 * ============================================================================
 * Usage:
 *   php scripts/simulate_1000_students_test.php [total_students] [concurrency] [base_url]
 * Examples:
 *   php scripts/simulate_1000_students_test.php 1000 50 http://127.0.0.1:8000
 *   php scripts/simulate_1000_students_test.php 500 25 https://www.netcoder.in
 * ============================================================================
 */

$totalStudents = isset($argv[1]) ? (int)$argv[1] : 1000;
$concurrency   = isset($argv[2]) ? (int)$argv[2] : 50;
$baseUrl       = isset($argv[3]) ? rtrim($argv[3], '/') : 'http://127.0.0.1:8000';

echo "================================================================================\n";
echo " NETCODER SCHOLARSHIP ASSESSMENT - 1,000 CONCURRENT STUDENTS LOAD SIMULATOR\n";
echo "================================================================================\n";
echo "Target Base URL:       {$baseUrl}\n";
echo "Total Test Students:   {$totalStudents}\n";
echo "Concurrent Channels:   {$concurrency}\n";
echo "Test Start Time:       " . date('Y-m-d H:i:s') . "\n";
echo "================================================================================\n\n";

// Pre-test health check
$ch = curl_init("{$baseUrl}/api/scholarship/settings");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$healthRes = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    echo "[!] Warning: Pre-test ping to {$baseUrl}/api/scholarship/settings returned HTTP {$httpCode}.\n";
    echo "    Make sure the web server is running ('php artisan serve' or live domain).\n\n";
} else {
    echo "[+] Web Server is UP and healthy. Starting 1,000 concurrency simulation...\n\n";
}

$startTime = microtime(true);
$completed = 0;
$successful = 0;
$failed = 0;
$latencies = [];

$batches = ceil($totalStudents / $concurrency);
$studentIndex = 1;

for ($b = 0; $b < $batches; $b++) {
    $mh = curl_multi_init();
    $handles = [];
    $batchCount = min($concurrency, $totalStudents - ($b * $concurrency));

    for ($i = 0; $i < $batchCount; $i++) {
        $idx = $studentIndex++;
        $phone = '98' . str_pad((string)mt_rand(10000000, 99999999), 8, '0', STR_PAD_LEFT);
        $email = "student_cbt_{$idx}_" . mt_rand(1000, 9999) . "@test.netcoder.in";

        $tracks = ['Full Stack Web Development', 'Data Science & AI', 'IoT — Internet of Things', 'Cyber Security & Ethical Hacking'];
        $track = $tracks[$idx % count($tracks)];

        $payload = json_encode([
            'student_name' => "Simulated Candidate {$idx}",
            'student_phone' => $phone,
            'student_email' => $email,
            'tech_track' => $track,
            'tenure' => '6_weeks',
            'mode' => ($idx % 2 === 0) ? 'online' : 'offline',
            'college' => 'Himachal Pradesh Technical University',
            'city' => 'Dharamshala',
            'education_level' => 'B.Tech Final Year',
            'answers' => [
                1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D', 5 => 'A',
                6 => 'B', 7 => 'C', 8 => 'D', 9 => 'A', 10 => 'B',
                11 => 'C', 12 => 'D', 13 => 'A', 14 => 'B', 15 => 'C'
            ],
            'time_spent_seconds' => mt_rand(350, 750),
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "{$baseUrl}/api/scholarship/submit-assessment");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
        ]);

        curl_multi_add_handle($mh, $ch);
        $handles[] = [
            'ch' => $ch,
            'idx' => $idx,
            'start' => microtime(true),
        ];
    }

    $active = null;
    do {
        $mrc = curl_multi_exec($mh, $active);
        if ($active) {
            curl_multi_select($mh, 0.05);
        }
    } while ($active && $mrc == CURLM_OK);

    foreach ($handles as $item) {
        $h = $item['ch'];
        $latency = round((microtime(true) - $item['start']) * 1000, 2);
        $latencies[] = $latency;

        $response = curl_multi_getcontent($h);
        $code = curl_getinfo($h, CURLINFO_HTTP_CODE);
        curl_multi_remove_handle($mh, $h);
        curl_close($h);

        $completed++;
        $data = json_decode((string)$response, true);

        if ($code >= 200 && $code < 300 && !empty($data['success'])) {
            $successful++;
        } else {
            $failed++;
        }
    }

    curl_multi_close($mh);

    $percent = round(($completed / $totalStudents) * 100, 1);
    $runningDuration = round(microtime(true) - $startTime, 2);
    $runningRps = $runningDuration > 0 ? round($completed / $runningDuration, 1) : 0;
    echo "Progress: [{$completed}/{$totalStudents}] ({$percent}%) | Successful: {$successful} | Failed: {$failed} | Throughput: {$runningRps} req/s\r";
}

echo "\n\n";
$totalTime = round(microtime(true) - $startTime, 2);
$finalRps = $totalTime > 0 ? round($totalStudents / $totalTime, 1) : 0;
$avgLatency = count($latencies) > 0 ? round(array_sum($latencies) / count($latencies), 2) : 0;
sort($latencies);
$p95 = count($latencies) > 0 ? round($latencies[(int)(count($latencies) * 0.95)], 2) : 0;
$minLatency = count($latencies) > 0 ? min($latencies) : 0;
$maxLatency = count($latencies) > 0 ? max($latencies) : 0;

echo "================================================================================\n";
echo " SIMULATION LOAD TEST REPORT - 1,000 STUDENTS CONCURRENCY\n";
echo "================================================================================\n";
echo "Total Students Simulated:   {$completed}\n";
echo "Successful Submissions:     {$successful} (" . round(($successful / max($completed, 1)) * 100, 2) . "%)\n";
echo "Failed / Errors:            {$failed}\n";
echo "Total Execution Duration:   {$totalTime} seconds\n";
echo "Sustained Throughput:       {$finalRps} students/second\n";
echo "Average Latency:            {$avgLatency} ms\n";
echo "Minimum Latency:            {$minLatency} ms\n";
echo "Maximum Latency:            {$maxLatency} ms\n";
echo "95th Percentile Latency:    {$p95} ms\n";
echo "================================================================================\n";

if ($failed === 0) {
    echo "[SUCCESS] The Scholarship CBT engine successfully processed {$successful} students with ZERO errors!\n";
    exit(0);
} else {
    echo "[WARNING] {$failed} students experienced errors. Check web server and database logs.\n";
    exit(1);
}
