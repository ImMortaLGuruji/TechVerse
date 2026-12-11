<?php
/**
 * TechVerse - General Application Helpers
 *
 * Provides sanitization, formatting, and layout utilities.
 */

/**
 * HTML Escaping helper to mitigate XSS vulnerabilities
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Format timestamp or ISO date string
 */
function format_date(?string $dateStr, string $format = 'M d, Y'): string
{
    if (empty($dateStr)) {
        return 'Recently';
    }
    $timestamp = strtotime($dateStr);
    return $timestamp ? date($format, $timestamp) : 'Recently';
}

/**
 * Generate a clean URL slug from string
 */
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a-' . time() : $text;
}

/**
 * Retrieve and clear a flash message from session
 */
function get_flash(string $key): ?string
{
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

/**
 * Resolves a reliable image URL with offline SVG fallback
 */
function article_image(?string $url, ?string $topicSlug = null): string
{
    if (!empty($url)) {
        return $url;
    }
    $map = [
        'ai'            => '/assets/images/tech-hero.svg',
        'space'         => '/assets/images/space.svg',
        'startups'      => '/assets/images/startups.svg',
        'cybersecurity' => '/assets/images/cybersecurity.svg',
        'science'       => '/assets/images/science.svg',
        'gadgets'       => '/assets/images/gadgets.svg',
    ];
    if ($topicSlug && isset($map[$topicSlug])) {
        return $map[$topicSlug];
    }
    return '/assets/images/default.svg';
}
