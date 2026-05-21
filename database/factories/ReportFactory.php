<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    /**
     * Generate data dummy untuk testing
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(['baru', 'diproses', 'selesai']);
        
        return [
            'user_id' => User::where('role', 'user')->inRandomOrder()->first()->id ?? User::factory(),
            'judul' => $this->faker->sentence(6),
            'isi' => $this->faker->paragraphs(3, true),
            'lokasi' => $this->faker->address(),
            'bukti_foto' => null, // Bisa diisi manual kalau perlu
            'status' => $status,
            'tanggapan' => $status !== 'baru' ? $this->faker->paragraph() : null,
            'admin_id' => $status !== 'baru' ? User::where('role', 'admin')->inRandomOrder()->first()->id : null,
            'tanggapan_at' => $status !== 'baru' ? now()->subDays(rand(1, 7)) : null,
        ];
    }
}