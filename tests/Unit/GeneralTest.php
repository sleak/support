<?php

use Sleak\Support\General;

it('builds a link object from a pipe-delimited string', function () {
    $link = General::buildLink('url:https%3A%2F%2Fexample.com%2Fa|title:Hello%20world|target:_blank|rel:nofollow');

    expect($link)->toEqual((object) [
        'title' => 'Hello world',
        'target' => '_blank',
        'rel' => 'nofollow',
        'href' => 'https://example.com/a',
        'aria-label' => 'Hello world',
    ]);
});

it('returns the default object when the value is not a string', function () {
    $link = General::buildLink(['url' => 'https://example.com']);

    expect($link)->toEqual((object) [
        'url' => false,
        'title' => false,
        'target' => '_self',
        'rel' => '',
    ]);
});

it('applies an empty value and skips a pair that has no value segment', function () {
    $link = General::buildLink('url:|title');

    expect(property_exists($link, 'url'))->toBeFalse()
        ->and($link->href)->toBe('')
        ->and($link->title)->toBeFalse();
});

it('casts the strings true and false inside nested arrays', function () {
    $value = [
        'open' => 'true',
        'nested' => ['hidden' => 'false', 'label' => 'true-ish'],
    ];

    General::parseBool($value);

    expect($value['open'])->toBeTrue()
        ->and($value['nested']['hidden'])->toBeFalse()
        ->and($value['nested']['label'])->toBe('true-ish');
});

it('leaves non-arrays alone', function () {
    $value = 'true';

    General::parseBool($value);

    expect($value)->toBe('true');
});

it('detects json', function () {
    expect(General::isJson('{"a":1}'))->toBeTrue()
        ->and(General::isJson('not json'))->toBeFalse()
        ->and(General::isJson(''))->toBeFalse();
});

it('prints a value and does not call wp_die when it is absent', function () {
    ob_start();
    General::pp(['a' => 1], true);
    $output = ob_get_clean();

    expect($output)->toBe("<pre>Array\n(\n    [a] => 1\n)\n</pre>");
});

it('recognises acf meta keys', function () {
    $meta = [
        'title' => 'Hello',
        'contacts_0_type' => 'email',
        '_contacts_0_type' => 'field_general_details_contacts_type',
        '_orphan' => ['field_orphan'],
        'plain' => 'field_looking_but_checked_via_value',
    ];

    $fields = [
        'address' => [],
        'title' => [],
    ];

    expect(General::isAcfMetaKey('field_direct', $meta, $fields))->toBeTrue()
        ->and(General::isAcfMetaKey('_orphan', $meta, $fields))->toBeTrue()
        ->and(General::isAcfMetaKey('contacts_0_type', $meta, $fields))->toBeTrue()
        ->and(General::isAcfMetaKey('address', $meta, $fields))->toBeTrue()
        ->and(General::isAcfMetaKey('_address', $meta, $fields))->toBeTrue()
        ->and(General::isAcfMetaKey('plain', $meta, $fields))->toBeTrue()
        ->and(General::isAcfMetaKey('missing', $meta, $fields))->toBeFalse()
        ->and(General::isAcfMetaKey('_unknown', [], null))->toBeFalse();
});
