<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('grammar_checks', function (Blueprint $table) {
            $table->text('corrected_text')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('grammar_checks', function (Blueprint $table) {
            $table->text('corrected_text')->nullable(false)->change();
        });
    }
};