<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $this->get('/register')->assertOk();
});

test('new warga can register with NIK and gets a profile', function () {
    $this->post('/register', [
        'nik'                   => '3319010101010001',
        'nama'                  => 'Siti Aminah',
        'no_wa'                 => '081234567890',
        'alamat'                => 'Desa Gebog, Kudus',
        'username'              => 'siti',
        'password'              => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('warga.dashboard', absolute: false));

    $this->assertAuthenticated();

    $user = User::where('username', 'siti')->sole();
    expect($user->role)->toBe('WARGA')
        ->and($user->nik)->toBe('3319010101010001')
        ->and($user->profile->nama)->toBe('Siti Aminah');
});

test('NIK must be 16 digits and unique', function () {
    User::factory()->create(['nik' => '3319010101010001']);

    $this->post('/register', [
        'nik' => '3319010101010001', 'nama' => 'A', 'no_wa' => '0812', 'alamat' => 'B',
        'username' => 'baru', 'password' => 'password', 'password_confirmation' => 'password',
    ])->assertSessionHasErrors('nik');

    $this->post('/register', [
        'nik' => '12345', 'nama' => 'A', 'no_wa' => '0812', 'alamat' => 'B',
        'username' => 'baru2', 'password' => 'password', 'password_confirmation' => 'password',
    ])->assertSessionHasErrors('nik');

    $this->assertGuest();
});
