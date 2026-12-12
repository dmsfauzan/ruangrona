<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Str::random(20);

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@ruangrona.test',
                'password' => $password,
            ]
        );

        // is_admin di-set eksplisit karena tidak di-fillable.
        if (! $admin->is_admin) {
            $admin->is_admin = true;
            $admin->save();
        }

        if ($admin->wasRecentlyCreated && $this->command) {
            $this->command->warn('Akun admin dibuat. Catat kredensial berikut, password tidak ditampilkan lagi:');
            $this->command->info('Email    : '.$admin->email);
            $this->command->info('Password : '.$password);
        }
    }
}
