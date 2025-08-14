<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use Carbon\Carbon;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 50; $i++) {
            Customer::create([
                'nama' => 'Customer ' . $i,
                'alamat' => 'Alamat ' . $i,
                'no_telepon' => '08123' . rand(100000, 999999),
                'tanggal_registrasi' => Carbon::now()->subDays(rand(0, 365)),
            ]);
        }
    }
}
