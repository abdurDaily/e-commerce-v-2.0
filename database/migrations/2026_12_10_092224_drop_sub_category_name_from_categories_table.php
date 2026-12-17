<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Every category (at any level) now keeps its name in category_name.
     */
    public function up(): void
    {
        DB::table('categories')
            ->whereNotNull('category_id')
            ->whereNotNull('sub_category_name')
            ->where('sub_category_name', '!=', '')
            ->update(['category_name' => DB::raw('sub_category_name')]);

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('sub_category_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('sub_category_name')->nullable();
        });

        DB::table('categories')
            ->whereNotNull('category_id')
            ->update(['sub_category_name' => DB::raw('category_name')]);
    }
};
