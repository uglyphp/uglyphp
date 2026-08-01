<style>{!! $css !!}</style>
<style>
    #{{ $id }}-toggle { position: absolute; opacity: 0; pointer-events: none; }
    label[for="{{ $id }}-toggle"] { cursor: pointer; }
    #{{ $id }}-overlay {
        position: fixed; inset: 0; display: none;
        align-items: center; justify-content: center;
        padding: 16px; background: rgb(0 0 0 / 45%); z-index: 50;
    }
    #{{ $id }}-toggle:checked ~ #{{ $id }}-overlay { display: flex; }
</style>

@isset($trigger)
<label for="{{ $id }}-toggle">{{ $trigger }}</label>
@endisset

<input type="checkbox" id="{{ $id }}-toggle" aria-hidden="true">

<div id="{{ $id }}-overlay" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    <label for="{{ $id }}-toggle" aria-label="Close" style="position:absolute; inset:0;"></label>
    <div {{ $attributes->merge(['class' => $className]) }} style="position:relative;">
        @isset($title)
        <h2 id="{{ $id }}-title" style="margin:0 0 12px; font-size:20px; font-weight:700;">{{ $title }}</h2>
        @endisset
        {{ $slot }}
    </div>
</div>
