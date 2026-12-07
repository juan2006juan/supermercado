<?php

use App\Models\User;

it('returns 401 when no token is provided', function (): void {
    $this->getJson('/api/user')
        ->assertUnauthorized();
});

it('returns the authenticated user for a valid Sanctum token', function (): void {
    $user = User::factory()->create();
    $token = $user->createToken('test-token')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('id', $user->id)
        ->assertJsonPath('email', $user->email);
});
