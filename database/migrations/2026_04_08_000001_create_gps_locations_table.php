<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gps_locations', function (Blueprint $table): void {
            $table->id();
            $table->string('device_name')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('accuracy', 8, 2)->nullable();
            $table->decimal('speed', 8, 2)->nullable();
            $table->decimal('battery_level', 5, 2)->nullable();
            $table->string('source', 50)->default('smartphone');
            $table->string('notes')->nullable();
            $table->timestamp('tracked_at')->index();
            $table->timestamps();

            $table->index(['device_name', 'tracked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gps_locations');
    }
};
