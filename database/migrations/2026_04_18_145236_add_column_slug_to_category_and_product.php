<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
        });

        DB::table('categories')->orderBy('id')->get()->each(function ($category) {
            $baseSlug = Str::slug($category->name);
            if ($baseSlug === '') {
                $baseSlug = 'category-' . $category->id;
            }

            $slug = $baseSlug;
            if (DB::table('categories')->where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $baseSlug . '-' . $category->id;
            }

            DB::table('categories')->where('id', $category->id)->update(['slug' => $slug]);
        });

        DB::table('products')->orderBy('id')->get()->each(function ($product) {
            $baseSlug = Str::slug($product->name);
            if ($baseSlug === '') {
                $baseSlug = 'product-' . $product->id;
            }

            $slug = $baseSlug;
            if (DB::table('products')->where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug . '-' . $product->id;
            }

            DB::table('products')->where('id', $product->id)->update(['slug' => $slug]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->unique('slug');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
