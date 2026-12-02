<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        $motors = [
            'Honda Vario 160',
            'Honda Beat Street',
            'Yamaha NMAX 155',
            'Yamaha Aerox 155',
            'Honda PCX 160',
            'Honda Scoopy Prestige',
            'Yamaha Mio M3',
            'Suzuki Satria F150',
        ];

        $kodeKota = fake()->randomElement(['L', 'W', 'N', 'AG', 'S']);
        $angka = fake()->numberBetween(1000, 9999);
        $huruf = strtoupper(fake()->lexify('??'));

        return [
            'nama' => fake()->name(),
            'no_hp' => '08' . fake()->numerify('##########'),
            'plat_nomor' => "{$kodeKota} {$angka} {$huruf}",
            'merk_motor' => fake()->randomElement($motors),
            'status' => 'aktif',
        ];
    }
}