<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_variant_attributes')) {
            return;
        }

        $hasForeignKey = collect(DB::select(
            "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
             AND TABLE_NAME = 'product_variant_attributes'
             AND COLUMN_NAME = 'product_variant_id'
             AND REFERENCED_TABLE_NAME IS NOT NULL"
        ))->isNotEmpty();

        if ($hasForeignKey) {
            return;
        }

        Schema::table('product_variant_attributes', function (Blueprint $table) {
            $table->foreign('product_variant_id')
                ->references('id')
                ->on('product_variants')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // Intentionally left empty — do not drop FK if other envs depend on it.
    }
};
