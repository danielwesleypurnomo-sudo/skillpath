<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * V3.0.0 migrasi 1:1: data berasal dari dump native V2.6.6
     * (C:\SPQA\mig\backup\v266_data_only.sql → diimpor setelah migrate).
     * Seeder tidak melakukan apa-apa agar migrate:fresh --seed tidak menimpa data native.
     */
    public function run(): void
    {
        // no-op — sumber data: v266_data_only.sql
    }
}
