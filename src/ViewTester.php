<?php

declare(strict_types=1);

namespace RegexLab;

final class ViewTester
{
    /**
     * @param array<string, mixed> $eval
     */
    public static function render(string $pattern, string $subject, array$eval): string
    {
        $resultsHtml = '';
        if (!($eval['valid'] ?? false)) {
            $resultsHtml = '<div class="pill pill-warn">' . ViewShell::esc((string) ($eval['error'] ?? 'Invalid PCRE')) . '</div>';
        } elseif (($eval['match_count'] ?? 0) === 0) {$resultsHtml = '<div style="color:#a79bc2;">Pattern compiled cleanly, but zero matches were found in the subject string.</div>';
        } else {
            foreach ($eval['matches'] as $m) {$chips = '';
                foreach ($m['groups'] as $gName =>$gMeta) {
                    $val =$gMeta['matched'] ? (string) $gMeta['value'] : '<unmatched>';$chips .= '<span class="cap-chip"><strong>' . ViewShell::esc((string) $gName) . ':</strong> ' . ViewShell::esc($val) . '</span>';
                }
                if ($chips === '') {$chips = '<span style="font-size:0.75rem; color:#a79bc2;">No named groups (?&lt;name&gt;...) defined in pattern.</span>';
                }

                $resultsHtml .= '<div class="match-box">'
                    . '<div style="display:flex; justify-content:space-between; font-family:monospace; font-size:0.78rem;">'
                    . '<span class="mint">Match #' . (int) $m['index'] . ' (offset ' . (int) $m['offset'] . ', len ' . (int)$m['length'] . ')</span>'
                    . '<span class="amber">' . ViewShell::esc((string) $m['full_match']) . '</span>'
                    . '</div>'
                    . '<div class="chip-group">' . $chips . '</div>'
                    . '</div>';
            }
        }

        return '<div class="split-grid">
          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.85rem;">PCRE Pattern &amp; Test Payload</h2>
            <form class="rx-form" method="POST" action="/?tab=tester">
              <label>
                PCRE Regular Expression (with delimiters)
                <input type="text" name="pattern" value="' . ViewShell::esc($pattern) . '" required />
              </label>
              <label>
                Target Text / Sample Log Payload
                <textarea name="subject" rows="6" required>' . ViewShell::esc($subject) . '</textarea>
              </label>
              <button type="submit" class="btn-violet">Execute preg_match_all()</button>
            </form>
          </section>

          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.85rem;">Captured Spans &amp; Named Subpatterns</h2>
            ' . $resultsHtml . '
          </section>
        </div>';
    }
}
