<?php

use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'adminPusat@gmail.com',
            'password' => Hash::make('adminPusat'), // Pastikan mengganti dengan password yang aman
            'role' => 'adminpusat', // Jika ada kolom role
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}
