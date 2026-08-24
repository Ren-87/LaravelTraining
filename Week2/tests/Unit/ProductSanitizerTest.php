<?php

use App\Services\ProductSanitizer;

test('sanitizes a valid product', function () {
    $sanitizer = new ProductSanitizer();

    $result = $sanitizer->sanitize([
        'id' => 1,
        'title' => '  Laptop  ',
        'description' => '  Good laptop  ',
        'price' => '99.99',
    ]);

    expect($result)->toBe([
        'id' => 1,
        'name' => 'Laptop',
        'description' => 'Good laptop',
        'price' => 99.99,
    ]);
});

test('converts numeric string price to float', function () {
    $sanitizer = new ProductSanitizer();

    $result = $sanitizer->sanitize([
        'id' => 2,
        'title' => 'Phone',
        'description' => 'Smart phone',
        'price' => '149.50',
    ]);

    expect($result['price'])
        ->toBeFloat()
        ->toBe(149.50);
});

test('trims whitespace from title and description', function () {
    $sanitizer = new ProductSanitizer();

    $result = $sanitizer->sanitize([
        'id' => 3,
        'title' => '   Headphones   ',
        'description' => '   Wireless headphones   ',
        'price' => 50,
    ]);

    expect($result['name'])->toBe('Headphones');
    expect($result['description'])->toBe('Wireless headphones');
});

test('rejects product with missing id', function () {
    $sanitizer = new ProductSanitizer();

    $result = $sanitizer->sanitize([
        'title' => 'Laptop',
        'description' => 'Good laptop',
        'price' => 100,
    ]);

    expect($result)->toBeNull();
});

test('rejects product with missing title', function () {
    $sanitizer = new ProductSanitizer();

    $result = $sanitizer->sanitize([
        'id' => 4,
        'description' => 'Good laptop',
        'price' => 100,
    ]);

    expect($result)->toBeNull();
});

test('rejects product with missing description', function () {
    $sanitizer = new ProductSanitizer();

    $result = $sanitizer->sanitize([
        'id' => 5,
        'title' => 'Laptop',
        'price' => 100,
    ]);

    expect($result)->toBeNull();
});

test('rejects product with missing price', function () {
    $sanitizer = new ProductSanitizer();

    $result = $sanitizer->sanitize([
        'id' => 6,
        'title' => 'Laptop',
        'description' => 'Good laptop',
    ]);

    expect($result)->toBeNull();
});

test('rejects product with non numeric price', function () {
    $sanitizer = new ProductSanitizer();

    $result = $sanitizer->sanitize([
        'id' => 7,
        'title' => 'Laptop',
        'description' => 'Good laptop',
        'price' => 'not-a-number',
    ]);

    expect($result)->toBeNull();
});