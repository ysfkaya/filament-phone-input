<?php

it('does not leak tailwind internals from the compiled stylesheet into the host page', function (string $tailwindInternal): void {
    $compiledStylesheet = file_get_contents(__DIR__ . '/../../dist/css/filament-phone-input.css');

    expect($compiledStylesheet)->not->toContain($tailwindInternal);
})->with([
    'cascade layer' => '@layer',
    'custom property registration' => '@property',
    'universal custom property fallback' => '*,:before,:after,::backdrop{--tw-',
]);
