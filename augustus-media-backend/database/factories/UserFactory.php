<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User> */
class UserFactory extends Factory
{
    protected $model = \App\Models\User::class;

    public function definition()
    {
        $firstNames = ['John', 'Jane', 'Michael', 'Sarah', 'David', 'Emma', 'James', 'Lisa', 'Robert', 'Mary', 'William', 'Jennifer', 'Christopher', 'Elizabeth', 'Daniel'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson'];
        
        $firstName = fake()->randomElement($firstNames);
        $lastName = fake()->randomElement($lastNames);
        $name = $firstName . ' ' . $lastName;
        
        return [
            'name' => $name,
            'email' => strtolower($firstName . '.' . $lastName) . fake()->numberBetween(1, 999) . '@example.com',
            'password' => Hash::make('password'),
            'role' => 'editor',
            'is_active' => true,
        ];
    }

    public function admin()
    {
        return $this->state(fn () => ['role' => 'admin']);
    }
}
