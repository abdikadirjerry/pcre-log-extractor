<?php

declare(strict_types=1);

namespace RegexLab;

final class RedosAuditor
{
    /**
     * @return array{risk_level: string, score: int, findings: list<array{severity: string, rule: string, detail: string}>}
     */
    public static function audit(string $pattern): array
    {
        $findings = [];$score = 0;

        // 1. Nested quantifiers e.g. (a+)+ or (.*)*
        if (preg_match('/\([^)]*[+*][^)]*\)[+*{]/', $pattern) === 1) {$score += 55;
            $findings[] = [
                'severity' => 'HIGH',
                'rule' => 'NESTED_QUANTIFIER',
                'detail' => 'Detected quantified group containing an inner + or * quantifier — high catastrophic backtracking risk (ReDoS).',
            ];
        }

        // 2. Multiple greedy wildcards .* in sequence
        if (substr_count($pattern, '.*') >= 2) {$score += 30;
            $findings[] = [
                'severity' => 'MEDIUM',
                'rule' => 'MULTIPLE_GREEDY_WILDCARDS',
                'detail' => 'Multiple .* greedy wildcards cause quadratic O(n^2) scanning on non-matching log lines; prefer negated character classes [^ ]+.',
            ];
        }

        // 3. Missing start anchor ^ on line-oriented log patterns
        $body = trim($pattern);
        if (strlen($body) > 2) {
            $inner = substr($body, 1, strrpos($body,$body[0]) - 1);
            if (!str_starts_with($inner, '^') and !str_starts_with($inner, '\A')) {$score += 15;
                $findings[] = [
                    'severity' => 'LOW',
                    'rule' => 'UNANCHORED_PREFIX',
                    'detail' => 'Pattern lacks a leading ^ or \\A anchor, forcing PCRE to retry matching at every character offset.',
                ];
            }
        }

        $riskLevel = $score >= 50 ? 'CRITICAL' : ($score >= 25 ? 'MODERATE' : 'SAFE');

        return [
            'risk_level' => $riskLevel,
            'score' => min(100, $score),
            'findings' => $findings,
        ];
    }
}
