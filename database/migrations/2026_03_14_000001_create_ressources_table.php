<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ressources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('nom_original');
            $table->string('nom_fichier');
            $table->string('type_mime');
            $table->unsignedBigInteger('taille');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('ressources');
    }
};
