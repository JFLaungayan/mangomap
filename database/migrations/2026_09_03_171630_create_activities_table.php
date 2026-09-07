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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lot_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('activity_type', 50);

            $table->string('title');

            $table->text('description')
                ->nullable();

            $table->dateTime('scheduled_at');

            $table->enum('status', [
                'Scheduled',
                'Completed',
                'Cancelled',
            ])->default('Scheduled');

            $table->text('remarks')
                ->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index([
                'lot_id',
                'scheduled_at',
            ]);

            $table->index([
                'status',
                'scheduled_at',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
