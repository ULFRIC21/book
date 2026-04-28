<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexes extends Migration
{
    public function up()
    {
        Schema::table('books', function (Blueprint $table) {
            $table->index('title');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index(['book_id', 'created_at']);
            $table->index('user_id');
        });

        Schema::table('chapter_comments', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('created_at');
        });

        Schema::table('wishlist_items', function (Blueprint $table) {
            $table->index('wishlist_id');
            $table->index('book_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('created_at');
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('wishlist_items', function (Blueprint $table) {
            $table->dropIndex(['wishlist_id']);
            $table->dropIndex(['book_id']);
        });

        Schema::table('chapter_comments', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['book_id', 'created_at']);
            $table->dropIndex(['user_id']);
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['title']);
        });
    }
}

