<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCatalogFavoritesQuotesAdminFeatures extends Migration
{
    public function up()
    {
        Schema::table('books', function (Blueprint $table) {
            $table->unsignedInteger('price_cents')->nullable()->after('pages');
            $table->string('currency', 3)->default('RUB')->after('price_cents');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->string('status', 16)->default('approved')->after('body')->index();
        });

        Schema::table('chapters', function (Blueprint $table) {
            $table->boolean('is_discussion_visible')->default(true)->after('is_published')->index();
        });

        Schema::create('book_quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->text('quote_text');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'book_id']);
        });

        Schema::create('admin_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('action', 120);
            $table->string('subject_type', 120)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin_logs');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('book_quotes');

        Schema::table('chapters', function (Blueprint $table) {
            $table->dropColumn('is_discussion_visible');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['price_cents', 'currency']);
        });
    }
}
