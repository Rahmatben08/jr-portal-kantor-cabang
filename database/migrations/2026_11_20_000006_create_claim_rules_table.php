<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('claim_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index();
            $table->string('title');
            $table->integer('value_number')->nullable();
            $table->string('value_unit')->nullable(); // day, month
            $table->text('description');
            $table->foreignId('regulation_id')->constrained('regulations')->onDelete('restrict');
            $table->string('article_ref')->nullable();
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->timestampTz('verified_at')->nullable();
            $table->boolean('needs_verification')->default(true);
            $table->timestampsTz();
        });

        DB::statement("ALTER TABLE claim_rules ADD CONSTRAINT claim_rules_value_unit_check CHECK (value_unit IS NULL OR value_unit IN ('day', 'month'))");

        // Kunci Unik Gabungan berbasis COALESCE (PG15/16/17 compatible)
        DB::statement("CREATE UNIQUE INDEX claim_rules_compound_unique ON claim_rules (code, regulation_id, COALESCE(effective_from, '1970-01-01'::date))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('claim_rules');
    }
};
