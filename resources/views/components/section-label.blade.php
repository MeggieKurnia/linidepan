@props(['index', 'label', 'light' => false])

<div {{ $attributes->class(['section-label', 'section-label--light' => $light]) }}>
    <span class="section-label__index">{{ $index }}</span>
    <span class="section-label__line" aria-hidden="true"></span>
    <span class="section-label__text">{{ $label }}</span>
</div>
