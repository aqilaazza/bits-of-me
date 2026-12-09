<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certifications', function (Blueprint $table) {
            $table->string('credential_id')->nullable();
            $table->string('certificate_file')->nullable();
            $table->date('expiry_date')->nullable();
            $table->unsignedInteger('display_order')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('certifications', function (Blueprint $table) {
            $table->dropColumn(['credential_id', 'certificate_file', 'expiry_date', 'display_order']);
        });
    }
};
