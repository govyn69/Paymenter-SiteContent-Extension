@php
    $discordUrl = $settings?->discord_url;
    $youtubeUrl = $settings?->youtube_url;
    foreach (['discordUrl', 'youtubeUrl'] as $urlVariable) {
        $value = $$urlVariable;
        $scheme = $value ? strtolower((string) parse_url($value, PHP_URL_SCHEME)) : '';
        if (!$value || !filter_var($value, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
            $$urlVariable = null;
        }
    }
@endphp
<style>
.sc-support{max-width:920px;margin:0 auto;padding:48px 22px 70px}.sc-support__hero{text-align:center;margin-bottom:30px}.sc-support__hero h1{font-size:clamp(30px,4vw,44px);font-weight:850;letter-spacing:-.04em;margin:8px 0}.sc-support__hero p{opacity:.72;max-width:580px;margin:0 auto;line-height:1.7}.sc-support__grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}.sc-support__card{display:flex;flex-direction:column;align-items:flex-start;gap:12px;padding:24px;border:1px solid rgba(127,127,127,.25);border-radius:16px;background:rgba(127,127,127,.07)}.sc-support__card h2{font-weight:800;font-size:18px;margin:0}.sc-support__card p{opacity:.68;font-size:14px;line-height:1.6;margin:0;flex:1}.sc-support__button{display:inline-flex;align-items:center;justify-content:center;padding:10px 15px;border-radius:9px;background:var(--primary, #2563eb);color:white!important;text-decoration:none!important;font-weight:750;font-size:14px}.sc-support__empty{opacity:.7;text-align:center;padding:30px;border:1px dashed rgba(127,127,127,.4);border-radius:14px}
</style>
<section class="sc-support">
    <div class="sc-support__hero">
        <div class="sc-kicker">We're here to help</div>
        <h1>{{ $settings?->title ?: 'Need help?' }}</h1>
        <p>{{ $settings?->description ?: 'Choose a support channel and our team will help you.' }}</p>
    </div>
    <div class="sc-support__grid">
        @if ($discordUrl)
            <article class="sc-support__card">
                <h2>Discord Support</h2>
                <p>Join our community and get help from the support team.</p>
                <a class="sc-support__button" href="{{ $discordUrl }}" target="_blank" rel="noopener noreferrer">{{ $settings->discord_label ?: 'Join our Discord' }}</a>
            </article>
        @endif
        @if ($youtubeUrl)
            <article class="sc-support__card">
                <h2>YouTube</h2>
                <p>Visit our channel for videos, guides and updates.</p>
                <a class="sc-support__button" href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer">{{ $settings->youtube_label ?: 'Watch our YouTube' }}</a>
            </article>
        @endif
        @if ($settings?->support_email)
            <article class="sc-support__card">
                <h2>Email Support</h2>
                <p>Send us an email and include details about the issue you need help with.</p>
                <a class="sc-support__button" href="mailto:{{ $settings->support_email }}">{{ $settings->email_label ?: 'Email support' }}</a>
            </article>
        @endif
    </div>
    @if (!$settings || (!$discordUrl && !$youtubeUrl && !$settings->support_email))
        <div class="sc-support__empty">Support channels have not been configured yet.</div>
    @endif
</section>
