<?php

/**
 * The goal of this file is to allow developers a location
 * where they can tidy up common-use functions that they
 * find themselves using.
 */

if (! function_exists('e')) {
    /**
     * Safe HTML Escaping Helper (XSS Prevention)
     */
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (! function_exists('format_date')) {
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
}

if (! function_exists('slugify')) {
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
        return empty($text) ? 'story-' . time() : $text;
    }
}

if (! function_exists('article_image')) {
    /**
     * Resolves a reliable image URL with offline SVG fallback
     */
    function article_image(?string $url, ?string $topicSlug = null): string
    {
        if (!empty($url)) {
            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
                return $url;
            }
            return '/' . ltrim($url, '/');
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
}

if (! function_exists('is_logged_in')) {
    /**
     * Check if user is currently authenticated
     */
    function is_logged_in(): bool
    {
        return (bool) session()->get('is_logged_in');
    }
}

if (! function_exists('current_user')) {
    /**
     * Retrieve authenticated user payload from session
     */
    function current_user(): ?array
    {
        if (!is_logged_in()) {
            return null;
        }
        return [
            'id'    => session()->get('user_id'),
            'name'  => session()->get('user_name'),
            'email' => session()->get('user_email'),
            'role'  => session()->get('user_role'),
        ];
    }
}
