<?php

namespace Database\Seeders;

use App\Models\TransactionDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionDetailSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // TransactionDetail sudah dibuat melalui relationship di TransactionSeeder
        // Seeder ini bisa dihapus atau diisi dengan tambahan data jika diperlukan
    }
}
