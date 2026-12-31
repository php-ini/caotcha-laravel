@once
    <script src="{{ $script }}" defer @if ($nonce) nonce="{{ $nonce }}" @endif></script>
@endonce
<div {{ $attributes->class('caotcha')->merge(array_filter(['data-sitekey' => $sitekey, 'data-action' => $action])) }}></div>
