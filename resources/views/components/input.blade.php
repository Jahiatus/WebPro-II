@props(['name', 'label', 'type' => 'text', 'value' => null])
<label class="block text-sm font-medium">
    {{ $label }}
    <input type="{{ $type }}" name="{{ $name }}" @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
           {{ $attributes->class(['mt-1 block min-h-[42px] w-full rounded-lg border px-3 text-sm font-normal', 'border-danger' => $errors->has($name), 'border-slate-300' => ! $errors->has($name)]) }}>
    @error($name)<span class="mt-1 block text-xs font-normal text-danger">{{ $message }}</span>@enderror
</label>
