<?php

use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Paymenter\Extensions\Others\SiteContent\Models\News;
use Paymenter\Extensions\Others\SiteContent\Models\SupportSettings;

Route::get('/news', function () {
    $posts = News::query()
        ->where('is_published', true)
        ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->paginate(9);

    $content = view('sitecontent::news.index', compact('posts'))->render();

    return response()->view('layouts.app', [
        'slot' => new HtmlString($content),
        'title' => 'News',
        'description' => 'The latest news and updates.',
    ]);
})->name('sitecontent.news.index');

Route::get('/news/{slug}', function (string $slug) {
    $post = News::query()
        ->where('slug', $slug)
        ->where('is_published', true)
        ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
        ->firstOrFail();

    $imageUrl = $post->image_path ? Storage::disk('public')->url($post->image_path) : null;
    $content = view('sitecontent::news.show', compact('post', 'imageUrl'))->render();

    return response()->view('layouts.app', [
        'slot' => new HtmlString($content),
        'title' => $post->title,
        'description' => $post->title,
        'image' => $imageUrl,
    ]);
})->name('sitecontent.news.show');

Route::get('/support', function () {
    $settings = SupportSettings::query()->first();
    $content = view('sitecontent::support.index', compact('settings'))->render();

    return response()->view('layouts.app', [
        'slot' => new HtmlString($content),
        'title' => 'Support',
        'description' => 'Contact the support team.',
    ]);
})->name('sitecontent.support');
