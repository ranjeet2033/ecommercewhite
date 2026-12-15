<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bridal_packages') && !Schema::hasColumn('bridal_packages', 'image')) {
            Schema::table('bridal_packages', function (Blueprint $table) {
                $table->string('image')->nullable()->after('features');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bridal_packages') && Schema::hasColumn('bridal_packages', 'image')) {
            Schema::table('bridal_packages', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
