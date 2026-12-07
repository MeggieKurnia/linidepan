@props([
    'eyebrow' => 'Punya proyek di kepala?',
    'title' => 'Mari bangun sesuatu yang layak dirawat.',
    'text' => 'Ceritakan ide, masalah, atau rencana Anda. Saya akan membantu memetakan langkah paling masuk akal untuk memulainya.',
    'label' => 'Diskusikan Proyek Anda',
    'route' => 'contact',
])

<section {{ $attributes->class(['cta-section']) }}>
    <div class="container">
        <div class="cta-panel" data-reveal>
            <div class="cta-panel__orbit" aria-hidden="true">
                <span></span><span></span><span></span>
                <i class="cta-panel__dot"></i>
            </div>
            <div class="cta-panel__content">
                <p class="eyebrow eyebrow--light">{{ $eyebrow }}</p>
                <h2>{{ $title }}</h2>
                <div class="cta-panel__actions">
                    <a class="btn btn--clay" href="{{ route($route) }}" data-magnetic>
                        <span>{{ $label }}</span>
                        <span class="btn__icon" aria-hidden="true">
                            <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </a>
                    <a class="cta-panel__email" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
                </div>
            </div>
            <p class="cta-panel__note">{{ $text }}</p>
        </div>
    </div>
</section>
