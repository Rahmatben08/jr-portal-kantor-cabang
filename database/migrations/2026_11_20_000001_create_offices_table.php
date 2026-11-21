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
        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('offices')->onDelete('restrict');
            $table->string('type');
            $table->string('name');
            $table->string('slug');
            $table->text('address');
            $table->string('city')->index();
            $table->string('province')->index();
            $table->string('postal_code')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('service_area')->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->string('maps_url')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('head_position')->nullable();
            $table->boolean('handles_claims')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('source_url')->nullable();
            $table->timestampTz('verified_at')->nullable();
            $table->string('hours_source')->nullable();
            $table->timestampTz('hours_verified_at')->nullable();
            $table->text('hours_note')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        // Kolom search_vector dan konstrain basis data PostgreSQL
        DB::statement('ALTER TABLE offices ADD COLUMN search_vector tsvector');
        DB::statement("ALTER TABLE offices ADD CONSTRAINT offices_type_check CHECK (type IN ('head_office', 'regional', 'branch', 'service_post'))");
        DB::statement("ALTER TABLE offices ADD CONSTRAINT offices_hours_source_check CHECK (hours_source IS NULL OR hours_source IN ('official', 'google_maps', 'phone', 'unknown'))");

        // Indeks parsial unik untuk slug (hanya baris yang belum dihapus)
        DB::statement('CREATE UNIQUE INDEX offices_slug_unique ON offices (slug) WHERE deleted_at IS NULL');

        // Indeks GIN untuk pencarian teks penuh dan trigram toleran salah ketik
        DB::statement('CREATE INDEX offices_search_vector_idx ON offices USING gin (search_vector)');
        DB::statement('CREATE INDEX offices_name_trgm_idx ON offices USING gin (name gin_trgm_ops)');
        DB::statement('CREATE INDEX offices_city_trgm_idx ON offices USING gin (city gin_trgm_ops)');

        // Trigger PostgreSQL untuk pembaruan search_vector otomatis dengan unaccent
        DB::statement("
            CREATE OR REPLACE FUNCTION offices_search_vector_trigger() RETURNS trigger AS $$
            BEGIN
                NEW.search_vector :=
                    setweight(to_tsvector('indonesian', coalesce(unaccent(NEW.name), '')), 'A') ||
                    setweight(to_tsvector('indonesian', coalesce(unaccent(NEW.city), '')), 'B') ||
                    setweight(to_tsvector('indonesian', coalesce(unaccent(NEW.province), '')), 'C') ||
                    setweight(to_tsvector('indonesian', coalesce(unaccent(NEW.address), '')), 'D');
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;
        ");

        DB::statement("
            CREATE TRIGGER offices_search_vector_update
            BEFORE INSERT OR UPDATE ON offices
            FOR EACH ROW EXECUTE FUNCTION offices_search_vector_trigger();
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS offices_search_vector_update ON offices');
        DB::statement('DROP FUNCTION IF EXISTS offices_search_vector_trigger()');
        Schema::dropIfExists('offices');
    }
};
