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
    Schema::create('transactions', function (Blueprint $table) {
        $table->string('id_transaction')->primary();
        $table->string('numero_compte');
        $table->unsignedBigInteger('type_transaction');
        $table->decimal('montant', 15, 2);
        $table->datetime('date_transaction')->default(DB::raw('CURRENT_TIMESTAMP'));
        $table->unsignedBigInteger('statut');
        $table->text('description')->nullable();
        $table->timestamps();

        $table->foreign('numero_compte')->references('numero_compte')->on('comptes');
        $table->foreign('type_transaction')->references('id')->on('type_transaction');
        $table->foreign('statut')->references('id')->on('statut_transaction');
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
