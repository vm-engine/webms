<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('webms_translations', function (Blueprint $table) {
            $table->id();
            $table->string('translatable_type');
            $table->unsignedBigInteger('translatable_id');
            $table->string('locale', 10);
            $table->string('title')->nullable();
            $table->string('label')->nullable();
            $table->text('excerpt')->nullable();
            $table->text('description')->nullable();
            $table->text('caption')->nullable();
            $table->longText('body')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();

            $table->unique(['translatable_type', 'translatable_id', 'locale'], 'webms_translations_owner_locale_unique');
        });

        Schema::create('webms_searchables', function (Blueprint $table) {
            $table->id();
            $table->string('searchable_type', 30);
            $table->unsignedBigInteger('searchable_id');
            $table->string('locale', 10);
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('url', 2048);
            $table->string('image', 2048)->nullable();
            $table->string('parent_label')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['searchable_type', 'searchable_id', 'locale'], 'webms_searchables_entry_unique');
            $table->index(['locale', 'searchable_type']);
        });

        Schema::create('webms_search_terms', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 10);
            $table->string('term', 100);
            $table->unsignedInteger('hits')->default(0);
            $table->boolean('is_hidden')->default(false);
            $table->timestamp('last_searched_at')->nullable();
            $table->timestamps();

            $table->unique(['locale', 'term']);
            $table->index(['locale', 'is_hidden', 'hits']);
        });

        Schema::create('webms_access_grants', function (Blueprint $table) {
            $table->id();
            $table->string('grantable_type');
            $table->unsignedBigInteger('grantable_id');
            $table->string('ability', 16);
            $table->string('principal_type', 8);
            $table->unsignedBigInteger('principal_id');
            $table->boolean('is_base')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(
                ['grantable_type', 'grantable_id', 'ability', 'principal_type', 'principal_id'],
                'webms_access_grants_unique'
            );
            $table->index(['principal_type', 'principal_id', 'ability'], 'webms_access_grants_principal');
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('webms_fields', function (Blueprint $table) {
            $table->id();
            $table->string('owner_type');
            $table->unsignedBigInteger('owner_id');
            $table->string('name', 100);
            $table->string('label');
            $table->string('type', 20);
            $table->json('options')->nullable();
            $table->text('default')->nullable();
            $table->boolean('required')->default(false);
            $table->string('help', 500)->nullable();
            $table->boolean('searchable')->default(false);
            $table->boolean('filterable')->default(false);
            $table->boolean('sortable')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['owner_type', 'owner_id', 'name'], 'webms_fields_owner_name_unique');
        });

        Schema::create('webms_field_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained('webms_fields')->cascadeOnDelete();
            $table->string('valuable_type');
            $table->unsignedBigInteger('valuable_id');
            $table->string('locale', 10);
            $table->text('value')->nullable();
            $table->string('value_index', 191)->nullable();
            $table->decimal('value_number', 20, 6)->nullable();
            $table->dateTime('value_date')->nullable();
            $table->timestamps();

            $table->index(['valuable_type', 'valuable_id'], 'webms_field_values_valuable');
            $table->index(['field_id', 'locale', 'value_index'], 'webms_field_values_index');
            $table->index(['field_id', 'locale', 'value_number'], 'webms_field_values_number');
            $table->index(['field_id', 'locale', 'value_date'], 'webms_field_values_date');
        });

        Schema::create('webms_media_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('owner_type');
            $table->unsignedBigInteger('owner_id');
            $table->string('key', 100);
            $table->string('title');
            $table->string('layout', 20)->default('slider');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['owner_type', 'owner_id', 'key'], 'webms_media_galleries_owner_key_unique');
        });

        Schema::create('webms_media_gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained('webms_media_galleries')->cascadeOnDelete();
            $table->unsignedBigInteger('file_id')->nullable()->index();
            $table->text('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('file_id')->references('id')->on('webms_files')->nullOnDelete();
        });

        Schema::create('webms_routes', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 500)->unique();
            $table->string('handler', 500);
            $table->string('handler_type', 20)->default('livewire');
            $table->json('params')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('webms_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'webms_settings', 'webms_routes', 'webms_media_gallery_images', 'webms_media_galleries',
            'webms_field_values', 'webms_fields', 'webms_access_grants', 'webms_search_terms',
            'webms_searchables', 'webms_translations',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
