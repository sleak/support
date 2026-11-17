<?php

namespace Sleak\Support;

use Illuminate\Support\Str;

class General
{
    /**
     * Parse a pipe-delimited link string into an object.
     *
     * "url:https://example.com|title:Hello" becomes an object with href, title, and aria-label.
     *
     * @param  mixed  $value
     * @param  array<string, mixed>  $default
     * @return object
     */
    public static function buildLink($value, $default = ['url' => false, 'title' => false, 'target' => '_self', 'rel' => ''])
    {
        $result = $default;

        if (gettype($value) === 'string') {
            $params_pairs = explode('|', $value);

            if (! empty($params_pairs)) {
                foreach ($params_pairs as $pair) {
                    $param = preg_split('/\:/', $pair);

                    if (! empty($param[0]) && isset($param[1])) {
                        switch ($param[0]) {
                            case 'url':
                                $result['href'] = rawurldecode($param[1]);
                                unset($result['url']);
                                break;

                            case 'title':
                                $result['aria-label'] = rawurldecode($param[1]);
                                $result[$param[0]] = rawurldecode($param[1]);
                                break;

                            default:
                                $result[$param[0]] = rawurldecode($param[1]);
                                break;
                        }
                    }
                }
            }
        }

        return (object) $result;
    }

    /**
     * Parse array, all string values that are "true" or "false" will be returned as booleans.
     *
     * @param  array<mixed>  &$array
     * @return void
     */
    public static function parseBool(&$array)
    {
        if (! is_array($array)) {
            return;
        }

        array_walk_recursive($array, function (&$a) {
            if ($a === 'true') {
                $a = true;
            } elseif ($a === 'false') {
                $a = false;
            }
        });
    }

    /**
     * Check if JSON string is valid.
     *
     * @param  string  $string
     * @return bool
     */
    public static function isJson($string)
    {
        return Str::isJson($string);
    }

    /**
     * Print a variable and die if $wp_die is true.
     *
     * Calls wp_die() only when that function exists and $wp_die is true.
     *
     * @param  mixed  $print
     * @param  bool  $wp_die
     * @return void
     */
    public static function pp($print, $wp_die = false)
    {
        echo '<pre>';
        print_r($print);
        echo '</pre>';

        if (function_exists('wp_die') && $wp_die) {
            wp_die();
        }
    }

    /**
     * Determine if a meta key is ACF-related.
     *
     * @param  string  $key  Meta key to check
     * @param  array<string, mixed>  $allMeta  All post meta (to check for reference keys and values)
     * @param  array<string, mixed>|null  $acfFields  ACF fields array (to check top-level field names)
     * @return bool True if the key is ACF-related, false otherwise
     */
    public static function isAcfMetaKey(string $key, array $allMeta, ?array $acfFields = null): bool
    {
        // Check 1: Is the key itself a field reference (starts with 'field_')
        if (strpos($key, 'field_') === 0) {
            return true;
        }

        // Check 2: Does the value of this key start with 'field_'?
        // ACF stores reference keys like: '_contacts_0_type' => 'field_general_details_contacts_type'
        if (isset($allMeta[$key])) {
            $value = $allMeta[$key];
            // Handle array values (WordPress meta can be arrays)
            $value = is_array($value) ? ($value[0] ?? '') : $value;

            // If the value starts with 'field_', this is an ACF field reference
            if (is_string($value) && strpos($value, 'field_') === 0) {
                return true;
            }
        }

        // Check 3: Does this key have a corresponding underscore-prefixed reference key?
        // ACF stores: contacts_0_type (value) and _contacts_0_type (field reference)
        $referenceKey = '_'.$key;
        if (isset($allMeta[$referenceKey])) {
            $referenceValue = $allMeta[$referenceKey];
            // Handle array values (WordPress meta can be arrays)
            $referenceValue = is_array($referenceValue) ? ($referenceValue[0] ?? '') : $referenceValue;

            // If the reference value starts with 'field_', this is an ACF field value
            if (is_string($referenceValue) && strpos($referenceValue, 'field_') === 0) {
                return true;
            }
        }

        // Check 4: Is this key a top-level ACF field name?
        if ($acfFields) {
            $acfFieldKeys = array_keys($acfFields);

            // Direct match
            if (in_array($key, $acfFieldKeys)) {
                return true;
            }

            // Underscore-prefixed match (e.g., _address for address field)
            if (strpos($key, '_') === 0) {
                $keyWithoutUnderscore = substr($key, 1);

                if (in_array($keyWithoutUnderscore, $acfFieldKeys)) {
                    return true;
                }
            }
        }

        return false;
    }
}
