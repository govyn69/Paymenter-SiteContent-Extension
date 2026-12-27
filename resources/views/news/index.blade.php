<style>
.sc-page{max-width:1120px;margin:0 auto;padding:44px 22px 64px}.sc-kicker{font-size:12px;letter-spacing:.16em;text-transform:uppercase;font-weight:800;opacity:.65}.sc-page h1{font-size:clamp(30px,4vw,44px);font-weight:850;letter-spacing:-.04em;margin:8px 0 10px}.sc-lead{opacity:.72;margin:0 0 30px}.sc-news-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px}.sc-news-card{overflow:hidden;border:1px solid rgba(127,127,127,.24);border-radius:16px;background:rgba(127,127,127,.07);transition:transform .18s ease,border-color .18s ease}.sc-news-card:hover{transform:translateY(-3px);border-color:rgba(127,127,127,.5)}.sc-news-card img{width:100%;height:180px;object-fit:cover;display:block}.sc-news-card__body{padding:18px}.sc-news-card h2{font-size:19px;font-weight:750;margin:0 0 8px}.sc-news-card p{opacity:.76;line-height:1.65;margin:0 0 15px}.sc-news-date{font-size:12px;opacity:.58;margin-bottom:9px}.sc-news-link{font-weight:750;text-decoration:none}.sc-pagination{display:flex;gap:8px;justify-content:center;align-items:center;margin-top:28px}.sc-pagination a,.sc-pagination span{padding:8px 12px;border:1px solid rgba(127,127,127,.3);border-radius:8px;text-decoration:none}
</style>
<section class="sc-page">
    <div class="sc-kicker">Updates and announcements</div>
    <h1>Latest News</h1>
    <p class="sc-lead">Read the latest updates, changes and news from our team.</p>

    @if ($posts->count())
        <div class="sc-news-grid">
            @foreach ($posts as $post)
                <article class="sc-news-card">
                    @if ($post->image_path)
                        <img src="{{ Storage::disk('public')->url($post->image_path) }}" alt="{{ $post->title }}" loading="lazy">
                    @endif
                    <div class="sc-news-card__body">
                        <div class="sc-news-date">{{ optional($post->published_at)->format('F j, Y') ?? $post->created_at->format('F j, Y') }}</div>
                        <h2>{{ $post->title }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($post->description, 150) }}</p>
                        <a class="sc-news-link" href="{{ route('sitecontent.news.show', $post->slug) }}">Read more →</a>
                    </div>
                </article>
            @endforeach
        </div>
        @if ($posts->hasPages())
            <div class="sc-pagination">{{ $posts->links() }}</div>
        @endif
    @else
        <div class="sc-news-card"><div class="sc-news-card__body"><h2>No news published yet</h2><p>Check back soon for updates from our team.</p></div></div>
    @endif
</section>
