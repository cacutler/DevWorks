<?php

use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'first_name' => 'Test',
        'middle_name' => 'Middle',
        'last_name' => 'User',
        'username' => 'test-user',
        'email' => 'test@example.com',
        'role' => 'software developer',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasNoErrors();
    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $this->assertDatabaseHas('users', [
        'first_name' => 'Test',
        'middle_name' => 'Middle',
        'last_name' => 'User',
        'username' => 'test-user',
        'role' => 'software developer',
        'email' => 'test@example.com',
    ]);
});
