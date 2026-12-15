<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['categories', 'products', 'banners', 'bridal_packages', 'galleries'];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'gender')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('gender', 16)->default('men')->index();
                });
            }
        }
    }

    public function down(): void
    {
        $tables = ['categories', 'products', 'banners', 'bridal_packages', 'galleries'];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'gender')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('gender');
                });
            }
        }
    }
};
