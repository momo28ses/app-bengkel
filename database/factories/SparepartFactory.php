<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class SparepartFactory extends Factory
{
    public function definition(): array
    {
        $parts = [
            ['Oli Mesin MPX2 0.8L', 'AHM Oil', 55000],
            ['Oli Gardan Matic 120ml', 'Yamalube', 22000],
            ['Kampas Rem Depan Cakram', 'Nissin', 65000],
            ['Kampas Rem Belakang Tromol', 'Federal', 45000],
            ['Busi Standard CPR6EA-9', 'NGK', 25000],
            ['Filter Udara Injeksi', 'Honda Genuine', 58000],
            ['V-Belt & Roller Set CVT', 'Gates', 145000],
            ['Aki Kering GTZ5S 12V', 'GS Astra', 235000],
            ['Bohlam Lampu Depan LED', 'Osram', 75000],
            ['Rantai & Gir Paket 428H', 'SSS', 195000],
        ];

        $selected = fake()->randomElement($parts);

        return [
            'kode_part' => 'PRT-' . fake()->unique()->numerify('####'),
            'nama_part' => $selected[0],
            'merk' => $selected[1],
            'harga' => $selected[2],
            'stok' => fake()->numberBetween(5, 30),
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
        ];
    }
}