<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('whatsapp')->nullable();
            $table->string('availability')->nullable();
            $table->json('about_paragraphs')->nullable();
            $table->json('about_facts')->nullable();
            $table->json('interests')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp',
                'availability',
                'about_paragraphs',
                'about_facts',
                'interests',
            ]);
        });
    }
};
