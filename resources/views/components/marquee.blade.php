@props(['items' => [], 'light' => false, 'slow' => false])

<div {{ $attributes->class(['marquee', 'marquee--light' => $light, 'marquee--slow' => $slow]) }} aria-hidden="true">
    <div class="marquee__track">
        @for($i = 0; $i < 2; $i++)
            <div class="marquee__group">
                @foreach($items as $item)
                    <span class="marquee__item">{{ $item }}</span>
                    <span class="marquee__star">✳</span>
                @endforeach
            </div>
        @endfor
    </div>
</div>
