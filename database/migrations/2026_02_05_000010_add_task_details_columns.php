<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'group_id')) {
                $table->foreignId('group_id')->nullable()->after('teacher_id')->constrained('groups')->nullOnDelete();
            }
            if (!Schema::hasColumn('tasks', 'review_type')) {
                $table->string('review_type', 60)->default('Ручная проверка')->after('instructions');
            }
            if (!Schema::hasColumn('tasks', 'rubric')) {
                $table->string('rubric', 60)->default('Стандартная')->after('review_type');
            }
            if (!Schema::hasColumn('tasks', 'effort')) {
                $table->unsignedTinyInteger('effort')->default(3)->after('rubric');
            }
            if (!Schema::hasColumn('tasks', 'criteria')) {
                $table->json('criteria')->nullable()->after('effort');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'group_id')) {
                $table->dropForeign(['group_id']);
                $table->dropColumn('group_id');
            }
            if (Schema::hasColumn('tasks', 'review_type')) {
                $table->dropColumn('review_type');
            }
            if (Schema::hasColumn('tasks', 'rubric')) {
                $table->dropColumn('rubric');
            }
            if (Schema::hasColumn('tasks', 'effort')) {
                $table->dropColumn('effort');
            }
            if (Schema::hasColumn('tasks', 'criteria')) {
                $table->dropColumn('criteria');
            }
        });
    }
};
