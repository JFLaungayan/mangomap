<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lot') && ! Schema::hasTable('lots')) {
            Schema::rename('lot', 'lots');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('lots') && ! Schema::hasTable('lot')) {
            Schema::rename('lots', 'lot');
        }
    }
};
