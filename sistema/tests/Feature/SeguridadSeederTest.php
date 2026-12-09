<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeguridadSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_crea_usuarios_sin_password_debil(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@utt.edu.mx')
            ->firstOrFail();

        $cajero = User::where('email', 'cajero@utt.edu.mx')
            ->firstOrFail();

        $this->assertFalse(
            Hash::check('1234', $admin->password)
        );

        $this->assertFalse(
            Hash::check('1234', $cajero->password)
        );

        $this->assertNotSame(
            $admin->password,
            $cajero->password
        );

        $this->assertTrue($admin->activo);
        $this->assertTrue($cajero->activo);

        $this->assertTrue(
            $admin->tieneRol('administrador')
        );

        $this->assertTrue(
            $cajero->tieneRol('cajero')
        );
    }
}
