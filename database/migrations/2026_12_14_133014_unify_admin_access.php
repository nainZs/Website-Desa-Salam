<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_before_unification')->nullable();
            $table->string('role')->default('administrator')->change();
        });

        DB::table('users')->whereIn('role', ['editor', 'operator'])->update([
            'role_before_unification' => DB::raw('role'),
            'role' => 'administrator',
            'auth_version' => DB::raw('auth_version + 1'),
        ]);
    }

    public function down(): void
    {
        DB::table('users')->whereNotNull('role_before_unification')->update([
            'role' => DB::raw('role_before_unification'),
            'auth_version' => DB::raw('auth_version + 1'),
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('editor')->change();
            $table->dropColumn('role_before_unification');
        });
    }
};
