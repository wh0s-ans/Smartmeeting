<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cours_fichiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cours_id')->constrained('cours')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('nom_original');   // nom affiché
            $table->string('nom_fichier');    // nom stocké sur disque
            $table->string('type_mime');
            $table->unsignedBigInteger('taille'); // bytes
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('cours_fichiers');
    }
};
