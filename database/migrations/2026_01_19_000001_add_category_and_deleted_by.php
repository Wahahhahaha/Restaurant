<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id('categoryid');
                $table->string('categoryname');
                $table->timestamps();
            });

            // Seed default categories
            DB::table('categories')->insert([
                ['categoryname' => 'Food', 'created_at' => now(), 'updated_at' => now()],
                ['categoryname' => 'Beverage', 'created_at' => now(), 'updated_at' => now()],
                ['categoryname' => 'Snack', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (Schema::hasTable('menu')) {
            Schema::table('menu', function (Blueprint $table) {
                if (!Schema::hasColumn('menu', 'categoryid')) {
                    $table->unsignedBigInteger('categoryid')->nullable()->after('menuname');
                }
                if (!Schema::hasColumn('menu', 'deleted_by')) {
                    $table->unsignedBigInteger('deleted_by')->nullable();
                }
            });
        }

        if (Schema::hasTable('promotion')) {
            Schema::table('promotion', function (Blueprint $table) {
                if (!Schema::hasColumn('promotion', 'deleted_by')) {
                    $table->unsignedBigInteger('deleted_by')->nullable();
                }
            });
        }
    }

    public function down()
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->dropColumn(['categoryid', 'deleted_by']);
        });

        Schema::table('promotion', function (Blueprint $table) {
            $table->dropColumn('deleted_by');
        });

        Schema::dropIfExists('categories');
    }
};
