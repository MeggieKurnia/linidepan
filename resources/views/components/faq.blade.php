@props(['items' => []])

<div class="accordion" data-accordion>
    @foreach($items as $item)
        <div class="accordion__item">
            <button class="accordion__trigger" type="button" aria-expanded="false">
                <span class="accordion__question">{{ $item['q'] }}</span>
                <span class="accordion__icon" aria-hidden="true"><span></span><span></span></span>
            </button>
            <div class="accordion__panel">
                <div class="accordion__panel-inner">
                    <p>{{ $item['a'] }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
