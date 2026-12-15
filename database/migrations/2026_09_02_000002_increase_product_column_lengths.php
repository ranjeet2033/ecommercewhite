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
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE products MODIFY name TEXT NULL");
            DB::statement("ALTER TABLE products MODIFY slug VARCHAR(1000) NOT NULL");
            DB::statement("ALTER TABLE products MODIFY sku VARCHAR(500) NULL");
            DB::statement("ALTER TABLE products MODIFY barcode VARCHAR(500) NULL");
            DB::statement("ALTER TABLE products MODIFY material TEXT NULL");
            DB::statement("ALTER TABLE products MODIFY occasion TEXT NULL");
            DB::statement("ALTER TABLE products MODIFY meta_title TEXT NULL");
            DB::statement("ALTER TABLE products MODIFY meta_keywords TEXT NULL");

            DB::statement("ALTER TABLE product_variants MODIFY size TEXT NULL");
            DB::statement("ALTER TABLE product_variants MODIFY color TEXT NULL");
            DB::statement("ALTER TABLE product_variants MODIFY sku VARCHAR(500) NULL");
        } else {
            Schema::table('products', function (Blueprint $table) {
                $table->text('name')->nullable()->change();
                $table->string('slug', 1000)->change();
                $table->string('sku', 500)->nullable()->change();
                $table->string('barcode', 500)->nullable()->change();
                $table->text('material')->nullable()->change();
                $table->text('occasion')->nullable()->change();
                $table->text('meta_title')->nullable()->change();
                $table->text('meta_keywords')->nullable()->change();
            });

            Schema::table('product_variants', function (Blueprint $table) {
                $table->text('size')->nullable()->change();
                $table->text('color')->nullable()->change();
                $table->string('sku', 500)->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
