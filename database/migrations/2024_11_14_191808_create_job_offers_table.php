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
        Schema::create('job_offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('contract_type');
            $table->integer('min_salary')->nullable();
            $table->integer('max_salary')->nullable();
            $table->date('publication_date')->nullable();
            $table->date('limit_date');
            $table->enum('status', ['brouillon', 'publiée', 'en_cours_d_etude', 'fermé'])->default('brouillon');
            $table->json('competences');
            $table->string('departement');
            $table->string('position');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_offers');
    }
};
