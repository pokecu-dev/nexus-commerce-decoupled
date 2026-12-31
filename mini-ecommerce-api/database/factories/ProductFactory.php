<?php

namespace Database\Factories;

use App\Models\TBProduct;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends Factory <TBProduk>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = TBProduct::class;

    public function definition(): array
    {
        
        $tokoId = DB::table('store')->pluck('ID')->random();

        return [
            'ID_TOKO'     => $tokoId,
            'NAMA_PRODUK' => $this->faker->randomElement([
                'Kripik Kaca Pedas', 'Baso Aci Instan', 'Es Kopi Susu Gula Aren', 
                'Kaos Polos Oversize', 'Earphone Bluetooth TWS', 'Roti Bakar Bandung'
            ]) . ' ' . $this->faker->numberBetween(1, 100),
            'HARGA'       => (string) $this->faker->randomElement([2000,2500,3000,3500,5000,10000,15000,20000]), // Disimpan jadi string sesuai migration-mu (15)
            'KATEGORI'    => $this->faker->randomElement(['makanan', 'minuman', 'snack', 'pakaian', 'elektronik', 'umum']),
            'STOCK'        => $this->faker->numberBetween(0, 150),
            'STATUS'      => $this->faker->randomElement(['tersedia', 'habis', 'nonaktif']),
            'FOTO_PRODUK' => 'produk-' . $this->faker->numberBetween(1, 5) . '.jpg', // Dummy nama file
            'DESK'        => $this->faker->paragraph(),
            'RATING'      => $this->faker->randomFloat(1, 3.5, 5.0), // Rating acak antara 3.5 sampai 5.0
            'CREATED_AT'  => now(),
            'UPDATED_AT'  => now(),
        ];
    }
}
