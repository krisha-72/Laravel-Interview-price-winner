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
        Schema::create('prizes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('Prize name (max 255 characters)');
            $table->text('description')->nullable()->comment('Optional prize description');
            // $table->unsignedInteger('quantity')->nullable()->comment('Prize quantity limit (null = unlimited)');
            $table->decimal('probability', 8, 2)->comment('Probability percentage (0-100)');
            $table->boolean('is_active')->default(true)->comment('Active status');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prizes');
    }
};
