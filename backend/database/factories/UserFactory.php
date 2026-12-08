<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= 'password',
            'locale' => 'en',
            'remember_token' => Str::random(10),
        ];
    }

    public function role(Role $role): static
    {
        return $this->afterCreating(fn (User $user) => $user->assignRole($role->value));
    }

    public function caregiver(): static
    {
        return $this->state(fn () => [
            'email' => null,
            'password' => null,
            'phone' => '+8801'.fake()->unique()->numerify('7########'),
            'phone_verified_at' => now(),
            'locale' => 'bn',
        ])->afterCreating(function (User $user) {
            $user->assignRole(Role::Caregiver->value);
            $user->caregiverProfile()->create();
        });
    }
}
