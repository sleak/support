<?php

namespace Sleak\Support;

class AttributeFactory
{
    /**
     * List of all attributes.
     *
     * @var array<string, mixed>
     */
    private $attributes = [];

    /**
     * Combined attribute string.
     */
    private ?string $attributes_string = null;

    public function __construct() {}

    /**
     * @param  string  $attr
     * @param  mixed  $value
     */
    public function add($attr = '', $value = ''): void
    {
        if ($attr !== '' && $value !== '') {
            if (! isset($this->attributes[$attr])) {
                $this->attributes[$attr] = [];
            }

            // Escape JSON
            if (is_array($value) || is_object($value)) {
                $value = htmlspecialchars(json_encode($value), ENT_QUOTES, 'UTF-8');
            }

            $this->attributes[$attr] = $value;

            $this->join();
        }
    }

    /**
     * @param  string  $attr
     * @param  mixed  $value
     */
    public function data($attr = '', $value = ''): void
    {
        if ($attr !== '' && $value !== '') {
            $attr = 'data-'.$attr;

            if (! isset($this->attributes[$attr])) {
                $this->attributes[$attr] = [];
            }

            // Escape JSON
            if (is_array($value) || is_object($value)) {
                $value = htmlspecialchars(json_encode($value), ENT_QUOTES, 'UTF-8');
            }

            $this->attributes[$attr] = $value;

            $this->join();
        }
    }

    /**
     * @param  string|false  $attr
     */
    public function remove($attr = false): void
    {
        if ($attr && $attr != '' && isset($this->attributes[$attr])) {
            unset($this->attributes[$attr]);
        }

        $this->join();
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray()
    {
        return $this->attributes;
    }

    /**
     * @return string|null
     */
    public function get()
    {
        return $this->attributes_string;
    }

    private function join(): void
    {
        ksort($this->attributes);

        // Convert all attributes to string
        $this->attributes_string = implode(' ', array_map(function ($key) {
            if (is_bool($this->attributes[$key])) {
                return $this->attributes[$key] ? $key : '';
            }

            return $key.'="'.$this->attributes[$key].'"';
        }, array_keys($this->attributes)));
    }
}
