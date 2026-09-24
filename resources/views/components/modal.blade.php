@props([
    'name',
    'show' => false,
    'maxWidth' => 'lg'
])

@php
    $sizeClass = match ($maxWidth) {
        'sm' => 'modal-sm',
        'lg', 'xl', '2xl' => 'modal-lg',
        default => '',
    };
@endphp

<div
    x-data="{ show: @js($show) }"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    class="modal"
    style="display: {{ $show ? 'block' : 'none' }};"
    @keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
    @keydown.shift.tab.prevent="prevFocusable().focus()"
    x-init="$watch('show', value => { if (value) { document.body.classList.add('modal-open'); } else { document.body.classList.remove('modal-open'); } })"
>
    <div class="modal-backdrop fade in" x-show="show" x-on:click="show = false" style="display: {{ $show ? 'block' : 'none' }};"></div>

    <div class="modal-dialog {{ $sizeClass }}" style="z-index: 1050;" @click.self="show = false">
        <div class="modal-content">
            <div class="modal-body p-lg">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>