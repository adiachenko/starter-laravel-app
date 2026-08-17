<?php

declare(strict_types=1);

use App\Models\User;

test('hides sensitive attributes when serialized', function (): void {
    // --- Arrange ---
    $user = new User;
    $user->forceFill([
        'password' => 'plain-password',
        'remember_token' => 'remember-token',
    ]);

    // --- Act ---
    $serializedUser = $user->toArray();

    // --- Assert ---
    expect($serializedUser)->not->toHaveKeys(['password', 'remember_token']);
});
