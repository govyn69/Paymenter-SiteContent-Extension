<style>
.sc-page{max-width:900px;margin:0 auto;padding:42px 22px 64px}.sc-back{display:inline-block;margin-bottom:24px;text-decoration:none;font-weight:700;opacity:.75}.sc-article{border:1px solid rgba(127,127,127,.24);border-radius:18px;overflow:hidden;background:rgba(127,127,127,.06)}.sc-article__body{padding:clamp(20px,4vw,42px)}.sc-article h1{font-size:clamp(30px,4vw,46px);font-weight:850;letter-spacing:-.04em;line-height:1.1;margin:8px 0 12px}.sc-article__date{font-size:13px;opacity:.62}.sc-article__image{width:100%;max-height:440px;object-fit:cover;display:block}.sc-article__text{white-space:pre-wrap;line-height:1.85;opacity:.9;margin-top:24px;overflow-wrap:anywhere}
</style>
<section class="sc-page">
    <a class="sc-back" href="{{ route('sitecontent.news.index') }}">← Back to News</a>
    <article class="sc-article">
        @if ($imageUrl)
            <img class="sc-article__image" src="{{ $imageUrl }}" alt="{{ $post->title }}">
        @endif
        <div class="sc-article__body">
            <div class="sc-article__date">{{ optional($post->published_at)->format('F j, Y') ?? $post->created_at->format('F j, Y') }}</div>
            <h1>{{ $post->title }}</h1>
            <div class="sc-article__text">{{ $post->description }}</div>
        </div>
    </article>
</section>
