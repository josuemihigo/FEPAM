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
        Schema::create('orphelins', function (Blueprint $table) {
            $table->id();
             $table->string('nom');
            $table->string('age');
            $table->string('provenance');
            $table->string('date_entree');
            $table->string('description');
            $table->string('image');
            $table->string('ecole');
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orphelins');
    }
};
