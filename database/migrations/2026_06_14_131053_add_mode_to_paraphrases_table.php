<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('paraphrases', function (Blueprint $table) {
            $table->string('mode')
                ->default('standard')
                ->after('paraphrased_text');
        });
    }

    public function down(): void
    {
        Schema::table('paraphrases', function (Blueprint $table) {
            $table->dropColumn('mode');
        });
    }
};