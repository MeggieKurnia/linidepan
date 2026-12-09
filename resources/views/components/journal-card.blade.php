@props(['article', 'featured' => false])

<article {{ $attributes->class(['journal-card', 'journal-card--featured' => $featured]) }} data-reveal>
    <a class="journal-card__link" href="{{ route('journal.'.$article['slug']) }}" data-cursor="Baca">
        <div class="journal-card__art journal-art--{{ $article['tone'] }}">
            <x-journal-artwork :slug="$article['slug']" class="journal-card__artwork" />
            <span class="journal-card__category">{{ $article['category'] }}</span>
        </div>
        <div class="journal-card__body">
            <div class="journal-card__meta">
                <span>{{ $article['date'] }}</span>
                <span>{{ $article['read'] }} baca</span>
            </div>
            <h3>{{ $article['title'] }}</h3>
            <p>{{ $article['excerpt'] }}</p>
            <span class="journal-card__more">Baca catatan <span aria-hidden="true">↗</span></span>
        </div>
    </a>
</article>
