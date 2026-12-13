<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('works', function (Blueprint $table) {
            $table->index(['status', 'is_featured', 'created_at'], 'works_status_featured_created_idx');
            $table->index(['status', 'category_id', 'created_at'], 'works_status_cat_created_idx');
            $table->index(['status', 'views_count'], 'works_status_views_idx');
            $table->index(['status', 'likes_count'], 'works_status_likes_idx');
            $table->index(['user_id', 'status', 'created_at'], 'works_user_status_created_idx');
        });

        Schema::table('work_views', function (Blueprint $table) {
            $table->index(['work_id', 'viewed_at'], 'work_views_work_viewed_idx');
        });

        Schema::table('work_images', function (Blueprint $table) {
            $table->index(['work_id', 'urutan'], 'work_images_work_order_idx');
        });
    }

    public function down(): void
    {
        Schema::table('works', function (Blueprint $table) {
            $table->dropIndex('works_status_featured_created_idx');
            $table->dropIndex('works_status_cat_created_idx');
            $table->dropIndex('works_status_views_idx');
            $table->dropIndex('works_status_likes_idx');
            $table->dropIndex('works_user_status_created_idx');
        });

        Schema::table('work_views', function (Blueprint $table) {
            $table->dropIndex('work_views_work_viewed_idx');
        });

        Schema::table('work_images', function (Blueprint $table) {
            $table->dropIndex('work_images_work_order_idx');
        });
    }
};
