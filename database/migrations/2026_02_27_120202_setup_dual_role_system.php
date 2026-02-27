<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure the memberships table has the role column
        if (!Schema::hasColumn('memberships', 'role')) {
            Schema::table('memberships', function (Blueprint $table) {
                $table->enum('role', ['owner', 'member'])->default('member')->after('user_id');
            });
        }

        // Update existing memberships to set proper roles based on colocation ownership
        // This is a one-time migration to set existing owners
        DB::statement("
            UPDATE memberships m 
            JOIN colocations c ON m.colocation_id = c.id 
            SET m.role = 'owner' 
            WHERE m.user_id = c.owner_id AND m.role = 'member'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: We don't drop the role column as it might be used by existing data
        // The role column in memberships should be kept for the dual role system
    }
};
