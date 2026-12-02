{{-- Pemakaian: @include('partials.field', ['name' => 'nama', 'label' => 'Nama', 'value' => $x->nama, 'type' => 'text']) --}}
<div>
    <label for="{{ $name }}" class="block text-sm font-medium">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type ?? 'text' }}"
           value="{{ (($type ?? 'text') === 'password') ? '' : old($name, $value ?? '') }}"
           step="{{ $step ?? 'any' }}"
           class="mt-1 w-full rounded border border-stone-300 px-3 py-2">
    @error($name) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
