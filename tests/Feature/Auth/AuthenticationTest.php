<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $this->get('/login')->assertOk();
});

test('warga can log in with username and is sent to the warga dashboard', function () {
    $user = User::factory()->create();

    $this->post('/login', ['username' => $user->username, 'password' => 'password'])
        ->assertRedirect(route('warga.dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('warga can log in with NIK', function () {
    $user = User::factory()->create();

    $this->post('/login', ['username' => $user->nik, 'password' => 'password']);

    $this->assertAuthenticatedAs($user);
});

test('admin is sent to the admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->post('/login', ['username' => $admin->username, 'password' => 'password'])
        ->assertRedirect(route('admin.dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', ['username' => $user->username, 'password' => 'wrong-password'])
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

test('warga can not open admin pages and is sent back to their own dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin/dashboard')
        ->assertRedirect(route('warga.dashboard'))
        ->assertSessionHas('error');
});

test('users can logout', function () {
    $this->actingAs(User::factory()->create())
        ->post('/logout')
        ->assertRedirect('/');

    $this->assertGuest();
});
