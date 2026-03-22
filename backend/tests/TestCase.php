<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function seedPlatform(): void
    {
        $this->seed(DatabaseSeeder::class);
    }

    protected function userByEmail(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }
}
