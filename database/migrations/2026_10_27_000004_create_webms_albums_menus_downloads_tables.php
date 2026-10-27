<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webms_albums', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->enum('type', ['normal', 'banner'])->default('normal');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('visibility', 16)->default('public');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('config')->nullable();
            $table->string('custom_view')->nullable();
            $table->string('custom_layout')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('webms_album_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('album_id')->index();
            $table->unsignedBigInteger('file_id')->nullable()->index();
            $table->string('title')->nullable();
            $table->text('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('config')->nullable();
            $table->timestamps();

            $table->foreign('album_id')->references('id')->on('webms_albums')->cascadeOnDelete();
            $table->foreign('file_id')->references('id')->on('webms_files')->nullOnDelete();
        });

        Schema::create('webms_menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('webms_menu_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('menu_id')->index();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->string('label');
            $table->string('target_type')->default('url');
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('target_url')->nullable();
            $table->boolean('open_new_tab')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('custom_view')->nullable();
            $table->string('custom_layout')->nullable();
            $table->timestamps();

            $table->foreign('menu_id')->references('id')->on('webms_menus')->cascadeOnDelete();
            $table->foreign('parent_id')->references('id')->on('webms_menu_items')->nullOnDelete();
        });

        Schema::create('webms_downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('visibility', 16)->default('public');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('config')->nullable();
            $table->string('custom_view')->nullable();
            $table->string('custom_layout')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('webms_download_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('download_id')->index();
            $table->unsignedBigInteger('file_id')->nullable()->index();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('config')->nullable();
            $table->timestamps();

            $table->foreign('download_id')->references('id')->on('webms_downloads')->cascadeOnDelete();
            $table->foreign('file_id')->references('id')->on('webms_files')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webms_download_files');
        Schema::dropIfExists('webms_downloads');
        Schema::dropIfExists('webms_menu_items');
        Schema::dropIfExists('webms_menus');
        Schema::dropIfExists('webms_album_images');
        Schema::dropIfExists('webms_albums');
    }
};
