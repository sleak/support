<?php

use Sleak\Support\Slug;

it('lowercases and encodes spaces as plus signs', function () {
    expect(Slug::normalize('  Hello World  '))->toBe('hello+world');
});

it('encodes diacritics', function () {
    expect(Slug::normalize('Över Åäö'))->toBe('%C3%B6ver+%C3%A5%C3%A4%C3%B6');
});

it('round-trips a query except for case', function () {
    $slug = Slug::normalize('Hello World');

    expect(Slug::denormalize($slug))->toBe('Hello world');
});

it('round-trips diacritics and uppercases only the first character', function () {
    expect(Slug::denormalize(Slug::normalize('över åäö')))->toBe('Över åäö');
});

it('decodes a slug that was not produced by normalize', function () {
    expect(Slug::denormalize('hello+world'))->toBe('Hello world')
        ->and(Slug::denormalize(''))->toBe('')
        ->and(Slug::denormalize('   '))->toBe('');
});
