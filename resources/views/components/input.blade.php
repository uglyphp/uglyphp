<style>{!! $css !!}</style>
@if ($element === 'textarea')
<textarea {{ $attributes->merge(['class' => $className]) }}>{{ $slot }}</textarea>
@else
<input {{ $attributes->merge(['class' => $className]) }} />
@endif
