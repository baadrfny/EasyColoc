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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('color')->default('gray')->after('name');
        });
        
        // Make colocation_id nullable
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['colocation_id']);
            $table->foreignId('colocation_id')->nullable()->change();
        });
        
        Schema::table('categories', function (Blueprint $table) {
            $table->foreign('colocation_id')->references('id')->on('colocations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('color');
        });
    }
};
