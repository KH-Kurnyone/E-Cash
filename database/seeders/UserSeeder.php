<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        collect([
            // 1
            [
                'username' => 'Khikmal',
                'password' => bcrypt('khikmal12345'),
                'role' => 'Anak',
            ],
            // 2
            [
                'username' => 'Maiis',
                'password' => bcrypt('maiis12345'),
                'role' => 'Ortu',
            ],
            // 3
            [
                'username' => 'Paudang',
                'password' => bcrypt('paudang12345'),
                'role' => 'Ortu',
            ],
        ])->each(function ($data) {
            User::create($data);
        });
    }
}
