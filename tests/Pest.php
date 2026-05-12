<?php

use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->beforeEach(fn () => $this->withoutVite())
    ->in('Feature');

uses(RefreshDatabase::class)->in('Feature', 'Unit');

function buatUserManager(): User
{
    return User::create([
        'name'     => 'Manager Test',
        'email'    => 'manager@test.com',
        'password' => Hash::make('password123'),
        'role'     => 'manager',
    ]);
}

function buatUserKaryawan(): User
{
    return User::create([
        'name'     => 'Karyawan Test',
        'email'    => 'karyawan@test.com',
        'password' => Hash::make('password123'),
        'role'     => 'karyawan',
    ]);
}

// alias yang dipakai ManagerKaryawanTest
function buatManager(): User
{
    return buatUserManager();
}

function buatKaryawan(): Karyawan
{
    $user = User::create([
        'name'     => 'Karyawan Test',
        'email'    => 'karyawan.data@test.com',
        'password' => Hash::make('password123'),
        'role'     => 'karyawan',
    ]);

    return Karyawan::create([
        'user_id'       => $user->id,
        'nama'          => 'Karyawan Test',
        'jabatan'       => 'Staff',
        'departemen'    => 'IT',
        'no_telepon'    => '08123456789',
        'tanggal_masuk' => '2024-01-01',
    ]);
}
