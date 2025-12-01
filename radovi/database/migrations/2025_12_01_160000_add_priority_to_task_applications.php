<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('task_applications', function (Blueprint $table) {
            $table->unsignedTinyInteger('priority')->default(1)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('task_applications', function (Blueprint $table) {
            $table->dropColumn('priority');
        });
    }
};
