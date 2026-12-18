<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('id_card_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('orientation', 20)->default('portrait');
            $table->decimal('width_mm', 6, 2)->default(54.00);
            $table->decimal('height_mm', 6, 2)->default(85.60);
            $table->string('background_color', 20)->default('#ffffff');
            $table->string('background_image', 255)->nullable();
            $table->json('elements');
            $table->boolean('is_default')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('id_card_templates');
    }
};
