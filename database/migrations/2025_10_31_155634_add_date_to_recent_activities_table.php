<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recent_activities', function (Blueprint $table) {
            $table->timestamp('date')->nullable()->after('action');
        });
    }

    public function down(): void
    {
        Schema::table('recent_activities', function (Blueprint $table) {
            $table->dropColumn('date');
        });
    }
};