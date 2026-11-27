<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use RegexLab\LogExtractor;
use RegexLab\RedosAuditor;
use RegexLab\RegexEngine;
use RegexLab\ViewLogsAndAudit;
use RegexLab\ViewShell;
use RegexLab\ViewTester;

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($uriPath === '/assets/regexlab.css') {
    header('Content-Type: text/css; charset=utf-8');
    readfile(__DIR__ . '/assets/regexlab.css');
    exit;
}

$defaultPattern = '/^(?<ip>\d+\.\d+\.\d+\.\d+)\s+\[(?<ts>[^\]]+)\]\s+"(?<method>[A-Z]+)\s+(?<path>[^"]+)"\s+(?<status>\d{3})\s+(?<ms>\d+)ms$/m';
$defaultSubject = "10.24.8.14 [2026-11-27T17:40:12Z] \"POST /api/v2/settlements\" 201 38ms\n172.16.4.99 [2026-11-27T17:40:15Z] \"GET /api/v2/ledger/health\" 200 6ms";

$defaultLogPattern = '/^(?<ts>\S+)\s+(?<level>[A-Z]+)\s+\[(?<service>[^\]]+)\]\s+trace=(?<trace_id>[a-f0-9]+)\s+latency=(?<latency_ms>\d+)ms/';
$defaultRawLogs = "2026-11-27T17:41:01Z INFO [auth-gateway] trace=9f81c2a0 latency=14ms\n2026-11-27T17:41:02Z WARN [billing-worker] trace=4b12e9f1 latency=312ms\n2026-11-27T17:41:04Z ERROR [ledger-sync] trace=7c04d812 latency=980ms";

$tab = (string) ($_GET['tab'] ?? 'tester');
$pattern = (string) ($_POST['pattern'] ?? $defaultPattern);$subject = (string) ($_POST['subject'] ?? $defaultSubject);
$logPattern = (string) ($_POST['log_pattern'] ?? $defaultLogPattern);$rawLogs = (string) ($_POST['raw_logs'] ?? $defaultRawLogs);

$eval = RegexEngine::evaluate($pattern, $subject);$extracted = LogExtractor::extractLines($logPattern,$rawLogs);
$redos = RedosAuditor::audit($pattern);

$jsonPayload = (string) json_encode([
    'pattern_evaluation' => $eval,
    'structured_log_extraction' => $extracted,
    'redos_security_audit' => $redos,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

if ($uriPath === '/api/extract') {
    header('Content-Type: application/json; charset=utf-8');
    echo $jsonPayload;
    exit;
}

if ($tab === 'logs') {
    $body = ViewLogsAndAudit::renderLogsTab($logPattern, $rawLogs,$extracted);
} elseif ($tab === 'audit') {$body = ViewLogsAndAudit::renderAuditTab($redos,$jsonPayload);
} else {
    $tab = 'tester';
    $body = ViewTester::render($pattern, $subject,$eval);
}

header('Content-Type: text/html; charset=utf-8');
echo ViewShell::render($tab, $eval,$extracted['matched_lines'], $redos,$body);
