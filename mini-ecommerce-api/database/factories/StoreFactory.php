<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Store>
 */
class StoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    

    public function definition(): array
    {

        $penjualId = User::where('ROLE', 'PENJUAL')->inRandomOrder()->first()?->ID;

        if (!$penjualId) {
            $penjualId = User::factory()->create([
                'PENJUAL' => 'PENJUAL' // Memaksa user baru ini rolenya langsung penjual
            ])->ID; // Sesuaikan jika PK users-mu pakai huruf kecil ->id
        }




        return [
            'STORE_NAME'  => $this->faker->company() . ' Official',
            'STORE_PHOTO'  => 'toko-' . $this->faker->numberBetween(1, 3) . '.png',
            'PAYMENT_OPTS' => json_encode($this->faker->randomElements(['cod', 'dana'], $this->faker->numberBetween(1, 2))),
            // $table->text('payment_opts')->default('["cod"]'); 
            'QRIS'       => 'qris_dummy_' . $this->faker->uuid() . '.png',
            'ID_PENJUAL' => $penjualId, // Pasti terisi ID User yang ber-role penjual
            'STATUS'     => $this->faker->randomElement(['1', '0']),
            'CREATED_AT' => now(),
            'UPDATED_AT' => now(),
        ];
    }
}
