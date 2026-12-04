{{-- Body scripts re-run on every wire:navigate; data-navigate-once registers these globals once. --}}
<script data-navigate-once nonce="{{ csp_nonce() }}" src="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('sortable/Sortable.min.js') }}"></script>
<script data-navigate-once nonce="{{ csp_nonce() }}" src="{{ \VmEngine\WebMS\Http\Controllers\AssetController::url('webms-admin.js') }}"></script>
