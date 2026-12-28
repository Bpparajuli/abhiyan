{{-- Shared Link Picker datalist so editors can pick pages by name instead of memorizing URLs --}}
<datalist id="cms-link-options">
    @foreach (($linkOptions ?? []) as $opt)
        <option value="{{ $opt['url'] }}">{{ $opt['group'] }} — {{ $opt['label'] }}</option>
    @endforeach
</datalist>
