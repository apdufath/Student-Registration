@props([
    'name',
    'id' => null,
    'selected' => '',
    'options' => [],
])

@php
    $fieldId = $id ?? $name;
    $selectedValue = (string) old($name, $selected);
    $selectedLabel = $options[$selectedValue] ?? array_values($options)[0] ?? '';
@endphp

<div class="glass-select" data-glass-select>
    <select name="{{ $name }}" id="{{ $fieldId }}" class="glass-select-native sr-only" tabindex="-1" aria-hidden="true">
        @foreach($options as $value => $label)
            <option value="{{ $value }}" @selected($selectedValue === (string) $value)>{{ $label }}</option>
        @endforeach
    </select>

    <button
        type="button"
        class="glass-select-trigger glass-input flex w-full items-center justify-between gap-2 text-left"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-labelledby="{{ $fieldId }}-label"
        data-glass-select-trigger
    >
        <span id="{{ $fieldId }}-label" data-glass-select-label>{{ $selectedLabel }}</span>
        <svg class="glass-select-chevron h-4 w-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <ul class="glass-select-menu hidden" role="listbox" data-glass-select-menu>
        @foreach($options as $value => $label)
            <li role="presentation">
                <button
                    type="button"
                    role="option"
                    class="glass-select-option {{ $selectedValue === (string) $value ? 'is-selected' : '' }}"
                    data-value="{{ $value }}"
                    aria-selected="{{ $selectedValue === (string) $value ? 'true' : 'false' }}"
                >
                    {{ $label }}
                </button>
            </li>
        @endforeach
    </ul>
</div>
