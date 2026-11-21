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
        Schema::create('claim_scenarios', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description');
            $table->smallInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description');
            $table->boolean('is_original_required')->default(false);
            $table->boolean('is_conditional')->default(false);
            $table->text('condition_note')->nullable();
            $table->timestampsTz();
        });

        Schema::create('scenario_documents', function (Blueprint $table) {
            $table->foreignId('scenario_id')->constrained('claim_scenarios')->onDelete('cascade');
            $table->foreignId('document_id')->constrained('documents')->onDelete('restrict');
            $table->boolean('is_required')->default(true);
            $table->text('note')->nullable();
            $table->smallInteger('sort')->default(0);

            $table->primary(['scenario_id', 'document_id']);
            $table->index('document_id');
        });

        Schema::create('scenario_benefits', function (Blueprint $table) {
            $table->foreignId('scenario_id')->constrained('claim_scenarios')->onDelete('cascade');
            $table->foreignId('benefit_rule_id')->constrained('benefit_rules')->onDelete('restrict');

            $table->primary(['scenario_id', 'benefit_rule_id']);
            $table->index('benefit_rule_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scenario_benefits');
        Schema::dropIfExists('scenario_documents');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('claim_scenarios');
    }
};
