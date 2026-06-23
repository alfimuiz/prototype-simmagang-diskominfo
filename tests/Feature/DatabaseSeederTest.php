<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_can_be_run_more_than_once(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(1, User::query()->where('email', 'admin@simmagang.test')->count());
        $this->assertSame(1, User::query()->where('email', 'mahasiswa@simmagang.test')->count());
        $this->assertSame(1, User::query()->where('email', 'dosen@simmagang.test')->count());
        $this->assertSame(1, User::query()->where('email', 'pembimbing@simmagang.test')->count());
    }
}
