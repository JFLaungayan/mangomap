<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@clsu2.edu.ph'],
            [
                'username' => 'Administrator',
                'password' => Hash::make('Admin123'),
                'role' => 'Admin',
                'status' => 'Active',
                'email_verified_at' => now(),
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('users')
            ->where('email', 'admin@clsu2.edu.ph')
            ->delete();
    }
};
