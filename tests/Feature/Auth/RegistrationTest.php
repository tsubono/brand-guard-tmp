<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register/email');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register/email', [
        'email' => 'test@example.com',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('register.code', absolute: false));
});
