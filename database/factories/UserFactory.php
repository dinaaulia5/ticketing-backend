<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $sequence = 1000;
        $sequence++;
        $name = fake()->name();

        return [
            'name' => $name,
            'employee_id' => fn() => Employee::query()->create([
                'name' => $name,
                'auth_id' => $sequence,
                'nup' => 900000 + $sequence,
                'division' => 'IT & Operasional',
                'position' => 'Staff',
                'departement_code' => 'OPS',
                'phone' => '0812' . str_pad((string) $sequence, 8, '0', STR_PAD_LEFT),
                'employee_status' => 'active',
            ])->id,
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
