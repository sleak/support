<?php

use Sleak\Support\ClassFactory;

it('adds classes from a string, an array, and space-separated tokens', function () {
    $factory = new ClassFactory;
    $factory->add('card panel');
    $factory->add(['extra', 'wide tall']);

    expect($factory->get())->toBe('card panel extra wide tall');
});

it('ignores duplicates and empty tokens', function () {
    $factory = new ClassFactory;
    $factory->add('card  card');
    $factory->add('');
    $factory->add(['', 'card']);

    expect($factory->get())->toBe('card');
});

it('chains apply and unapply', function () {
    $factory = (new ClassFactory)
        ->apply('card')
        ->apply(['wide', 'tall'])
        ->unapply('wide');

    expect($factory)->toBeInstanceOf(ClassFactory::class)
        ->and($factory->get())->toBe('card tall');
});

it('reports whether remove found the class', function () {
    $factory = new ClassFactory;
    $factory->add('card');

    expect($factory->remove('card'))->toBeTrue()
        ->and($factory->remove('missing'))->toBeFalse()
        ->and($factory->get())->toBe('');
});

it('returns the class list unescaped', function () {
    $factory = new ClassFactory;
    $factory->add('say"hi" [&>svg]:size-full');

    expect($factory->get())->toBe('say"hi" [&>svg]:size-full');
});
