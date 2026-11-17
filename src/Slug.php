<?php

namespace Sleak\Support;

class Slug
{
    /**
     * Normalize a search query to URL slug format.
     * Converts to lowercase and replaces spaces with + signs.
     *
     * @param  string  $query  The search query
     * @return string Normalized query slug (lowercase, spaces as +)
     */
    public static function normalize(string $query): string
    {
        // Trim whitespace
        $query = trim($query);

        // Convert to lowercase
        $query = mb_strtolower($query);

        // URL encode for query strings (spaces become + signs)
        $query = urlencode($query);

        return $query;
    }

    /**
     * Denormalize a query slug back to readable query text.
     * Converts + signs back to spaces and decodes URL encoding.
     * Uppercases the first letter of the first word.
     *
     * @param  string  $slug  The URL slug
     * @return string Denormalized query text
     */
    public static function denormalize(string $slug): string
    {
        // URL decode (handles + signs as spaces automatically)
        // Using urldecode() to match urlencode() behavior
        $query = urldecode($slug);

        // Trim and uppercase first letter of first word
        $query = trim($query);

        if (! empty($query)) {
            // Get first character and uppercase it, then append the rest
            $firstChar = mb_substr($query, 0, 1);
            $rest = mb_substr($query, 1);
            $query = mb_strtoupper($firstChar).$rest;
        }

        return $query;
    }
}
