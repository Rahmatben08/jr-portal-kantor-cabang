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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->string('pin_hash');
            $table->foreignId('office_id')->constrained('offices')->onDelete('restrict');
            $table->foreignId('original_office_id')->nullable()->constrained('offices')->onDelete('set null');
            $table->foreignId('claim_scenario_id')->nullable()->constrained('claim_scenarios')->onDelete('set null');
            $table->string('topic');
            $table->text('requester_name');
            $table->text('requester_email')->nullable();
            $table->text('requester_phone')->nullable();
            $table->string('email_hash')->nullable()->index();
            $table->text('subject');
            $table->date('accident_date')->nullable();
            $table->string('status')->default('new');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestampTz('first_response_at')->nullable();
            $table->timestampTz('answered_at')->nullable();
            $table->timestampTz('closed_at')->nullable();
            $table->timestampTz('sla_breached_at')->nullable();
            $table->string('consent_version');
            $table->timestampTz('consented_at');
            $table->string('ip_hash')->nullable();
            $table->timestampTz('anonymized_at')->nullable();
            $table->timestampsTz();

            $table->index('status');
            $table->index('created_at');
        });

        DB::statement("ALTER TABLE consultations ADD CONSTRAINT consultations_topic_check CHECK (topic IN ('documents', 'deadline', 'procedure', 'office_info', 'status_followup', 'other'))");
        DB::statement("ALTER TABLE consultations ADD CONSTRAINT consultations_status_check CHECK (status IN ('new', 'in_progress', 'waiting_requester', 'answered', 'closed', 'spam'))");
        DB::statement("ALTER TABLE consultations ADD CONSTRAINT consultations_contact_check CHECK ((requester_email IS NOT NULL OR requester_phone IS NOT NULL) OR anonymized_at IS NOT NULL)");

        Schema::create('consultation_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->onDelete('cascade');
            $table->string('sender_type');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('body');
            $table->boolean('is_internal')->default(false);
            $table->timestampTz('created_at')->useCurrent();

            $table->index(['consultation_id', 'created_at']);
        });

        DB::statement("ALTER TABLE consultation_messages ADD CONSTRAINT consultation_messages_sender_type_check CHECK (sender_type IN ('requester', 'officer', 'system'))");

        Schema::create('consultation_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->onDelete('cascade');
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->foreignId('from_office_id')->nullable()->constrained('offices')->onDelete('set null');
            $table->foreignId('to_office_id')->nullable()->constrained('offices')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('note')->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->index(['consultation_id', 'created_at']);
        });

        Schema::create('consultation_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->unique()->constrained('consultations')->onDelete('cascade');
            $table->smallInteger('rating');
            $table->text('comment')->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement("ALTER TABLE consultation_feedbacks ADD CONSTRAINT consultation_feedbacks_rating_check CHECK (rating BETWEEN 1 AND 5)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_feedbacks');
        Schema::dropIfExists('consultation_status_histories');
        Schema::dropIfExists('consultation_messages');
        Schema::dropIfExists('consultations');
    }
};
