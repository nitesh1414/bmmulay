<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Small, dependency-free Markdown subset for CMS content:
 * headings, bold/italic, links, lists, quotes, tables, code, horizontal rules.
 * HTML in the source is allowed through (content is authored by trusted admins).
 */
final class Markdown
{
    public static function toHtml(string $markdown): string
    {
        $markdown = str_replace(["\r\n", "\r"], "\n", trim($markdown));
        if ($markdown === '') {
            return '';
        }
        // If the content already looks like HTML, leave it alone.
        if (preg_match('/^\s*<(p|h[1-6]|div|section|ul|ol|blockquote|table|figure|article)\b/i', $markdown)) {
            return self::inline($markdown);
        }

        $lines = explode("\n", $markdown);
        $html = [];
        $inCode = false;
        $listStack = [];
        $i = 0;

        $closeLists = static function (array &$stack, array &$html): void {
            while ($stack) {
                array_pop($stack);
                $html[] = '</ul>';
            }
            // all lists are simple <ul> for now
        };

        while ($i < count($lines)) {
            $line = $lines[$i];

            // fenced code
            if (preg_match('/^```/', $line)) {
                $inCode = !$inCode;
                $html[] = $inCode ? '<pre><code>' : '</code></pre>';
                $i++;
                continue;
            }
            if ($inCode) {
                $html[] = htmlspecialchars($line, ENT_QUOTES, 'UTF-8');
                $i++;
                continue;
            }

            if (trim($line) === '') {
                $i++;
                continue;
            }

            // table
            if (str_contains($line, '|') && isset($lines[$i + 1]) && preg_match('/^\s*\|?[\s:-]+\|/', $lines[$i + 1])) {
                $closeLists($listStack, $html);
                $header = self::tableCells($line);
                $html[] = '<div class="table-wrap"><table><thead><tr>';
                foreach ($header as $cell) {
                    $html[] = '<th>' . self::inline(trim($cell)) . '</th>';
                }
                $html[] = '</tr></thead><tbody>';
                $i += 2;
                while (isset($lines[$i]) && str_contains($lines[$i], '|')) {
                    $html[] = '<tr>';
                    foreach (self::tableCells($lines[$i]) as $cell) {
                        $html[] = '<td>' . self::inline(trim($cell)) . '</td>';
                    }
                    $html[] = '</tr>';
                    $i++;
                }
                $html[] = '</tbody></table></div>';
                continue;
            }

            // headings
            if (preg_match('/^(#{1,6})\s+(.*)$/', $line, $m)) {
                $closeLists($listStack, $html);
                $level = strlen($m[1]);
                $html[] = "<h{$level}>" . self::inline(trim($m[2])) . "</h{$level}>";
                $i++;
                continue;
            }

            // horizontal rule
            if (preg_match('/^(-{3,}|\*{3,})$/', trim($line))) {
                $closeLists($listStack, $html);
                $html[] = '<hr>';
                $i++;
                continue;
            }

            // blockquote
            if (str_starts_with(trim($line), '>')) {
                $closeLists($listStack, $html);
                $quote = [];
                while (isset($lines[$i]) && str_starts_with(trim($lines[$i]), '>')) {
                    $quote[] = self::inline(trim(preg_replace('/^>\s?/', '', $lines[$i]) ?? ''));
                    $i++;
                }
                $html[] = '<blockquote><p>' . implode(' ', $quote) . '</p></blockquote>';
                continue;
            }

            // ordered list
            if (preg_match('/^\d+\.\s+/', $line)) {
                $closeLists($listStack, $html);
                $html[] = '<ol>';
                while (isset($lines[$i]) && preg_match('/^\d+\.\s+(.*)$/', $lines[$i], $m)) {
                    $html[] = '<li>' . self::inline(trim($m[1])) . '</li>';
                    $i++;
                }
                $html[] = '</ol>';
                continue;
            }

            // unordered list
            if (preg_match('/^[-*+]\s+/', $line)) {
                $html[] = '<ul>';
                while (isset($lines[$i]) && preg_match('/^[-*+]\s+(.*)$/', $lines[$i], $m)) {
                    $html[] = '<li>' . self::inline(trim($m[1])) . '</li>';
                    $i++;
                }
                $html[] = '</ul>';
                continue;
            }

            // paragraph (collect until blank)
            $paragraph = [$line];
            $i++;
            while (isset($lines[$i]) && trim($lines[$i]) !== ''
                   && !preg_match('/^(#{1,6}\s|[-*+]\s|\d+\.\s|>|\||```)/', $lines[$i])) {
                $paragraph[] = $lines[$i];
                $i++;
            }
            $html[] = '<p>' . self::inline(implode(' ', array_map('trim', $paragraph))) . '</p>';
        }

        return implode("\n", $html);
    }

    /** @return array<int, string> */
    private static function tableCells(string $line): array
    {
        $line = trim($line);
        $line = trim($line, '|');
        return explode('|', $line);
    }

    private static function inline(string $text): string
    {
        // Links: [label](url)
        $text = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', static function (array $m): string {
            $url = $m[2];
            $external = (bool) preg_match('#^https?://#i', $url);
            $attrs = $external ? ' target="_blank" rel="noopener"' : '';
            return '<a href="' . e($url) . '"' . $attrs . '>' . $m[1] . '</a>';
        }, $text) ?? $text;

        $text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text) ?? $text;
        $text = preg_replace('/(?<![\w*])\*([^*]+)\*(?![\w*])/', '<em>$1</em>', $text) ?? $text;
        $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text) ?? $text;
        return $text;
    }
}
