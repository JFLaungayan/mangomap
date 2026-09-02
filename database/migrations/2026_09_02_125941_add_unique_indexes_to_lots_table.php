<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('lots', function (Blueprint $table) {
        $table->unique('lot_tag');
        $table->unique('lot_name');
    });
}

public function down(): void
{
    Schema::table('lots', function (Blueprint $table) {
        $table->dropUnique(['lot_tag']);
        $table->dropUnique(['lot_name']);
    });
}
};
