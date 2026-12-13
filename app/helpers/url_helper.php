<?php

declare(strict_types=1);

function redirect(string $page): never
{
    $target = URLROOT . '/' . ltrim($page, '/');
    header('Location: ' . $target);
    exit;
}

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Sanitize rich-text HTML from CKEditor by stripping dangerous tags and event/js attributes.
 */
function sanitizeRichHtml(?string $html): string
{
    if ($html === null || $html === '') {
        return '';
    }

    $allowedTags = '<p><br><b><strong><i><em><u><s><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><pre><code><a><img><hr><table><thead><tbody><tr><th><td>';
    $clean = strip_tags($html, $allowedTags);

    // Remove inline on* event handlers and javascript:/data: URLs in href/src
    $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
    $clean = preg_replace('/\b(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data):.*?\2/i', '$1=$2#$2', $clean) ?? $clean;

    return $clean;
}

function GetImageURLOfUsers(?string $authName, int|string $authId, ?string $path): string
{
    $safePath = (string) ($path ?? '');
    if ($safePath === '' || $safePath === 'default-avatar.png') {
        return URLROOT . '/img/default-avatar.svg';
    }

    return URLROOT . '/userImages/' . rawurlencode((string) $authName . '_' . (string) $authId) . '/' . rawurlencode($safePath);
}
