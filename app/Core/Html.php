<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Renders trusted CMS HTML, expanding {{asset:...}}, {{url:...}} and
 * {{img:...}} placeholders and converting Markdown when needed.
 */
final class Html
{
    public static function render(?string $content): string
    {
        if ($content === null || trim($content) === '') {
            return '';
        }

        $content = preg_replace_callback('/\{\{asset:([^}]+)\}\}/', static fn (array $m): string => asset(trim($m[1])), $content) ?? $content;
        $content = preg_replace_callback('/\{\{url:([^}]*)\}\}/', static fn (array $m): string => url(trim($m[1])), $content) ?? $content;
        $content = preg_replace_callback('/\{\{img:([^}]+)\}\}/', static fn (array $m): string => Upload::url(trim($m[1])), $content) ?? $content;

        // Fill empty figure/img sources with alt text so the page never shows a broken icon
        $content = preg_replace_callback('/<img\b([^>]*)>/i', static function (array $m): string {
            $attrs = $m[1];
            if (preg_match('/\bsrc=["\']\s*["\']/i', $attrs)) {
                return '<img src="' . asset('img/blog/placeholder.webp') . '"' . $attrs . ' alt="B M Mulay & Co.">';
            }
            return $m[0];
        }, $content) ?? $content;

        return Markdown::toHtml($content);
    }
}
