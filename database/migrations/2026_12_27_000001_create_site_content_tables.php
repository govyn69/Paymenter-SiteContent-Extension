<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_content_news', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('site_content_announcements', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->string('button_label')->nullable();
            $table->string('button_url')->nullable();
            $table->string('style')->default('blue');
            $table->boolean('is_active')->default(false);
            $table->boolean('is_dismissible')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('priority')->default(0);
            $table->timestamps();
        });

        Schema::create('site_content_support_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('title')->default('Need help?');
            $table->text('description')->nullable();
            $table->string('discord_label')->default('Join our Discord');
            $table->string('discord_url')->nullable();
            $table->string('youtube_label')->default('Watch our YouTube');
            $table->string('youtube_url')->nullable();
            $table->string('email_label')->default('Email support');
            $table->string('support_email')->nullable();
            $table->timestamps();
        });

        Schema::create('site_content_page_settings', function (Blueprint $table): void {
            $table->id();
            $table->boolean('background_enabled')->default(false);
            $table->string('background_image')->nullable();
            $table->decimal('overlay_opacity', 3, 2)->default(0.30);
            $table->timestamps();
        });

        DB::table('site_content_support_settings')->insert([
            'id' => 1,
            'title' => 'Need help?',
            'description' => 'Choose a support channel and our team will help you.',
            'discord_label' => 'Join our Discord',
            'youtube_label' => 'Watch our YouTube',
            'email_label' => 'Email support',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('site_content_page_settings')->insert([
            'id' => 1,
            'background_enabled' => false,
            'overlay_opacity' => 0.30,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_content_page_settings');
        Schema::dropIfExists('site_content_support_settings');
        Schema::dropIfExists('site_content_announcements');
        Schema::dropIfExists('site_content_news');
    }
};
