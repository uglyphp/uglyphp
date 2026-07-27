<style>{!! $css !!}</style>
<{{ $as }} {{ $attributes->merge(['class' => $className]) }}>{{ $slot }}</{{ $as }}>
