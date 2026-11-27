<?php

declare(strict_types=1);

namespace RegexLab;

final class ViewShell
{
    public static function esc(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * @param array<string, mixed> $eval
     * @param array{risk_level: string, score: int, findings: list<array{severity: string, rule: string, detail: string}>} $redos
     */
    public static function render(string $activeTab, array $eval, int$parsedLogRows, array $redos, string$innerHtml): string
    {
        $tabs = [ 'tester' => 'PCRE Named-Group Tester', 'logs' => 'Multi-Line Log Field Extractor', 'audit' => 'ReDoS Audit & JSON API', ];$nav = '';
        foreach ($tabs as$slug => $label) {$cls = $slug ===$activeTab ? 'active' : '';
            $nav .= '<a href="/?tab=' . $slug . '" class="' . $cls . '">' . self::esc($label) . '</a>';
        }

        $isValid = (bool) ($eval['valid'] ?? false);
        $matchCount = (int) ($eval['match_count'] ?? 0);$groupCount = count((array) ($eval['named_groups'] ?? []));$riskColor = $redos['risk_level'] === 'CRITICAL' ? 'crimson' : ($redos['risk_level'] === 'MODERATE' ? 'amber' : 'mint');

        return '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RegexForge // Stateless PHP 8 PCRE Log Extractor &amp; ReDoS Studio</title>
  <link rel="stylesheet" href="/assets/regexlab.css" />
</head>
<body>
  <header class="topbar">
    <div class="brand">REGEX<span>FORGE</span> // STATELESS PHP 8 PCRE &amp; LOG EXTRACTOR</div>
    <nav class="nav-tabs">' . $nav . '</nav>
  </header>
  <main class="container">
    <section class="kpi-grid">
      <div class="card">
        <div class="kpi-label">PCRE Compilation</div>
        <div class="kpi-val ' . ($isValid ? 'mint' : 'crimson') . '">' . ($isValid ? 'VALID PCRE' : 'SYNTAX ERROR') . '</div>
      </div>
      <div class="card">
        <div class="kpi-label">Subject Matches / Groups</div>
        <div class="kpi-val violet">' . $matchCount . ' hits / ' .$groupCount . ' groups</div>
      </div>
      <div class="card">
        <div class="kpi-label">Structured Log Lines Parsed</div>
        <div class="kpi-val mint">' . $parsedLogRows . ' rows</div>
      </div>
      <div class="card">
        <div class="kpi-label">ReDoS Backtracking Risk</div>
        <div class="kpi-val ' . $riskColor . '">' . self::esc($redos['risk_level']) . ' (' .$redos['score'] . ')</div>
      </div>
    </section>
    ' . $innerHtml . '
  </main>
</body>
</html>';
    }
}
