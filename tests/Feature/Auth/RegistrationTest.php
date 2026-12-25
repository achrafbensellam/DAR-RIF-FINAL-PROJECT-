<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function (string $role, bool $approved) {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'phone' => '+212612345678',
        'country' => 'Morocco',
        'role' => $role,
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('login', absolute: false));

    $this->assertGuest();
    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'phone' => '+212612345678',
        'country' => 'Morocco',
        'role' => $role,
        'is_approved' => $approved,
    ]);
})->with([
    'client' => ['client', true],
    'owner awaiting approval' => ['owner', false],
]);
