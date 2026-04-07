<?php

use App\Models\Product;
use App\Models\TrademarkClass;
use App\Models\User;
use App\Support\SessionKeys;

test('guest is redirected to login from payment prepare and redirect key is stored', function () {
    $class = TrademarkClass::create([
        'name' => '化学品',
        'description' => 'desc',
        'order' => 1,
        'type' => 1,
    ]);
    $product = Product::create([
        'trademark_class_id' => $class->id,
        'name' => '化学品',
        'order' => 1,
    ]);

    $response = $this->post(route('application.payment.prepare'), [
        'word_text' => 'BrandGuard',
        'product_ids' => [$product->id],
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas(SessionKeys::APPLICATION_CONFIRM_PAYLOAD);
    $response->assertSessionHas(SessionKeys::APPLICATION_POST_LOGIN_REDIRECT, route('application.confirm.restore'));
});

test('login prioritizes application post-login redirect key', function () {
    $user = User::factory()->create([
        'email' => 'redirect-test@example.com',
    ]);

    $response = $this
        ->withSession([
            SessionKeys::APPLICATION_POST_LOGIN_REDIRECT => route('application.confirm.restore'),
        ])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

    $response->assertRedirect(route('application.confirm.restore'));
});
