<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_details', function (Blueprint $table) {
            $table->string('heading')->nullable();
            $table->string('role')->nullable();
            $table->string('timeline')->nullable();
            $table->string('impact')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('project_details', function (Blueprint $table) {
            $table->dropColumn(['heading', 'role', 'timeline', 'impact']);
        });
    }
};
