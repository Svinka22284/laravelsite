<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // создаём пользователя БЕЗ factory
$user = User::factory()->create([
    'name' => 'Новіков Геннадій',
    'email' => 'test@test.com',
    'role' => 'admin',
]);

        $this->callWith(MainSeeder::class, [
            'userId' => $user->id
        ]);
    }
}