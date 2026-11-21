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
        Schema::create('benefit_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index();
            $table->string('name');
            $table->string('coverage_type'); // road_traffic, public_transport
            $table->string('transport_mode')->nullable(); // land, sea, air
            $table->string('kind'); // fixed, max, percent_of_max
            $table->bigInteger('amount');
            $table->text('unit_note')->nullable();
            $table->foreignId('regulation_id')->constrained('regulations')->onDelete('restrict');
            $table->string('article_ref')->nullable();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestampTz('verified_at')->nullable();
            $table->boolean('needs_verification')->default(true);
            $table->timestampsTz();
        });

        DB::statement("ALTER TABLE benefit_rules ADD CONSTRAINT benefit_rules_amount_check CHECK (amount >= 0)");
        DB::statement("ALTER TABLE benefit_rules ADD CONSTRAINT benefit_rules_coverage_type_check CHECK (coverage_type IN ('road_traffic', 'public_transport'))");
        DB::statement("ALTER TABLE benefit_rules ADD CONSTRAINT benefit_rules_transport_mode_check CHECK (transport_mode IS NULL OR transport_mode IN ('land', 'sea', 'air'))");
        DB::statement("ALTER TABLE benefit_rules ADD CONSTRAINT benefit_rules_kind_check CHECK (kind IN ('fixed', 'max', 'percent_of_max'))");

        // Kunci Unik Gabungan berbasis COALESCE (PG15/16/17 compatible)
        DB::statement("CREATE UNIQUE INDEX benefit_rules_compound_unique ON benefit_rules (code, coverage_type, COALESCE(transport_mode, 'ALL'), effective_from)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('benefit_rules');
    }
};
