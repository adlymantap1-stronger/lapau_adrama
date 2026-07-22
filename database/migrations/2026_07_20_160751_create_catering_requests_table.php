<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catering_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->date('event_date');
            $table->text('event_location');
            $table->integer('estimated_guests');
            $table->decimal('budget', 12, 0)->nullable();
            $table->text('menu_preference')->nullable();
            $table->text('special_requests')->nullable();
            $table->enum('status', ['pending', 'reviewed', 'confirmed', 'cancelled'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catering_requests');
    }
};
