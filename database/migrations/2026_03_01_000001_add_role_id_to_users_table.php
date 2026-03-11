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
        Schema::table('users', function (Blueprint $table) {
            // add nullable foreign key first so existing rows aren't broken
            $table->foreignId('role_id')->nullable()->after('id')->constrained('roles')->nullOnDelete();
        });

        // migrate existing string roles into the new table
        if (Schema::hasColumn('users', 'role')) {
            $users = DB::table('users')->select('id', 'role')->get();
            foreach ($users as $u) {
                $roleRow = DB::table('roles')->where('nombre', $u->role)->first();
                if ($roleRow) {
                    DB::table('users')->where('id', $u->id)->update(['role_id' => $roleRow->id]);
                }
            }
        }

        // finally drop the old column (nullable because we filled it)
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user');
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};