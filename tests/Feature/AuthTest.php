<?php

test('halaman login dapat diakses', function () {
    $this->withoutVite();
    $this->get('/login')->assertStatus(200);
});

test('user berhasil login dengan kredensial yang benar', function () {
    $this->withoutVite();
    $user = buatUserKaryawan();
    $this->post('/login', [
        'email'    => 'karyawan@test.com',
        'password' => 'password123',
    ])->assertRedirect('/karyawan');
    $this->assertAuthenticatedAs($user);
});

test('login gagal dengan password yang salah', function () {
    $this->withoutVite();
    buatUserKaryawan();
    $this->post('/login', [
        'email'    => 'karyawan@test.com',
        'password' => 'salah',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('halaman yang memerlukan login mengarahkan ke halaman login', function () {
    $this->withoutVite();
    $this->get('/karyawan')->assertRedirect('/login');
});

test('user dapat logout', function () {
    $this->withoutVite();
    $this->actingAs(buatUserKaryawan())
        ->post('/logout')
        ->assertRedirect('/');
    $this->assertGuest();
});
