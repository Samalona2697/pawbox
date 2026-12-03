{{-- $icon (emoji), $title, $text (opsional), $action => [label, url] (opsional) --}}
<div class="empty">
    <span class="empty__icon" aria-hidden="true">{{ $icon ?? '🐾' }}</span>
    <strong>{{ $title }}</strong>
    @isset($text)<p>{{ $text }}</p>@endisset
    @isset($action)
        <a class="btn" href="{{ $action[1] }}" style="margin-top:6px">{{ $action[0] }} <x-icon name="arrow-right" class="arrow" width="18" height="18" /></a>
    @endisset
</div>
