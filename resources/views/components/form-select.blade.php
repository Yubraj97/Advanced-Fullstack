@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null])

<div class="mb-5">
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-slate-700">
        {{ $label }}
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->class([
            'block w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-2',
            'border-gray-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has($name),
            'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has($name),
        ]) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) == $option)>{{ $option }}</option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
