<style>{!! $css !!}</style>
<{{ $element }} {{ $attributes->merge(['class' => $className]) }}>{{ $slot }}</{{ $element }}>
