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
        Schema::create('regulations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('type'); // uu, pp, pmk, other
            $table->string('number');
            $table->smallInteger('year');
            $table->string('source_url');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->string('status')->default('active'); // active, superseded, unknown
            $table->timestampTz('verified_at')->nullable();
            $table->boolean('needs_verification')->default(true);
            $table->timestampsTz();

            $table->index(['type', 'status']);
        });

        DB::statement("ALTER TABLE regulations ADD CONSTRAINT regulations_type_check CHECK (type IN ('uu', 'pp', 'pmk', 'other'))");
        DB::statement("ALTER TABLE regulations ADD CONSTRAINT regulations_status_check CHECK (status IN ('active', 'superseded', 'unknown'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regulations');
    }
};
