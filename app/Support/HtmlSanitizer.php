<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Lightweight, dependency-free HTML sanitizer used for CMS rich text.
 */
class HtmlSanitizer
{
    /** @var array<int,string> */
    protected static array $allowedTags = [
        'p', 'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'strong', 'b', 'em', 'i', 'u', 's', 'mark', 'small',
        'ul', 'ol', 'li', 'a', 'blockquote', 'img', 'figure', 'figcaption',
        'hr', 'pre', 'code', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'span', 'div', 'sub', 'sup',
    ];

    /** @var array<int,string> */
    protected static array $allowedAttributes = [
        'href', 'title', 'target', 'rel', 'src', 'alt', 'width', 'height',
        'class', 'colspan', 'rowspan',
    ];

    /** @var array<int,string> */
    protected static array $blockedTags = [
        'script', 'style', 'iframe', 'object', 'embed', 'form', 'input',
        'textarea', 'button', 'link', 'meta', 'base', 'svg', 'math',
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        // Plain text (no markup): convert to safe paragraphs.
        if (strpos($html, '<') === false) {
            return static::plainTextToHtml($html);
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div id="__sanitize_root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();

        $root = null;
        foreach ($doc->getElementsByTagName('div') as $div) {
            if ($div->getAttribute('id') === '__sanitize_root') {
                $root = $div;
                break;
            }
        }

        if (!$root) {
            return static::plainTextToHtml($html);
        }

        static::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $doc->saveHTML($child);
        }

        return trim($output);
    }

    protected static function sanitizeNode(DOMNode $node): void
    {
        if (!$node->hasChildNodes()) {
            return;
        }

        $children = iterator_to_array($node->childNodes);

        foreach ($children as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, static::$blockedTags, true)) {
                $node->removeChild($child);
                continue;
            }

            if (!in_array($tag, static::$allowedTags, true)) {
                // Unwrap unknown element but keep its text/children.
                static::sanitizeNode($child);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attribute) {
                $name = strtolower($attribute->name);

                if ($name === 'style') {
                    $safeStyle = static::sanitizeStyle($attribute->value);
                    if ($safeStyle !== '') {
                        $child->setAttribute('style', $safeStyle);
                    } else {
                        $child->removeAttribute('style');
                    }
                    continue;
                }

                if (!in_array($name, static::$allowedAttributes, true)) {
                    $child->removeAttribute($attribute->name);
                    continue;
                }

                if (in_array($name, ['href', 'src'], true) && !static::isSafeUrl($attribute->value)) {
                    $child->removeAttribute($attribute->name);
                }
            }

            if ($tag === 'a') {
                $child->setAttribute('rel', 'noopener noreferrer nofollow');
            }

            if ($tag === 'img') {
                $child->setAttribute('loading', 'lazy');
            }

            static::sanitizeNode($child);
        }
    }

    protected static function sanitizeStyle(string $style): string
    {
        if (preg_match('/text-align\s*:\s*(left|right|center|justify)/i', $style, $matches)) {
            return 'text-align:' . strtolower($matches[1]);
        }

        return '';
    }

    protected static function isSafeUrl(string $url): bool
    {
        $url = trim($url);

        if ($url === '') {
            return false;
        }

        $lower = strtolower($url);
        foreach (['javascript:', 'vbscript:', 'data:', 'file:'] as $scheme) {
            if (str_starts_with($lower, $scheme)) {
                return false;
            }
        }

        // Allow relative URLs, anchors, and common safe schemes.
        return (bool) preg_match('#^(https?:|mailto:|tel:|/|\#|\./|\.\./)#i', $url)
            || !preg_match('#^[a-z][a-z0-9+.-]*:#i', $url);
    }

    protected static function plainTextToHtml(string $text): string
    {
        $paragraphs = preg_split('/\r\n\r\n|\r\r|\n\n/', $text) ?: [$text];

        $html = '';
        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);
            if ($paragraph === '') {
                continue;
            }
            $html .= '<p>' . nl2br(htmlspecialchars($paragraph, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) . '</p>';
        }

        return $html;
    }
}
