<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 30)->nullable();
            $table->string('color', 20)->default('#3b82f6');
            $table->string('motto', 255)->nullable();
            $table->string('captain_name', 100)->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'house_id')) {
                $table->unsignedBigInteger('house_id')->nullable()->after('category_id');
                $table->foreign('house_id')->references('id')->on('houses')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'house_id')) {
                $table->dropForeign(['house_id']);
                $table->dropColumn('house_id');
            }
        });

        Schema::dropIfExists('houses');
    }
};
