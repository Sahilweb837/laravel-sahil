<?php
$c = file_get_contents('database/seeders/ScholarshipQuestionSeeder.php');
preg_match_all('/\'category\'\s*=>\s*\'([^\']+)\'/', $c, $m);
print_r(array_count_values($m[1]));
echo "Total: " . count($m[1]) . "\n";
