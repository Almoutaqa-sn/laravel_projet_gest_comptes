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
    Schema::create('comptes', function (Blueprint $table) {
        $table->string('numero_compte')->primary();
        $table->string('titulaire');
        $table->unsignedBigInteger('type_compte');
        $table->decimal('solde', 15, 2)->default(0);
        $table->date('date_creation')->default(DB::raw('CURRENT_DATE'));
        $table->unsignedBigInteger('statut');
        $table->string('email')->nullable();
        $table->string('telephone')->nullable();
        $table->text('adresse')->nullable();
        $table->unsignedBigInteger('utilisateur_id');
        $table->timestamps();

        $table->foreign('type_compte')->references('id')->on('type_compte');
        $table->foreign('statut')->references('id')->on('statut_compte');
        $table->foreign('utilisateur_id')->references('id')->on('utilisateurs');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comptes');
    }
};
