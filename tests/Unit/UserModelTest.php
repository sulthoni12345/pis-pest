<?php

use App\Models\User;

// Path 1 — Happy Path isKaryawan
test('isKaryawan mengembalikan true jika role adalah karyawan', function () {
    $user = new User(['role' => 'karyawan']);
    $hasil = $user->isKaryawan();
    expect($hasil)->toBeTrue();
});

// Path 2 — Role Berbeda
test('isKaryawan mengembalikan false jika role adalah manager', function () {
    $user = new User(['role' => 'manager']);
    $hasil = $user->isKaryawan();
    expect($hasil)->toBeFalse();
});

// Path 3 — Boundary Case
test('isKaryawan mengembalikan false jika role kosong', function () {
    $user = new User(['role' => '']);
    $hasil = $user->isKaryawan();
    expect($hasil)->toBeFalse();
});
