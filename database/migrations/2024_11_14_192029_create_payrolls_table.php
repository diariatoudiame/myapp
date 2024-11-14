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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contract_id');
            $table->foreign('contract_id')->references('id')->on('contracts')->onDelete('cascade');
            $table->date('pay_date');
//            $table->decimal('heures_supplementaires', 10, 2)->default(0);
//            $table->decimal('primes_additionnelles', 10, 2)->default(0);
//            $table->decimal('deductions', 10, 2)->default(0);
//            $table->decimal('montant_brut', 10, 2);
//            $table->decimal('montant_net', 10, 2);
//            $table->string('periode');
//            $table->boolean('est_paye')->default(false);
            $table->string('attached-file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
