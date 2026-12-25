<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('info_elite', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string('system')->max(255);
            $table->string('planet');
            $table->string('description')->max(255)->nullable();
            $table->string('type');
            $table->string('ressource')->max(255)->nullable();
            $table->boolean('private')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('info_elite', function (Blueprint $table) {
            $table->dropColumn(['system', 'planet', 'description', 'type', 'ressource', 'private', 'created_at', 'updated_at']);
        });
    }
};
