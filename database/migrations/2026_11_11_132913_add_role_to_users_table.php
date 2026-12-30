<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasRoleColumn = Schema::hasColumn('users', 'role');

        Schema::table('users', function (Blueprint $table) use ($hasRoleColumn) {
            $column = $table->string('role')->default('staff')->after('email');

            if ($hasRoleColumn) {
                $column->change();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};