<?php

if (! function_exists('esc_attr')) {
    /**
     * Stand-in for WordPress esc_attr() so ClassFactory can be tested without WordPress.
     * The theme supplies the real function at runtime.
     */
    function esc_attr(mixed $text): string
    {
        return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
    }
}
