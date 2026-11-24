<?php

namespace Sleak\Support;

class ClassFactory
{
    /**
     * List of all classes.
     *
     * @var list<string>
     */
    private $classes = [];

    /**
     * Combined class string.
     */
    private ?string $class_string = null;

    /**
     * Get the combined class string.
     *
     * @return string
     */
    public function get()
    {
        return (string) ($this->class_string ?? '');
    }

    /**
     * Add a class to the list.
     * Automatically splits space-separated classes and adds them individually.
     *
     * @param  string|array<int, string>  $class
     * @return void
     */
    public function add($class = '')
    {
        if (is_array($class)) {
            foreach ($class as $c) {
                $this->addClassesFromString($c);
            }
        } else {
            $this->addClassesFromString($class);
        }

        $this->join();
    }

    /**
     * Add classes from a string, splitting by spaces.
     *
     * @param  string  $classString
     * @return void
     */
    private function addClassesFromString($classString)
    {
        if ($classString === '') {
            return;
        }

        // Split by spaces and filter empty strings
        $classes = array_filter(array_map('trim', explode(' ', $classString)));

        foreach ($classes as $c) {
            if ($c !== '' && ! in_array($c, $this->classes)) {
                $this->classes[] = $c;
            }
        }

        $this->classes = array_unique($this->classes);
    }

    /**
     * Apply a class (alias for add that returns $this for method chaining).
     *
     * @param  string|array<int, string>  $class
     * @return self
     */
    public function apply($class = '')
    {
        $this->add($class);

        return $this;
    }

    /**
     * Remove a class from the list.
     *
     * @param  string  $remove
     * @return bool
     */
    public function remove($remove)
    {
        if (($key = array_search($remove, $this->classes)) !== false) {
            unset($this->classes[$key]);
            $this->classes = array_values($this->classes);
            $this->join();

            return true;
        }

        return false;
    }

    /**
     * Unapply a class (alias for remove that returns $this for method chaining).
     *
     * @param  string  $class
     * @return self
     */
    public function unapply($class)
    {
        $this->remove($class);

        return $this;
    }

    /**
     * Join all classes into a single string.
     */
    private function join(): void
    {
        if (! empty($this->classes)) {
            $this->class_string = implode(' ', array_map('trim', array_filter($this->classes)));
        } else {
            $this->class_string = '';
        }
    }
}
