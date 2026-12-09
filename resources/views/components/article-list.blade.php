@props([
    'items' => [],
    'ordered' => false,
])

@if($ordered)
    <ol class="article-list">
        @foreach($items as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ol>
@else
    <ul class="article-list">
        @foreach($items as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
@endif
