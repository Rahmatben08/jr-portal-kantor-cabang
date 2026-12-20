<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION public.immutable_unaccent(text)
            RETURNS text
            LANGUAGE sql
            IMMUTABLE
            PARALLEL SAFE
            STRICT
            AS $$
                SELECT public.unaccent('public.unaccent'::regdictionary, $1);
            $$
        SQL);

        DB::statement('CREATE INDEX IF NOT EXISTS offices_name_immutable_unaccent_lower_trgm_idx ON public.offices USING gin (public.immutable_unaccent(lower(name)) gin_trgm_ops)');
        DB::statement('CREATE INDEX IF NOT EXISTS offices_city_immutable_unaccent_lower_trgm_idx ON public.offices USING gin (public.immutable_unaccent(lower(city)) gin_trgm_ops)');
        DB::statement('CREATE INDEX IF NOT EXISTS offices_address_immutable_unaccent_lower_trgm_idx ON public.offices USING gin (public.immutable_unaccent(lower(address)) gin_trgm_ops)');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('DROP INDEX IF EXISTS offices_address_immutable_unaccent_lower_trgm_idx');
        DB::statement('DROP INDEX IF EXISTS offices_city_immutable_unaccent_lower_trgm_idx');
        DB::statement('DROP INDEX IF EXISTS offices_name_immutable_unaccent_lower_trgm_idx');
        DB::statement('DROP FUNCTION IF EXISTS public.immutable_unaccent(text)');
    }
};
