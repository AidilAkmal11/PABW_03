@props(['type' => 'success', 'message'])

<div class="alert {{ $type === 'error' ? 'alert-error' : '' }}">
    <strong>{{ ucfirst($type) }}:</strong> {{ $message }}
</div>
