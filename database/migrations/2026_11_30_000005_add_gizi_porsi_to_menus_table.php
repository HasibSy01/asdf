<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            // Informasi Nilai Gizi langsung per keseluruhan Porsi Kecil
            $table->decimal('energi_kecil_kkal', 8, 2)->nullable()->after('porsi_kecil_rencana');
            $table->decimal('protein_kecil_g', 8, 2)->nullable()->after('energi_kecil_kkal');
            $table->decimal('lemak_kecil_g', 8, 2)->nullable()->after('protein_kecil_g');
            $table->decimal('karbohidrat_kecil_g', 8, 2)->nullable()->after('lemak_kecil_g');
            $table->decimal('serat_kecil_g', 8, 2)->nullable()->after('karbohidrat_kecil_g');

            // Informasi Nilai Gizi langsung per keseluruhan Porsi Besar
            $table->decimal('energi_besar_kkal', 8, 2)->nullable()->after('serat_kecil_g');
            $table->decimal('protein_besar_g', 8, 2)->nullable()->after('energi_besar_kkal');
            $table->decimal('lemak_besar_g', 8, 2)->nullable()->after('protein_besar_g');
            $table->decimal('karbohidrat_besar_g', 8, 2)->nullable()->after('lemak_besar_g');
            $table->decimal('serat_besar_g', 8, 2)->nullable()->after('karbohidrat_besar_g');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn([
                'energi_kecil_kkal',
                'protein_kecil_g',
                'lemak_kecil_g',
                'karbohidrat_kecil_g',
                'serat_kecil_g',
                'energi_besar_kkal',
                'protein_besar_g',
                'lemak_besar_g',
                'karbohidrat_besar_g',
                'serat_besar_g',
            ]);
        });
    }
};

