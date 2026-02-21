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
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->string('event_name');
            $table->date('event_date');

            $table->foreignId('location_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->time('start_time')->nullable();
            $table->time('appear_time')->nullable();

            $table->foreignId('coordinator_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('organizer_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->decimal('distance_from_home', 8, 2)->nullable();

            $table->string('flyer_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
