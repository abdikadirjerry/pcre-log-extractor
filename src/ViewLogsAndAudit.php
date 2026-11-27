<?php

declare(strict_types=1);

namespace RegexLab;

final class ViewLogsAndAudit
{
    /**
     * @param array{valid: bool, error: ?string, total_lines: int, matched_lines: int, unmatched_lines: list<string>, rows: list<array<string, string>>, columns: list<string>} $extracted
     */
    public static function renderLogsTab(string $logPattern, string $rawLogs, array$extracted): string
    {
        $tableHtml = '';
        if (!$extracted['valid']) {$tableHtml = '<div class="pill pill-warn">' . ViewShell::esc((string) $extracted['error']) . '</div>';
        } elseif (empty($extracted['rows'])) {$tableHtml = '<div style="color:#a79bc2;">No log lines matched the extraction pattern.</div>';
        } else {
            $ths = implode('', array_map(
                static fn (string $c): string => '<th>' . ViewShell::esc($c) . '</th>',$extracted['columns']
            ));
            $trs = '';
            foreach ($extracted['rows'] as $row) {$tds = '';
                foreach ($extracted['columns'] as $col) {$tds .= '<td>' . ViewShell::esc($row[$col] ?? '-') . '</td>';
                }
                $trs .= '<tr>' .$tds . '</tr>';
            }
            $tableHtml = '<div style="overflow-x:auto;"><table class="rx-table"><thead><tr>' . $ths . '</tr></thead><tbody>' .$trs . '</tbody></table></div>';
        }

        return '<div class="split-grid">
          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.85rem;">Log Extraction Pattern &amp; Raw Stream</h2>
            <form class="rx-form" method="POST" action="/?tab=logs">
              <label>
                Log Line PCRE Pattern
                <input type="text" name="log_pattern" value="' . ViewShell::esc($logPattern) . '" required />
              </label>
              <label>
                Raw Server / Gateway Log Lines
                <textarea name="raw_logs" rows="7" required>' . ViewShell::esc($rawLogs) . '</textarea>
              </label>
              <button type="submit" class="btn-violet">Extract Structured Columns</button>
            </form>
          </section>

          <section class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.85rem;">
              <h2 style="font-size:1rem;">Extracted Structured Table</h2>
              <span class="pill pill-safe">' . $extracted['matched_lines'] . ' / ' .$extracted['total_lines'] . ' lines parsed</span>
            </div>
            ' . $tableHtml . '
          </section>
        </div>';
    }

    /**
     * @param array{risk_level: string, score: int, findings: list<array{severity: string, rule: string, detail: string}>} $redos
     */
    public static function renderAuditTab(array $redos, string$jsonPayload): string
    {
        $findingsHtml = '';
        foreach ($redos['findings'] as $item) {$findingsHtml .= '<div class="match-box">'
                . '<div style="margin-bottom:0.3rem;"><span class="pill pill-warn">' . ViewShell::esc($item['severity'] . ' // ' .$item['rule']) . '</span></div>'
                . '<div style="font-size:0.83rem;">' . ViewShell::esc($item['detail']) . '</div>'
                . '</div>';
        }
        if ($findingsHtml === '') {$findingsHtml = '<div class="pill pill-safe">Zero catastrophic backtracking or unanchored ReDoS patterns detected.</div>';
        }

        return '<div style="display:flex; flex-direction:column; gap:1.25rem;">
          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.85rem;">Static PCRE ReDoS &amp; Backtracking Audit</h2>
            ' . $findingsHtml . '
          </section>
          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.75rem;">Stateless JSON Extraction Payload (/api/extract)</h2>
            <pre style="background:#090610; color:#34d399; padding:1rem; border-radius:8px; overflow-x:auto; font-size:0.8rem;">' . ViewShell::esc($jsonPayload) . '</pre>
          </section>
        </div>';
    }
}
