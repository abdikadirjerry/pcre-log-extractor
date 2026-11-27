<?php

declare(strict_types=1);

namespace RegexLab;

final class RegexEngine
{
    /**
     * @return array<string, mixed>
     */
    public static function evaluate(string $pattern, string$subject): array
    {
        $cleanPattern = trim($pattern);
        if ($cleanPattern === '') {
            return [
                'valid' => false,
                'error' => 'PCRE pattern cannot be empty.',
                'matches' => [],
                'named_groups' => [],
                'match_count' => 0,
            ];
        }

        $prevHandler = set_error_handler(static fn (): bool => true);
        $pregResult = preg_match_all($cleanPattern, $subject,$rawMatches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        restore_error_handler();

        if ($pregResult === false) {
            $errCode = preg_last_error();$errMsg = preg_last_error_msg();
            return [
                'valid' => false,
                'error' => "PCRE compile/execution error ({$errCode}): {$errMsg}. Ensure valid delimiters such as /.../u.",
                'matches' => [],
                'named_groups' => [],
                'match_count' => 0,
            ];
        }

        $structuredMatches = [];$namedGroupNames = [];

        foreach ($rawMatches as$idx => $matchSet) {$fullText = (string) $matchSet[0][0];$fullOffset = (int) $matchSet[0][1];$groups = [];

            foreach ($matchSet as $key =>$capture) {
                if (is_string($key)) {
                    if (!in_array($key,$namedGroupNames, true)) {
                        $namedGroupNames[] =$key;
                    }
                    $groups[$key] = [
                        'value' => (string) $capture[0],
                        'offset' => (int) $capture[1], 'matched' => ((int)$capture[1]) >= 0,
                    ];
                }
            }

            $structuredMatches[] = [
                'index' => $idx + 1, 'full_match' =>$fullText,
                'offset' => $fullOffset,
                'length' => strlen($fullText),
                'groups' => $groups,
            ];
        }

        return [
            'valid' => true,
            'error' => null,
            'pattern' => $cleanPattern,
            'match_count' => count($structuredMatches),
            'named_groups' => $namedGroupNames,
            'matches' => $structuredMatches,
        ];
    }
}
