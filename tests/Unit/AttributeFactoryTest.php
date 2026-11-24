<?php

use Sleak\Support\AttributeFactory;

it('renders a single attribute', function () {
    $factory = new AttributeFactory;
    $factory->add('id', 'main');

    expect($factory->get())->toBe('id="main"')
        ->and($factory->toArray())->toBe(['id' => 'main']);
});

it('sorts attributes by name', function () {
    $factory = new AttributeFactory;
    $factory->add('id', 'main');
    $factory->add('class', 'card');

    expect($factory->get())->toBe('class="card" id="main"');
});

it('prefixes data attributes', function () {
    $factory = new AttributeFactory;
    $factory->data('component', 'carousel');

    expect($factory->get())->toBe('data-component="carousel"');
});

it('json-encodes and escapes array and object values', function () {
    $factory = new AttributeFactory;
    $factory->add('data-options', ['loop' => true, 'label' => 'a"b']);
    $factory->data('payload', (object) ['n' => 1]);

    expect($factory->get())
        ->toContain('data-options="{&quot;loop&quot;:true,&quot;label&quot;:&quot;a\&quot;b&quot;}"')
        ->toContain('data-payload="{&quot;n&quot;:1}"');
});

it('renders boolean true as a bare attribute and false as an empty token', function () {
    $factory = new AttributeFactory;
    $factory->add('disabled', true);
    $factory->add('hidden', false);

    expect($factory->get())->toBe('disabled ');
});

it('ignores empty names and empty values', function () {
    $factory = new AttributeFactory;
    $factory->add('', 'value');
    $factory->add('id', '');
    $factory->data('', 'value');
    $factory->data('id', '');

    expect($factory->get())->toBeNull()
        ->and($factory->toArray())->toBe([]);
});

it('overwrites an attribute when added twice', function () {
    $factory = new AttributeFactory;
    $factory->add('id', 'first');
    $factory->add('id', 'second');

    expect($factory->toArray())->toBe(['id' => 'second'])
        ->and($factory->get())->toBe('id="second"');
});

it('removes an attribute and ignores missing or empty names', function () {
    $factory = new AttributeFactory;
    $factory->add('id', 'main');
    $factory->add('class', 'card');
    $factory->remove('missing');
    $factory->remove(false);
    $factory->remove('');

    expect($factory->get())->toBe('class="card" id="main"');

    $factory->remove('id');

    expect($factory->get())->toBe('class="card"')
        ->and($factory->toArray())->toBe(['class' => 'card']);
});

it('escapes names and values when rendered as html', function () {
    $factory = new AttributeFactory;
    $factory->add('title', 'a"b<c>&');
    $factory->add('"><script>', 'x');

    expect($factory->get())->toBe('&quot;&gt;&lt;script&gt;="x" title="a&quot;b&lt;c&gt;&amp;"')
        ->and($factory->toArray()['title'])->toBe('a"b<c>&');
});

it('accepts names Parity would reject', function () {
    $factory = new AttributeFactory;
    $factory->add('not a name', 'x');

    expect($factory->get())->toBe('not a name="x"');
});
