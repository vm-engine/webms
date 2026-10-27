<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webms_files', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 50);
            $table->string('path');
            $table->string('filename');
            $table->string('original_name');
            $table->string('extension', 20);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size')->default(0);
            $table->string('thumbnail_path')->nullable();
            $table->string('source', 20)->default('upload');
            $table->unsignedBigInteger('source_id')->nullable()->index();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webms_files');
    }
};
