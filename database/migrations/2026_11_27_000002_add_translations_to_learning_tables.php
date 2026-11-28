<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['learning_levels', 'topics', 'lessons', 'questions', 'answer_options'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->json('translations')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['answer_options', 'questions', 'lessons', 'topics', 'learning_levels'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('translations');
            });
        }
    }
};
