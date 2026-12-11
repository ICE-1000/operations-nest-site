<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Everything the public site shows lives in these tables and is edited in the
 * Filament admin at /admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('sources', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('number');
            $table->text('citation');
            $table->string('url')->nullable();
            $table->string('link_label')->nullable();
            $table->timestamps();
        });

        // One row per block of the page. Order and visibility drive the page.
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('nav_label')->nullable();
            $table->string('eyebrow')->nullable();
            $table->text('title')->nullable();
            $table->text('lead')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->json('extra')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // Simple repeated items inside a section: facts, privacy points, statistics, proofs, audiences.
        Schema::create('section_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('meta')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('source_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('capabilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tagline');
            $table->text('headline');
            $table->text('body')->nullable();
            $table->text('quote')->nullable();
            $table->json('bullets')->nullable();
            $table->string('image')->nullable();
            $table->boolean('show_in_strip')->default(true);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('principles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('citation');
            $table->foreignId('source_id')->nullable()->constrained()->nullOnDelete();
            $table->text('headline');
            $table->text('body');
            $table->text('application');
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('safeguards', function (Blueprint $table) {
            $table->id();
            $table->string('level');
            $table->text('title');
            $table->text('body')->nullable();
            $table->unsignedTinyInteger('tone')->default(1);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('architecture_layers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->json('chips')->nullable();
            $table->string('zone')->default('device'); // device | cloud
            $table->boolean('is_core')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('comparison_rows', function (Blueprint $table) {
            $table->id();
            $table->string('feature');
            $table->text('cloud')->nullable();
            $table->text('local')->nullable();
            $table->text('nest')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('status_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('label');
            $table->string('tone')->default('pass'); // pass | sim | neutral | fail
            $table->string('note')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->boolean('is_open')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('briefing_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('team_size')->nullable();
            $table->text('first_task')->nullable();
            $table->string('status')->default('new'); // new | contacted | scheduled | closed
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['briefing_requests', 'faqs', 'status_items', 'comparison_rows', 'architecture_layers', 'safeguards',
            'principles', 'capabilities', 'section_items', 'sections', 'sources', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
