@props([
    'label' => null,
    'name',
    'value' => null,
    'rows' => 3,
    'placeholder' => null,
    'required' => false,
    'helper' => null,
])

<div class="space-y-1">
    @if($label)
        <label for="{{ $name }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
            {{ $label }}
            @if($required) <span class="text-rose-500">*</span> @endif
        </label>
    @endif

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        {{ $attributes->merge([
            'class' => 'w-full px-3.5 py-2.5 bg-white border ' . ($errors->has($name) ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-brand-700/20 focus:border-brand-700') . ' rounded-lg text-base sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition'
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @if($helper && !$errors->has($name))
        <p class="text-xs text-slate-500">{{ $helper }}</p>
    @endif

    @error($name)
        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
    @enderror
</div>
