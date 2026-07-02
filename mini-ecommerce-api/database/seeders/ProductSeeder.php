<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\TBProduct;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('list_toko')->count() == 0) {
            $this->command->info('Waduh bang, isi dulu seeder list_toko nya baru run seeder produk ini!');
            return;
        }
        TBProduct::factory()->count(30)->create();
    }
}
