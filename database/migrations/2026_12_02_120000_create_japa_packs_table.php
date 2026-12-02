<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('japa_packs', function (Blueprint $table) {
            $table->id();
            $table->string('mantra_name');
            $table->date('clean_on')->nullable();
            $table->string('teacher_name');
            $table->unsignedInteger('attempts')->default(0);
            $table->boolean('clean')->default(false);
            $table->unsignedInteger('count_target')->default(0);
            $table->text('stumble')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('japa_packs');
    }
};
