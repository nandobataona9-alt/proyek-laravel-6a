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
    Schema::create('mahasiswa', function (Blueprint $table) {
        $table->id();

        $table->foreignId('mahasiswa_prodi_id')
            ->constrained('prodi')
            ->cascadeOnDelete()
            ->cascadeOnUpdate();

        $table->string('mahasiswa_nim',20);
        $table->string('mahasiswa_nama',100);
        $table->string('mahasiswa_jeniskelamin',20);
        $table->string('mahasiswa_alamat',255);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_mahasiswa');
    }
};
