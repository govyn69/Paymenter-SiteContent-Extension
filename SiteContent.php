<?php

namespace Paymenter\Extensions\Others\SiteContent;

use App\Attributes\ExtensionMeta;
use App\Classes\Extension\Extension;
use App\Helpers\ExtensionHelper;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Paymenter\Extensions\Others\SiteContent\Http\Middleware\InjectSiteContent;

#[ExtensionMeta(
    name: 'Site Content',
    description: 'Manage News, Support, homepage background images and storefront announcements.',
    version: '1.0.0',
    author: 'SiteContent'
)]
class SiteContent extends Extension
{
    public function boot(): void
    {
        View::addNamespace('sitecontent', __DIR__ . '/resources/views');
        ExtensionHelper::registerMiddleware(InjectSiteContent::class, 'web');

        Route::middleware('web')->group(__DIR__ . '/routes/web.php');

        Event::listen('navigation', function (): array {
            return [
                [
                    'name' => 'News',
                    'url' => route('sitecontent.news.index'),
                    'icon' => 'ri-newspaper-line',
                    'priority' => 80,
                ],
                [
                    'name' => 'Support',
                    'url' => route('sitecontent.support'),
                    'icon' => 'ri-customer-service-2-line',
                    'priority' => 90,
                ],
            ];
        });
    }

    public function installed(): void
    {
        ExtensionHelper::runMigrations('extensions/Others/SiteContent/database/migrations');
    }

    public function upgraded($oldVersion = null): void
    {
        ExtensionHelper::runMigrations('extensions/Others/SiteContent/database/migrations');
    }
}
