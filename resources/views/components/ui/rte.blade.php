@assets
    <link
        rel="stylesheet"
        href="{{ $assets()['css'] }}"
    >
    <script
        nonce="{{ csp_nonce() }}"
        src="{{ $assets()['js'] }}"
    ></script>
    <script
        nonce="{{ csp_nonce() }}"
        src="{{ $assets()['runtime'] }}"
    ></script>
@endassets

<div
    wire:ignore
    x-data="webmsRte({{ json_encode($config()) }})"
    {{ $attributes }}
>
    <textarea
        class="form-input"
        id="{{ $inputId() }}"
        x-ref="textarea"
        name="{{ $field }}"
        rows="10"
    >{{ $value }}</textarea>
</div>
