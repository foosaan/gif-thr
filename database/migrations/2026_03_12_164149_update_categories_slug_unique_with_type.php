<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Drop the old unique index on slug only
            $table->dropUnique(['slug']);
            // Add composite unique index on slug + type
            $table->unique(['slug', 'type']);
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['slug', 'type']);
            $table->unique('slug');
        });
    }
};
