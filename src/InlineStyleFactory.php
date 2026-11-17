<?php

namespace Sleak\Support;

use Illuminate\Support\Arr;

class InlineStyleFactory
{
    /**
     * Collected style declarations.
     *
     * @var list<array{prop: string, value: mixed}>
     */
    private $style = [];

    /**
     * Combined style string.
     */
    private ?string $style_string = null;

    public function __construct() {}

    /**
     * @param  string  $property
     * @param  mixed  $value
     */
    public function add($property, $value): void
    {
        if ($property !== '' && $value !== '') {
            $this->style[] = [
                'prop' => $property,
                'value' => $value,
            ];

            $this->join();
        }
    }

    /**
     * @return string|null
     */
    public function get()
    {
        return $this->style_string;
    }

    /**
     * @param  string  $search
     * @return bool
     */
    public function isset($search)
    {
        $res = Arr::first($this->style, function ($item) use ($search) {
            return isset($item['prop']) && $item['prop'] === $search;
        });

        return $res !== null;
    }

    private function join(): void
    {
        if (! empty($this->style)) {
            $this->style = array_filter($this->style);
            $this->style_string = implode(' ', array_map(function ($key) {
                $prop = $this->style[$key]['prop'];
                $value = $this->style[$key]['value'];

                if ($prop == 'background-image') {
                    return $prop.':url('.$value.');';
                } else {
                    return $prop.': '.$value.';';
                }
            }, array_keys($this->style)));
        }
    }
}
