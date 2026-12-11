<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_registers', function (Blueprint $table) {
            $table->string('character_style', 10)->default('neutral');
        });
    }

    public function down(): void
    {
        Schema::table('user_registers', function (Blueprint $table) {
            $table->dropColumn('character_style');
        });
    }
};
