<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'ten_don_vi')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('ten_don_vi')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'ten_don_vi')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('ten_don_vi');
            });
        }
    }
};
