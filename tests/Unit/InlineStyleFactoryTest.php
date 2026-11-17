<?php

use Sleak\Support\InlineStyleFactory;

it('renders a declaration with a space after the colon', function () {
    $factory = new InlineStyleFactory;
    $factory->add('color', 'red');

    expect($factory->get())->toBe('color: red;')
        ->and($factory->isset('color'))->toBeTrue()
        ->and($factory->isset('margin'))->toBeFalse();
});

it('renders background-image without a space and with url()', function () {
    $factory = new InlineStyleFactory;
    $factory->add('background-image', 'https://example.com/a.png');
    $factory->add('color', '#fff');

    expect($factory->get())->toBe('background-image:url(https://example.com/a.png); color: #fff;');
});

it('ignores empty properties and values and returns null before the first add', function () {
    $factory = new InlineStyleFactory;

    expect($factory->get())->toBeNull();

    $factory->add('', 'red');
    $factory->add('color', '');

    expect($factory->get())->toBeNull()
        ->and($factory->isset('color'))->toBeFalse();
});

it('keeps duplicate properties instead of replacing them', function () {
    $factory = new InlineStyleFactory;
    $factory->add('color', 'red');
    $factory->add('color', 'blue');

    expect($factory->get())->toBe('color: red; color: blue;');
});
