<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use RegexLab\LogExtractor;
use RegexLab\RedosAuditor;

$logs = "level=INFO code=200\nlevel=ERROR code=503\nunstructured line";
$res = LogExtractor::extractLines('/^level=(?<lvl>[A-Z]+)\s+code=(?<code>\d+)$/', $logs);
if (!$res['valid'] or $res['matched_lines'] !== 2 or count($res['unmatched_lines']) !== 1) {
    throw new RuntimeException('Expected 2 matched lines and 1 unmatched line');
}

$redos = RedosAuditor::audit('/^(a+)+$/');
if ($redos['risk_level'] !== 'CRITICAL') {
    throw new RuntimeException('Expected nested quantifier (a+)+ to trigger CRITICAL ReDoS alert');
}

echo "[PASS] test_logs_redos\n";
