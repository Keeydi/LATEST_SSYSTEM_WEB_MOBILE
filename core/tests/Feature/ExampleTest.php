<?php

test('example', function () {
    expect(true)->toBeTrue();
});



test('testone', function () {

    $result = sum(1, 2);
      expect($result)->toBe(3);
});
