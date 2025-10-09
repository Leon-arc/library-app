<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'publisher')) {
                $table->string('publisher')->nullable()->after('author');
            }

            if (!Schema::hasColumn('books', 'published_year')) {
                $table->unsignedSmallInteger('published_year')->nullable()->after('publisher');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'published_year')) {
                $table->dropColumn('published_year');
            }

            if (Schema::hasColumn('books', 'publisher')) {
                $table->dropColumn('publisher');
            }
        });
    }
};
