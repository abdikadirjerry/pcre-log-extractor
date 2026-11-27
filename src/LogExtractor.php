<?php

declare(strict_types=1);

namespace RegexLab;

final class LogExtractor
{
    /**
     * @return array{valid: bool, error: ?string, total_lines: int, matched_lines: int, unmatched_lines: list<string>, rows: list<array<string, string>>, columns: list<string>}
     */
    public static function extractLines(string $pattern, string$rawLogs): array
    {
        $lines = preg_split('/\r\n\vert{}\r\vert{}\n/', trim($rawLogs)) ?: [];
        $nonEmpty = array_values(array_filter($lines, static fn (string $l): bool => trim($l) !== ''));

        $rows = [];
        $unmatched = [];$columns = [];

        foreach ($nonEmpty as $line) {$eval = RegexEngine::evaluate($pattern,$line);
            if (!$eval['valid']) {
                return [
                    'valid' => false,
                    'error' => (string) $eval['error'],
                    'total_lines' => count($nonEmpty),
                    'matched_lines' => 0,
                    'unmatched_lines' => [],
                    'rows' => [],
                    'columns' => [],
                ];
            }

            if ($eval['match_count'] === 0) {
                $unmatched[] =$line;
                continue;
            }

            $first = $eval['matches'][0];$row = [];
            if (!empty($first['groups'])) {
                foreach ($first['groups'] as $col =>$meta) {
                    if (!in_array($col,$columns, true)) {
                        $columns[] =$col;
                    }
                    $row[$col] = $meta['matched'] ? (string)$meta['value'] : '-';
                }
            } else {
                if (!in_array('match', $columns, true)) {$columns[] = 'match';
                }
                $row['match'] = (string)$first['full_match'];
            }
            $rows[] =$row;
        }

        return [
            'valid' => true,
            'error' => null,
            'total_lines' => count($nonEmpty),
            'matched_lines' => count($rows),
            'unmatched_lines' => $unmatched,
            'rows' => $rows,
            'columns' => $columns,
        ];
    }
}
