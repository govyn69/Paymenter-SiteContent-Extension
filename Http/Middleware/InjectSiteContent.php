<?php

namespace Paymenter\Extensions\Others\SiteContent\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Paymenter\Extensions\Others\SiteContent\Models\Announcement;
use Paymenter\Extensions\Others\SiteContent\Models\PageSettings;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class InjectSiteContent
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Never inject storefront markup into Filament, API, Livewire or non-HTML responses.
        if ($request->is('admin') || $request->is('admin/*') || $request->expectsJson()) {
            return $response;
        }

        if (!$response->headers->contains('Content-Type', 'text/html')) {
            return $response;
        }

        $html = $response->getContent();
        if (!is_string($html) || !str_contains($html, '</body>')) {
            return $response;
        }

        try {
            $injectedHead = '';
            $injectedBody = '';

            if ($request->path() === '/') {
                $pageSettings = PageSettings::query()->first();
                if ($pageSettings?->background_enabled && $pageSettings->background_image) {
                    $backgroundUrl = Storage::disk('public')->url($pageSettings->background_image);
                    $encodedUrl = json_encode($backgroundUrl, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    $opacity = max(0.0, min(0.85, (float) $pageSettings->overlay_opacity));
                    $opacity = number_format($opacity, 2, '.', '');

                    $injectedHead .= '<style id="site-content-home-background">'
                        . 'body{background-image:linear-gradient(rgba(0,0,0,' . $opacity . '),rgba(0,0,0,' . $opacity . ')),url(' . $encodedUrl . ')!important;'
                        . 'background-size:cover!important;background-position:center center!important;'
                        . 'background-repeat:no-repeat!important;background-attachment:fixed!important;}'
                        . '</style>';
                }
            }

            $announcement = Announcement::query()
                ->where('is_active', true)
                ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
                ->orderByDesc('priority')
                ->orderByDesc('id')
                ->first();

            if ($announcement) {
                $styles = [
                    'blue' => ['#1d4ed8', '#ffffff'],
                    'green' => ['#166534', '#ffffff'],
                    'purple' => ['#6d28d9', '#ffffff'],
                    'orange' => ['#9a3412', '#ffffff'],
                    'red' => ['#991b1b', '#ffffff'],
                    'dark' => ['#111827', '#ffffff'],
                    'light' => ['#e5e7eb', '#111827'],
                ];
                [$background, $foreground] = $styles[$announcement->style] ?? $styles['blue'];
                $id = (int) $announcement->id;
                $title = e($announcement->title);
                $message = e($announcement->message);
                $button = '';

                if ($announcement->button_label && $this->isHttpUrl($announcement->button_url)) {
                    $button = '<a class="sc-announcement__button" href="' . e($announcement->button_url)
                        . '" target="_blank" rel="noopener noreferrer">' . e($announcement->button_label) . '</a>';
                }

                $close = $announcement->is_dismissible
                    ? '<button class="sc-announcement__close" type="button" aria-label="Dismiss announcement" data-sc-dismiss="' . $id . '">×</button>'
                    : '';

                $injectedBody .= '<style id="site-content-announcement-style">'
                    . '.sc-announcement{position:relative;z-index:9999;width:100%;background:' . $background . ';color:' . $foreground . ';font:500 14px/1.5 system-ui,sans-serif;}'
                    . '.sc-announcement__inner{max-width:1200px;margin:0 auto;padding:10px 48px 10px 18px;display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;text-align:center;}'
                    . '.sc-announcement__title{font-weight:800}.sc-announcement__message{opacity:.96}'
                    . '.sc-announcement__button{display:inline-flex;align-items:center;padding:5px 11px;border:1px solid currentColor;border-radius:7px;color:inherit;text-decoration:none;font-weight:700;}'
                    . '.sc-announcement__close{position:absolute;right:12px;top:50%;transform:translateY(-50%);border:0;background:transparent;color:inherit;font-size:23px;line-height:1;cursor:pointer;padding:5px;}'
                    . '</style>';

                $injectedBody .= '<div class="sc-announcement" role="status" data-sc-announcement="' . $id . '">'
                    . '<div class="sc-announcement__inner"><span class="sc-announcement__title">' . $title . '</span>'
                    . '<span class="sc-announcement__message">' . $message . '</span>' . $button . '</div>' . $close . '</div>';

                if ($announcement->is_dismissible) {
                    $injectedBody .= '<script>(function(){var id="' . $id . '";var key="site-content-announcement-"+id;try{if(sessionStorage.getItem(key)){var old=document.querySelector("[data-sc-announcement=\'"+id+"\']");if(old)old.remove();return;}}catch(e){}document.addEventListener("click",function(e){var button=e.target.closest("[data-sc-dismiss=\'"+id+"\']");if(!button)return;var bar=button.closest("[data-sc-announcement]");if(bar)bar.remove();try{sessionStorage.setItem(key,"1");}catch(e){}});})();</script>';
                }
            }

            if ($injectedHead !== '' && stripos($html, '</head>') !== false) {
                $html = preg_replace('/<\/head>/i', $injectedHead . '</head>', $html, 1) ?? $html;
            }
            if ($injectedBody !== '') {
                $html = preg_replace_callback('/<body\b[^>]*>/i', fn (array $matches): string => $matches[0] . $injectedBody, $html, 1) ?? $html;
            }

            $response->setContent($html);
        } catch (Throwable $exception) {
            // A content extension error must never take down the storefront.
            report($exception);
        }

        return $response;
    }

    private function isHttpUrl(?string $url): bool
    {
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
    }
}
