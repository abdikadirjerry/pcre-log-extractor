<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use RegexLab\RegexEngine;

$eval = RegexEngine::evaluate('/^user=(?<user>[a-z0-9_]+)\s+role=(?<role>[a-z]+)$/', 'user=abdikadir_dev role=admin');
if (!$eval['valid'] or$eval['match_count'] !== 1) {
    throw new RuntimeException('Expected 1 match for named capture group test');
}
if ($eval['matches'][0]['groups']['user']['value'] !== 'abdikadir_dev' or$eval['matches'][0]['groups']['role']['value'] !== 'admin') {
    throw new RuntimeException('Unexpected named group values');
}

$bad = RegexEngine::evaluate('/[unclosed/', 'sample');
if ($bad['valid']) {
    throw new RuntimeException('Expected invalid PCRE pattern to return valid=false');
}

echo "[PASS] test_regex_engine\n";
