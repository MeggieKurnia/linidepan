@props(['project', 'variant' => '', 'index' => null])

<article {{ $attributes->class(['work-card', $variant]) }} data-reveal data-tilt>
    <a class="work-card__link" href="{{ route('work.'.$project['slug']) }}" data-cursor="Lihat">
        <div class="work-card__media">
            <img src="{{ asset($project['image']) }}" alt="Visual karya {{ $project['name'] }} — {{ $project['descriptor'] }}" width="1200" height="900" loading="lazy" decoding="async" data-parallax-image>
            <span class="work-card__category">{{ $project['category'] }}</span>
            @if($index)
                <span class="work-card__index">{{ $index }}</span>
            @endif
            <span class="work-card__open" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 19 19 5M8 5h11v11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        </div>
        <div class="work-card__body">
            <div class="work-card__heading">
                <h3>{{ $project['name'] }}</h3>
                <span>{{ $project['label'] ?? $project['year'] }}</span>
            </div>
            <p>{{ $project['descriptor'] }}</p>
        </div>
    </a>
</article>
